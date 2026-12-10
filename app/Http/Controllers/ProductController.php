<?php

namespace App\\Http\\Controllers;

use App\\Models\\Product;
use Illuminate\\View\\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::where('status','active')->orderBy('sort_order')->orderBy('name')->paginate(12);
        return view('products.index', compact('products'));
    }
}
