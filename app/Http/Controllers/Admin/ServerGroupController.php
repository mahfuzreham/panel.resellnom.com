<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServerGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServerGroupController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()->role === 'admin', 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);
        $groups = ServerGroup::withCount('servers')->orderBy('name')->get();
        return view('admin.server-groups.index', compact('groups'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $data = $request->validate([
            'name' => ['required','string','max:100','unique:server_groups,name'],
            'description' => ['nullable','string','max:255'],
            'fill_active' => ['nullable','boolean'],
        ]);
        ServerGroup::create($data + ['fill_active' => false]);
        return back()->with('status', 'Server group created.');
    }

    public function update(Request $request, ServerGroup $serverGroup): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $data = $request->validate([
            'name' => ['required','string','max:100','unique:server_groups,name,'.$serverGroup->id],
            'description' => ['nullable','string','max:255'],
            'fill_active' => ['nullable','boolean'],
        ]);
        $serverGroup->update($data + ['fill_active' => false]);
        return back()->with('status', 'Server group updated.');
    }

    public function destroy(Request $request, ServerGroup $serverGroup): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $serverGroup->delete();
        return back()->with('status', 'Server group deleted. Servers themselves were not deleted.');
    }
}
