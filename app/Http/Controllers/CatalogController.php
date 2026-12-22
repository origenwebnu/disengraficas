<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\LegacyHtml;
use App\Support\ProductSlugQuery;
use Illuminate\Http\RedirectResponse;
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
            ->with(['images' => fn ($q) => $q->orderBy('sort_order')->limit(1)])
            ->where('published', true)
            ->when($category, fn ($q) => $q->whereHas('categories', fn ($c) => $c->where('categories.id', $category->id)))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(function ($w) use ($term) {
                    $w->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term);
                    if (ProductSlugQuery::hasVmSlugColumn()) {
                        $w->orWhere('vm_slug', 'like', $term);
                    }
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('catalog.index', compact('categories', 'category', 'products'));
    }

    public function show(string $slug): RedirectResponse
    {
        $product = Product::query()
            ->where('published', true)
            ->tap(fn ($q) => ProductSlugQuery::applySlugMatch($q, [$slug]))
            ->firstOrFail();

        return redirect($product->legacyDetailPath(), 301);
    }

    public function showLegacy(string $categorySlug, string $productSlug): View|RedirectResponse
    {
        $product = $this->findLegacyProduct($categorySlug, $productSlug);
        if (! $product) {
            abort(404);
        }

        return $this->productView($product);
    }

    public function showLegacyShort(string $productSlug): View|RedirectResponse
    {
        $product = $this->findLegacyProduct(null, $productSlug);
        if (! $product) {
            abort(404);
        }

        if ($product->primaryCategory()) {
            return redirect($product->legacyDetailPath(), 301);
        }

        return $this->productView($product);
    }

    private function productView(Product $product): View
    {
        $product->setAttribute(
            'description_html',
            LegacyHtml::rewriteLinksForApp((string) $product->description)
        );

        return view('catalog.show', compact('product'));
    }

    private function findLegacyProduct(?string $categorySlug, string $productSlug): ?Product
    {
        $product = $this->legacyProductQuery($categorySlug, $productSlug)->first();
        if ($product) {
            return $product;
        }

        // Solo si no hay coincidencia exacta (ej. URL sin sufijo -1).
        $fallback = preg_replace('/-\d+$/', '', $productSlug);
        if ($fallback !== '' && $fallback !== $productSlug) {
            return $this->legacyProductQuery($categorySlug, $fallback)->first();
        }

        return null;
    }

    private function legacyProductQuery(?string $categorySlug, string $slug): \Illuminate\Database\Eloquent\Builder
    {
        $query = Product::query()
            ->with(['images', 'categories'])
            ->where('published', true)
            ->tap(fn ($q) => ProductSlugQuery::applySlugMatch($q, [$slug]));

        if ($categorySlug) {
            $query->whereHas('categories', fn ($c) => $c->where('slug', $categorySlug));
        }

        return $query;
    }
}