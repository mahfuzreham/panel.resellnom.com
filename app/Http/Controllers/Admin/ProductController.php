<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Server;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless(in_array($request->user()->role, ['admin', 'staff'], true), 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);
        $products = Product::with('server')->latest()->paginate(25);

        return view('admin.products.index', compact('products'));
    }

    public function create(Request $request): View
    {
        $this->authorizeAdmin($request);
        $servers = Server::where('status', 'active')->orderBy('name')->get();

        return view('admin.products.create', compact('servers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $data = $request->validate([
            'group_name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:shared_hosting,reseller_hosting,vps,dedicated_server,domain,ssl,other'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'setup_fee' => ['required', 'numeric', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'regex:/^[A-Z]{3}$/'],
            'billing_cycle' => ['required', 'in:one_time,monthly,quarterly,semi_annually,annually,biennially,triennially'],
            'status' => ['required', 'in:draft,active,hidden'],
            'auto_provision' => ['nullable', 'boolean'],
            'server_id' => ['nullable', 'required_if:auto_provision,1', 'integer', 'exists:servers,id'],
            'package_name' => ['nullable', 'required_if:auto_provision,1', 'string', 'max:100'],
        ]);

        $autoProvision = $request->boolean('auto_provision');
        if ($autoProvision) {
            abort_unless(in_array($data['type'], ['shared_hosting', 'reseller_hosting'], true), 422, 'WHM auto-provisioning is currently available for shared and reseller hosting products only.');
            abort_unless(Server::whereKey($data['server_id'])->where('status', 'active')->where('panel_type', 'cpanel')->exists(), 422, 'Select an active cPanel/WHM server.');
        }

        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
        $data['auto_provision'] = $autoProvision;
        $data['module_name'] = $autoProvision ? 'whm' : null;
        $data['server_id'] = $autoProvision ? $data['server_id'] : null;
        $data['package_name'] = $autoProvision ? trim($data['package_name']) : null;

        Product::create($data);

        return redirect()->route('admin.products.index')->with('status', 'Product created successfully.');
    }
}
