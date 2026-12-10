<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class InstallerController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if ($this->isInstalled()) {
            return redirect()->route('login')->with('status', 'ResellNom is already installed.');
        }

        $requirements = [
            'PHP 8.2+' => version_compare(PHP_VERSION, '8.2.0', '>='),
            'BCMath' => extension_loaded('bcmath'), 'Ctype' => extension_loaded('ctype'),
            'cURL' => extension_loaded('curl'), 'DOM' => extension_loaded('dom'),
            'Fileinfo' => extension_loaded('fileinfo'), 'Filter' => extension_loaded('filter'),
            'Mbstring' => extension_loaded('mbstring'), 'OpenSSL' => extension_loaded('openssl'),
            'PCRE' => extension_loaded('pcre'), 'PDO' => extension_loaded('pdo'),
            'PDO MySQL' => extension_loaded('pdo_mysql'), 'Session' => extension_loaded('session'),
            'Tokenizer' => extension_loaded('tokenizer'), 'XML' => extension_loaded('xml'),
            'GD (recommended)' => extension_loaded('gd'), 'Zip (recommended)' => extension_loaded('zip'),
        ];

        return view('install.index', compact('requirements'));
    }

    public function install(Request $request): View|RedirectResponse
    {
        if ($this->isInstalled()) {
            return redirect()->route('login')->with('status', 'The installer is locked because the platform is already installed.');
        }

        $requiredExtensions = ['bcmath', 'ctype', 'curl', 'dom', 'fileinfo', 'filter', 'mbstring', 'openssl', 'pcre', 'pdo', 'pdo_mysql', 'session', 'tokenizer', 'xml'];
        $missingExtensions = array_filter($requiredExtensions, fn (string $extension): bool => ! extension_loaded($extension));
        if (version_compare(PHP_VERSION, '8.2.0', '<') || $missingExtensions !== []) {
            return back()->withErrors(['installer' => 'Server requirements are not satisfied. Enable PHP 8.2+ and missing extensions: '.implode(', ', $missingExtensions)]);
        }

        $data = $request->validate([
            'app_name' => ['required', 'string', 'max:100'],
            'app_url' => ['required', 'url', 'starts_with:https://', 'max:255'],
            'timezone' => ['required', 'timezone'],
            'db_host' => ['required', 'string', 'max:190', 'regex:/^[A-Za-z0-9._:\\-\\[\\]]+$/'],
            'db_port' => ['required', 'integer', 'between:1,65535'],
            'db_database' => ['required', 'string', 'max:64', 'regex:/^[A-Za-z0-9_]+$/'],
            'db_username' => ['required', 'string', 'max:64', 'regex:/^[A-Za-z0-9_.@-]+$/'],
            'db_password' => ['nullable', 'string', 'max:255'],
            'admin_name' => ['required', 'string', 'max:150'],
            'admin_email' => ['required', 'email', 'max:255'],
            'admin_password' => ['required', 'string', 'min:12', 'max:255', 'confirmed'],
        ]);

        $envPath = base_path('.env');
        $examplePath = base_path('.env.example');
        if (! is_file($examplePath) || ! is_writable(base_path())) {
            return back()->withInput($request->except('admin_password', 'admin_password_confirmation', 'db_password'))
                ->withErrors(['installer' => 'The application root must be writable and .env.example must exist.']);
        }

        $previousEnv = is_file($envPath) ? file_get_contents($envPath) : null;
        $env = is_string($previousEnv) && $previousEnv !== '' ? $previousEnv : file_get_contents($examplePath);
        $key = 'base64:'.base64_encode(random_bytes(32));

        $values = [
            'APP_NAME' => $data['app_name'],
            'APP_ENV' => 'production',
            'APP_KEY' => $key,
            'APP_DEBUG' => 'false',
            'APP_URL' => rtrim($data['app_url'], '/'),
            'LOG_LEVEL' => 'warning',
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $data['db_host'],
            'DB_PORT' => (string) $data['db_port'],
            'DB_DATABASE' => $data['db_database'],
            'DB_USERNAME' => $data['db_username'],
            'DB_PASSWORD' => $data['db_password'] ?? '',
            'SESSION_DRIVER' => 'file',
            'SESSION_ENCRYPT' => 'true',
            'CACHE_STORE' => 'file',
            'QUEUE_CONNECTION' => 'database',
            'MAIL_MAILER' => 'log',
            'PLATFORM_ADMIN_NAME' => $data['admin_name'],
            'PLATFORM_ADMIN_EMAIL' => strtolower($data['admin_email']),
            'PLATFORM_ADMIN_PASSWORD' => $data['admin_password'],
            'PLATFORM_CURRENCY' => 'BDT',
            'PLATFORM_TIMEZONE' => $data['timezone'],
        ];

        foreach ($values as $name => $value) {
            $line = $name.'='.$this->envValue($value);
            $pattern = '/^'.preg_quote($name, '/').'=.*/m';
            if (preg_match($pattern, $env)) {
                $env = preg_replace_callback($pattern, fn () => $line, $env, 1);
            } else {
                $env .= PHP_EOL.$line;
            }
            putenv($name.'='.$value);
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }

        if (file_put_contents($envPath, $env, LOCK_EX) === false) {
            return back()->withErrors(['installer' => 'Unable to write .env. Check file permissions.']);
        }
        @chmod($envPath, 0600);

        try {
            config([
                'app.name' => $data['app_name'],
                'app.env' => 'production',
                'app.debug' => false,
                'app.url' => rtrim($data['app_url'], '/'),
                'app.key' => $key,
                'app.timezone' => $data['timezone'],
                'database.default' => 'mysql',
                'database.connections.mysql.host' => $data['db_host'],
                'database.connections.mysql.port' => (string) $data['db_port'],
                'database.connections.mysql.database' => $data['db_database'],
                'database.connections.mysql.username' => $data['db_username'],
                'database.connections.mysql.password' => $data['db_password'] ?? '',
                'session.driver' => 'file',
                'session.encrypt' => true,
            ]);

            app()->forgetInstance('encrypter');
            DB::purge('mysql');
            DB::connection('mysql')->getPdo();

            $schema = DB::connection('mysql')->getSchemaBuilder();
            if ($schema->hasTable('users') && DB::connection('mysql')->table('users')->exists()) {
                $existingAdmin = DB::connection('mysql')->table('users')->where('email', strtolower($data['admin_email']))->where('role', 'admin')->exists();
                if (! $existingAdmin) {
                    throw new \RuntimeException('This database already contains user records. Use a new empty database for a fresh installation.');
                }
            }

            $exit = Artisan::call('migrate', ['--force' => true]);
            if ($exit !== 0) {
                throw new \RuntimeException('Database migrations failed: '.trim(Artisan::output()));
            }

            $exit = Artisan::call('db:seed', ['--force' => true]);
            if ($exit !== 0) {
                throw new \RuntimeException('Database seeding failed: '.trim(Artisan::output()));
            }

            $env = preg_replace_callback('/^PLATFORM_ADMIN_PASSWORD=.*$/m', fn () => 'PLATFORM_ADMIN_PASSWORD=""', $env, 1);
            file_put_contents($envPath, $env, LOCK_EX);
            putenv('PLATFORM_ADMIN_PASSWORD');
            unset($_ENV['PLATFORM_ADMIN_PASSWORD'], $_SERVER['PLATFORM_ADMIN_PASSWORD']);

            $admin = DB::table('users')->where('email', strtolower($data['admin_email']))->first();
            if (! $admin) {
                throw new \RuntimeException('The administrator account could not be created.');
            }

            $lockDir = storage_path('app');
            if (! is_dir($lockDir) && ! mkdir($lockDir, 0750, true) && ! is_dir($lockDir)) {
                throw new \RuntimeException('Unable to create the installer lock directory.');
            }
            if (file_put_contents($lockDir.'/installed.lock', now()->toIso8601String(), LOCK_EX) === false) {
                throw new \RuntimeException('Installation completed but the installer lock could not be written. Lock the installer manually before going live.');
            }

            return redirect()->route('login')->with('status', 'Installation completed. Sign in with the administrator account you created.');
        } catch (Throwable $e) {
            report($e);
            if ($previousEnv === null) {
                @unlink($envPath);
            } else {
                file_put_contents($envPath, $previousEnv, LOCK_EX);
            }

            return back()->withInput($request->except('admin_password', 'admin_password_confirmation', 'db_password'))
                ->withErrors(['installer' => 'Installation failed. Check storage/logs/laravel.log and verify the database and folder permissions.']);
        }
    }

    private function isInstalled(): bool
    {
        return is_file(storage_path('app/installed.lock'));
    }

    private function envValue(string $value): string
    {
        $value = str_replace(["\r", "\n"], ' ', $value);

        return '"'.str_replace(["\\", '"', "\$"], ["\\\\", '\\"', '\\$'], $value).'"';
    }
}
