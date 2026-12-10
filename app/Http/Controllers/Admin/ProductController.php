<?php
namespace App\\Http\\Controllers\\Admin;

use App\\Http\\Controllers\\Controller;
use App\\Models\\Product;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Str;
use Illuminate\\View\\View;

class ProductController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless(in_array($request->user()->role, ['admin','staff'], true), 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);
        $products = Product::latest()->paginate(25);
        return view('admin.products.index', compact('products'));
    }

    public function create(Request $request): View
    {
        $this->authorizeAdmin($request);
        return view('admin.products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $data = $request->validate([
            'group_name'=>['required','string','max:100'],
            'type'=>['required','in:shared_hosting,reseller_hosting,vps,dedicated_server,domain,ssl,other'],
            'name'=>['required','string','max:255'],
            'description'=>['nullable','string','max:10000'],
            'setup_fee'=>['required','numeric','min:0'],
            'price'=>['required','numeric','min:0'],
            'currency'=>['required','regex:/^[A-Z]{3}$/'],
            'billing_cycle'=>['required','in:one_time,monthly,quarterly,semi_annually,annually,biennially,triennially'],
            'status'=>['required','in:draft,active,hidden'],
        ]);
        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
        Product::create($data);
        return redirect()->route('admin.products.index')->with('status','Product created successfully.');
    }
}
