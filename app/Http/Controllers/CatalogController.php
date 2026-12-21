<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->where('published', true)->orderBy('sort_order')->get();
        $category = null;
        if ($request->filled('categoria')) {
            $category = $categories->firstWhere('slug', $request->string('categoria'));
        }

        $products = Product::query()
            ->with(['images' => fn ($q) => $q->limit(1)])
            ->where('published', true)
            ->when($category, fn ($q) => $q->whereHas('categories', fn ($c) => $c->where('categories.id', $category->id)))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(function ($w) use ($term) {
                    $w->where('name', 'like', $term)->orWhere('description', 'like', $term);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('catalog.index', compact('categories', 'category', 'products'));
    }

    public function show(string $slug): View
    {
        $product = Product::with(['images', 'categories'])
            ->where('slug', $slug)
            ->where('published', true)
            ->firstOrFail();

        return view('catalog.show', compact('product'));
    }
}