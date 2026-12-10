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
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'panel_type' => ['required', 'in:cpanel'],
            'username' => ['required', 'string', 'max:100'],
            'api_token' => ['required', 'string', 'max:5000'],
        ]);

        Server::create([
            'name' => $data['name'],
            'hostname' => $data['hostname'],
            'port' => $data['port'],
            'panel_type' => $data['panel_type'],
            'module_name' => 'whm',
            'username' => $data['username'],
            'credentials' => ['api_token' => $data['api_token']],
            'status' => 'active',
        ]);

        return back()->with('status', 'Server saved. API token is encrypted at rest.');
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
            $server->forceFill([
                'last_checked_at' => now(),
                'last_check_message' => mb_substr($exception->getMessage(), 0, 2000),
            ])->save();

            return back()->withErrors(['server' => 'WHM connection failed: '.$exception->getMessage()]);
        }
    }

    public function toggle(Request $request, Server $server): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $server->status = $server->status === 'active' ? 'disabled' : 'active';
        $server->save();

        return back()->with('status', 'Server status updated.');
    }
}
