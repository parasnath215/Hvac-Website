<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('sort_order')->get();
        return Inertia::render('admin/AdminProducts', [
            'products' => $products
        ]);
    }

    public function store(Request $request)
    {
        if ($request->has('features') && is_string($request->input('features'))) {
            $request->merge([
                'features' => json_decode($request->input('features'), true)
            ]);
        }

        $validated = $request->validate([
            'category' => 'required|string',
            'subcategory' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'brand' => 'required|string',
            'price' => 'nullable|string',
            'capacity' => 'nullable|string',
            'features' => 'nullable|array',
            'image_url' => 'nullable|string',
            'brochure_url' => 'nullable|string',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products/images', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        if ($request->hasFile('brochure')) {
            $path = $request->file('brochure')->store('products/brochures', 'public');
            $validated['brochure_url'] = '/storage/' . $path;
        }

        Product::create($validated);

        return redirect()->back()->with('success', 'Product created successfully.');
    }

    public function update(Request $request, Product $product)
    {
        if ($request->has('features') && is_string($request->input('features'))) {
            $request->merge([
                'features' => json_decode($request->input('features'), true)
            ]);
        }

        $validated = $request->validate([
            'category' => 'required|string',
            'subcategory' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'brand' => 'required|string',
            'price' => 'nullable|string',
            'capacity' => 'nullable|string',
            'features' => 'nullable|array',
            'image_url' => 'nullable|string',
            'brochure_url' => 'nullable|string',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products/images', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        if ($request->hasFile('brochure')) {
            $path = $request->file('brochure')->store('products/brochures', 'public');
            $validated['brochure_url'] = '/storage/' . $path;
        }

        $product->update($validated);

        return redirect()->back()->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully.');
    }
}
