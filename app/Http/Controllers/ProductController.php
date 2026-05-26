<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Inertia\Inertia;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
            
        return Inertia::render('ProductsPage', [
            'initialProducts' => $products
        ]);
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        
        return Inertia::render('ProductDetailPage', [
            'product' => $product
        ]);
    }
}
