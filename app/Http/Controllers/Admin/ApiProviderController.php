<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Throwable;

class ApiProviderController extends Controller
{
    private function guard(Request $request): void
    {
        abort_unless($request->user()->role === 'admin', 403);
    }

    public function index(Request $request): View
    {
        $this->guard($request);
        $providers = ApiProvider::latest()->paginate(20);
        return view('admin.api-providers.index', compact('providers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->guard($request);
        $data = $this->validated($request, true);
        $data['credentials'] = $this->credentials($data);
        unset($data['api_secret'], $data['api_key'], $data['username'], $data['password'], $data['custom_header_value']);
        $data['is_enabled'] = false;
        ApiProvider::create($data);
        return back()->with('status','API provider saved disabled. Test the connection, then enable it.');
    }

    public function update(Request $request, ApiProvider $apiProvider): RedirectResponse
    {
        $this->guard($request);
        $data = $this->validated($request, false);
        $credentials = $apiProvider->credentials ?? [];
        $newCredentials = $this->credentials($data);
        foreach ($newCredentials as $key => $value) {
            if ($value !== null && $value !== '') $credentials[$key] = $value;
        }
        $data['credentials'] = $credentials;
        unset($data['api_secret'], $data['api_key'], $data['username'], $data['password'], $data['custom_header_value']);
        $data['is_enabled'] = false;
        $data['last_test_status'] = null;
        $data['last_test_message'] = 'Configuration changed; test connection again.';
        $apiProvider->update($data);
        return back()->with('status','API provider updated and disabled until connection is tested again.');
    }

    public function test(Request $request, ApiProvider $apiProvider): RedirectResponse
    {
        $this->guard($request);
        try {
            $url = rtrim($apiProvider->base_url, '/') . ($apiProvider->test_path ? '/' . ltrim($apiProvider->test_path, '/') : '');
            $host = parse_url($url, PHP_URL_HOST);
            $ip = $host ? gethostbyname($host) : false;
            if (!$host || !$ip || filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                throw new \RuntimeException('Provider URL must resolve to a public IP address. Private, local and reserved hosts are blocked.');
            }
            $http = Http::timeout(15)->connectTimeout(8)->withHeaders(['Accept'=>'application/json']);
            $credentials = $apiProvider->credentials ?? [];
            $response = match ($apiProvider->auth_type) {
                'bearer' => $http->withToken((string)($credentials['api_secret'] ?? ''))->get($url),
                'api_key_header' => $http->withHeader($apiProvider->auth_header ?: 'X-API-Key', (string)($credentials['api_key'] ?? ''))->get($url),
                'basic' => $http->withBasicAuth((string)($credentials['username'] ?? ''), (string)($credentials['password'] ?? ''))->get($url),
                'custom_header' => $http->withHeader($apiProvider->auth_header ?: 'Authorization', (string)($credentials['custom_header_value'] ?? ''))->get($url),
                default => $http->get($url),
            };
            $ok = $response->successful();
            $message = $ok ? 'HTTP '.$response->status().' — endpoint reachable.' : 'HTTP '.$response->status().' — provider rejected the test request.';
            $apiProvider->update(['last_tested_at'=>now(),'last_test_status'=>$ok?'success':'failed','last_test_message'=>$message,'is_enabled'=>$ok]);
            if ($ok) return back()->with('status', $message.' Provider enabled.');
            return back()->withErrors(['provider'=>$message]);
        } catch (Throwable $e) {
            $message = mb_substr($e->getMessage(),0,500);
            $apiProvider->update(['last_tested_at'=>now(),'last_test_status'=>'failed','last_test_message'=>$message,'is_enabled'=>false]);
            return back()->withErrors(['provider'=>'Connection test failed: '.$message]);
        }
    }

    public function toggle(Request $request, ApiProvider $apiProvider): RedirectResponse
    {
        $this->guard($request);
        if (!$apiProvider->is_enabled && $apiProvider->last_test_status !== 'success') {
            return back()->withErrors(['provider'=>'Test this provider successfully before enabling it.']);
        }
        $apiProvider->update(['is_enabled'=>!$apiProvider->is_enabled]);
        return back()->with('status','Provider status updated.');
    }

    public function destroy(Request $request, ApiProvider $apiProvider): RedirectResponse
    {
        $this->guard($request);
        $apiProvider->delete();
        return redirect()->route('admin.api-providers.index')->with('status','API provider and its encrypted credentials deleted.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $rules = [
            'name'=>['required','string','max:160'],
            'code'=>['required','alpha_dash','max:80','unique:api_providers,code'.($creating?'':','.$request->route('apiProvider')->id)],
            'service_type'=>['required','in:domain,hosting,both'],
            'base_url'=>['required','url','max:1000','regex:/^https:\/\//i'],
            'test_path'=>['nullable','string','max:500'],
            'auth_type'=>['required','in:bearer,api_key_header,basic,custom_header,none'],
            'auth_header'=>['nullable','string','max:120'],
            'environment'=>['required','in:sandbox,production'],
            'api_secret'=>[$creating && $request->input('auth_type')==='bearer'?'required':'nullable','string','max:5000'],
            'api_key'=>[$creating && $request->input('auth_type')==='api_key_header'?'required':'nullable','string','max:5000'],
            'username'=>[$creating && $request->input('auth_type')==='basic'?'required':'nullable','string','max:255'],
            'password'=>[$creating && $request->input('auth_type')==='basic'?'required':'nullable','string','max:5000'],
            'custom_header_value'=>[$creating && $request->input('auth_type')==='custom_header'?'required':'nullable','string','max:5000'],
        ];
        return $request->validate($rules);
    }

    private function credentials(array $data): array
    {
        return match ($data['auth_type']) {
            'bearer' => ['api_secret'=>$data['api_secret'] ?? null],
            'api_key_header' => ['api_key'=>$data['api_key'] ?? null],
            'basic' => ['username'=>$data['username'] ?? null,'password'=>$data['password'] ?? null],
            'custom_header' => ['custom_header_value'=>$data['custom_header_value'] ?? null],
            default => [],
        };
    }
}
