<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with('categories')->orderBy('sort_order')->get();

        return view('admin.products', compact('products'));
    }

    public function edit(Product $product): View
    {
        return view('admin.product-edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'published' => ['sometimes', 'boolean'],
            'featured_on_home' => ['sometimes', 'boolean'],
        ]);

        $payload = [
            'name' => $data['name'],
            'description' => $data['description'] ?? '',
            'published' => $request->boolean('published'),
        ];
        if (Schema::hasColumn('products', 'featured_on_home')) {
            $payload['featured_on_home'] = $request->boolean('featured_on_home');
        }
        $product->update($payload);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Producto actualizado.');
    }
}