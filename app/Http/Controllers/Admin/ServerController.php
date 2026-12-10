<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Server;
use App\Services\Provisioning\WhmApiClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ServerController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()->role === 'admin', 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);
        $servers = Server::latest()->paginate(20);
        return view('admin.servers.index', compact('servers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'hostname' => ['required', 'string', 'max:255'],
            'ip_address' => ['nullable', 'ip'],
            'nameserver1' => ['nullable', 'string', 'max:253', 'regex:/^(?=.{1,253}$)([a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\\.)+[a-zA-Z]{2,}$/'],
            'nameserver2' => ['nullable', 'string', 'max:253', 'regex:/^(?=.{1,253}$)([a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\\.)+[a-zA-Z]{2,}$/'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'panel_type' => ['required', 'in:cpanel'],
            'username' => ['required', 'string', 'max:100'],
            'api_token' => ['required', 'string', 'max:5000'],
        ]);

        $server = Server::create([
            'name' => $data['name'],
            'hostname' => preg_replace('/^https?:\\/\\//i', '', rtrim($data['hostname'], '/')),
            'ip_address' => $data['ip_address'] ?? null,
            'nameserver1' => strtolower($data['nameserver1'] ?? '') ?: null,
            'nameserver2' => strtolower($data['nameserver2'] ?? '') ?: null,
            'port' => $data['port'],
            'panel_type' => $data['panel_type'],
            'module_name' => 'whm',
            'username' => $data['username'],
            'credentials' => ['api_token' => $data['api_token']],
            'status' => 'active',
        ]);

        try {
            $result = (new WhmApiClient($server))->testConnection();
            $server->forceFill([
                'last_checked_at' => now(),
                'last_check_message' => 'Connected; WHM version '.$result['version'],
            ])->save();

            return back()->with('status', 'Server saved and WHM connection verified ('.$result['version'].').');
        } catch (Throwable $exception) {
            $message = $this->friendlyConnectionError($exception->getMessage());
            $server->forceFill([
                'last_checked_at' => now(),
                'last_check_message' => $message,
            ])->save();

            return back()->withErrors(['server' => 'Server saved, but WHM connection failed: '.$message]);
        }
    }

    public function test(Request $request, Server $server): RedirectResponse
    {
        $this->authorizeAdmin($request);
        try {
            $result = (new WhmApiClient($server))->testConnection();
            $server->forceFill([
                'last_checked_at' => now(),
                'last_check_message' => 'Connected; WHM version '.$result['version'],
            ])->save();
            return back()->with('status', 'WHM connection successful: '.$result['version']);
        } catch (Throwable $exception) {
            $message = $this->friendlyConnectionError($exception->getMessage());
            $server->forceFill([
                'last_checked_at' => now(),
                'last_check_message' => $message,
            ])->save();
            return back()->withErrors(['server' => 'WHM connection failed: '.$message]);
        }
    }

    private function friendlyConnectionError(string $message): string
    {
        if (str_contains($message, 'HTTP 403')) {
            return 'HTTP 403 Forbidden: WHM received the request but denied access. Check that the API token belongs to the exact WHM API username, the token is enabled and not expired, the token has the required WHM API privileges, and the billing server IP is allowed by WHM Host Access Control/firewall. Do not use a cPanel account token; create a WHM API token in WHM as root or an authorized reseller.';
        }
        if (str_contains($message, 'cURL error 60') || str_contains($message, 'SSL certificate')) {
            return 'TLS certificate validation failed. Use the server hostname covered by a valid certificate on port 2087; do not disable SSL verification.';
        }
        if (str_contains($message, 'cURL error 7') || str_contains($message, 'timed out')) {
            return 'Could not reach WHM on port 2087. Check DNS A record, server firewall/CSF, provider firewall and network routing.';
        }
        return mb_substr($message, 0, 1200);
    }

    public function toggle(Request $request, Server $server): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $server->status = $server->status === 'active' ? 'disabled' : 'active';
        $server->save();
        return back()->with('status', 'Server status updated.');
    }
}
