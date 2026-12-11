<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Server;
use App\Models\ServerGroup;
use App\Services\Provisioning\WhmApiClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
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
        $servers = Server::with('groups')->latest()->paginate(20);
        $serverGroups = ServerGroup::orderBy('name')->get();
        $whmApiPermissions = [
            ['function'=>'version','acl'=>'basic-system-info','label'=>'Basic System Information','purpose'=>'Connection test and WHM version'],
            ['function'=>'listaccts','acl'=>'list-accts','label'=>'List Accounts','purpose'=>'Find an existing hosting account by domain'],
            ['function'=>'createacct','acl'=>'create-acct','label'=>'Create Accounts','purpose'=>'Automatically provision a new cPanel account'],
        ];
        return view('admin.servers.index', compact('servers', 'serverGroups', 'whmApiPermissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $data = $this->validatedData($request, true);
        $server = $this->persistServer(new Server(), $data, true);
        $server->groups()->sync($data['group_ids'] ?? []);
        return $this->runConnectionTest($server, 'Server saved');
    }

    public function edit(Request $request, Server $server): View
    {
        $this->authorizeAdmin($request);
        $server->load('groups');
        $serverGroups = ServerGroup::orderBy('name')->get();
        return view('admin.servers.edit', compact('server', 'serverGroups'));
    }

    public function update(Request $request, Server $server): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $data = $this->validatedData($request, false);
        $server = $this->persistServer($server, $data, false);
        $server->groups()->sync($data['group_ids'] ?? []);
        return $this->runConnectionTest($server, 'Server updated');
    }

    public function destroy(Request $request, Server $server): RedirectResponse
    {
        $this->authorizeAdmin($request);
        if (Schema::hasTable('services') && Schema::hasColumn('services', 'server_id')
            && \Illuminate\Support\Facades\DB::table('services')->where('server_id', $server->id)->exists()) {
            return back()->withErrors(['server' => 'This server is assigned to existing services. Reassign those services before deleting the server.']);
        }
        $server->groups()->detach();
        $server->delete();
        return redirect()->route('admin.servers.index')->with('status', 'Server deleted.');
    }

    private function validatedData(Request $request, bool $creating): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'hostname' => ['required', 'string', 'max:255'],
            'ip_address' => ['nullable', 'ip'],
            'assigned_ips' => ['nullable', 'string', 'max:10000'],
            'monthly_cost' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'datacenter' => ['nullable', 'string', 'max:150'],
            'max_accounts' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'nameserver1' => ['nullable', 'string', 'max:253', 'regex:/^(?=.{1,253}$)([a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\\.)+[a-zA-Z]{2,}$/'],
            'nameserver2' => ['nullable', 'string', 'max:253', 'regex:/^(?=.{1,253}$)([a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\\.)+[a-zA-Z]{2,}$/'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'panel_type' => ['required', 'in:cpanel'],
            'username' => ['required', 'string', 'max:100'],
            'api_token' => [$creating ? 'required' : 'nullable', 'string', 'max:5000'],
            'group_ids' => ['nullable', 'array'],
            'group_ids.*' => ['integer', 'exists:server_groups,id'],
        ]);
    }

    private function persistServer(Server $server, array $data, bool $creating): Server
    {
        $hostname = trim($data['hostname']);
        $hostname = preg_replace('/^https?:\\/\\//i', '', $hostname);
        $hostname = strtolower(rtrim(trim($hostname), '/:'));

        $attributes = [
            'name' => $data['name'], 'hostname' => $hostname,
            'ip_address' => $data['ip_address'] ?? null,
            'assigned_ips' => trim($data['assigned_ips'] ?? '') ?: null,
            'monthly_cost' => $data['monthly_cost'] ?? 0,
            'datacenter' => trim($data['datacenter'] ?? '') ?: null,
            'max_accounts' => $data['max_accounts'] ?? null,
            'nameserver1' => strtolower($data['nameserver1'] ?? '') ?: null,
            'nameserver2' => strtolower($data['nameserver2'] ?? '') ?: null,
            'port' => $data['port'], 'panel_type' => $data['panel_type'],
            'module_name' => 'whm', 'username' => $data['username'],
        ];
        if (!empty($data['api_token'])) $attributes['credentials'] = ['api_token' => $data['api_token']];
        if ($creating) $attributes['status'] = 'active';
        $server->fill($attributes)->save();
        return $server;
    }

    private function runConnectionTest(Server $server, string $action): RedirectResponse
    {
        try {
            $result = (new WhmApiClient($server))->testConnection();
            $server->forceFill(['last_checked_at' => now(), 'last_check_message' => 'Connected; WHM version '.$result['version']])->save();
            return redirect()->route('admin.servers.index')->with('status', $action.' and WHM connection verified ('.$result['version'].').');
        } catch (Throwable $exception) {
            $message = $this->friendlyConnectionError($exception->getMessage());
            $server->forceFill(['last_checked_at' => now(), 'last_check_message' => $message])->save();
            return redirect()->route('admin.servers.index')->withErrors(['server' => $action.', but WHM connection failed: '.$message]);
        }
    }

    public function test(Request $request, Server $server): RedirectResponse
    {
        $this->authorizeAdmin($request);
        return $this->runConnectionTest($server, 'Connection test completed');
    }

    private function friendlyConnectionError(string $message): string
    {
        if (str_contains($message, 'HTTP 403')) return 'HTTP 403 Forbidden: Check the WHM API token, WHM username, token privileges and firewall/Host Access Control.';
        if (str_contains($message, 'cURL error 60') || str_contains($message, 'SSL certificate')) return 'TLS certificate validation failed. Use the server hostname covered by a valid certificate on port 2087; SSL verification remains enabled.';
        if (str_contains($message, 'cURL error 7') || str_contains($message, 'timed out')) return 'Could not reach WHM on port 2087. Check DNS, server firewall/CSF and provider firewall.';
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
