<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\LegacyHtml;
use App\Support\LegacySlug;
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

        return $this->catalogIndexView($categories, $category, $products, false);
    }

    public function showLegacyCatalog(string $categorySlug): View
    {
        $category = $this->findPublishedCategoryBySlug($categorySlug);
        $categories = Category::query()->where('published', true)->orderBy('sort_order')->get();
        $products = Product::query()
            ->with(['images' => fn ($q) => $q->orderBy('sort_order')->limit(1)])
            ->where('published', true)
            ->whereHas('categories', fn ($c) => $c->where('categories.id', $category->id))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return $this->catalogIndexView($categories, $category, $products, true);
    }

    public function show(string $slug): RedirectResponse
    {
        $product = Product::query()
            ->where('published', true)
            ->tap(fn ($q) => ProductSlugQuery::applySlugMatch($q, [$slug]))
            ->firstOrFail();

        return redirect($product->legacyDetailPath(), 301);
    }

    public function showLegacyPath(string $path): View|RedirectResponse
    {
        if (! str_contains($path, '/')) {
            return $this->showLegacyShort($path);
        }

        $segments = array_values(array_filter(explode('/', $path), fn ($s) => $s !== ''));
        if ($segments === []) {
            abort(404);
        }
        $productSlug = array_pop($segments);

        foreach (array_merge(array_reverse($segments), [null]) as $categorySlug) {
            $product = $this->findLegacyProduct($categorySlug, $productSlug);
            if ($product) {
                return $this->productView($product);
            }
        }

        abort(404);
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
        $slugCandidates = LegacySlug::suffixVariants($productSlug);

        $product = $this->legacyProductQuery($categorySlug, $slugCandidates)->first();
        if ($product) {
            return $product;
        }

        return $this->legacyProductQueryFuzzy($categorySlug, $productSlug);
    }

    private function legacyProductQueryFuzzy(?string $categorySlug, string $productSlug): ?Product
    {
        $query = Product::query()
            ->with(['images', 'categories'])
            ->where('published', true);

        if ($categorySlug) {
            $categoryIds = $this->matchingCategoryIds($categorySlug);
            if ($categoryIds === []) {
                return null;
            }
            $query->whereHas('categories', fn ($c) => $c->whereIn('categories.id', $categoryIds));
        }

        return $query->get()->first(
            fn (Product $p) => LegacySlug::matches($productSlug, (string) ($p->vm_slug ?: $p->slug))
        );
    }

    /** @param  list<string>  $slugCandidates */
    private function legacyProductQuery(?string $categorySlug, array $slugCandidates): \Illuminate\Database\Eloquent\Builder
    {
        $query = Product::query()
            ->with(['images', 'categories'])
            ->where('published', true)
            ->tap(fn ($q) => ProductSlugQuery::applySlugMatch($q, $slugCandidates));

        if ($categorySlug) {
            $categoryIds = $this->matchingCategoryIds($categorySlug);
            if ($categoryIds === []) {
                $query->whereRaw('0 = 1');
            } else {
                $query->whereHas('categories', fn ($c) => $c->whereIn('categories.id', $categoryIds));
            }
        }

        return $query;
    }

    /** @return list<int> */
    private function matchingCategoryIds(string $categorySlug): array
    {
        $ids = [];
        foreach (Category::query()->where('published', true)->get(['id', 'slug']) as $category) {
            if (LegacySlug::matches($categorySlug, (string) $category->slug)) {
                $ids[] = (int) $category->id;
            }
        }

        return $ids;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Category>  $categories
     * @param  \Illuminate\Support\Collection<int, Product>  $products
     */
    private function catalogIndexView($categories, ?Category $category, $products, bool $legacyCatalog): View
    {
        $categoryDescriptionHtml = null;
        if ($category && trim((string) $category->description) !== '') {
            $categoryDescriptionHtml = LegacyHtml::rewriteLinksForApp((string) $category->description);
        }

        return view('catalog.index', compact(
            'categories',
            'category',
            'products',
            'legacyCatalog',
            'categoryDescriptionHtml',
        ));
    }

    private function findPublishedCategoryBySlug(string $categorySlug): Category
    {
        foreach (Category::query()->where('published', true)->get() as $category) {
            if (LegacySlug::matches($categorySlug, (string) $category->slug)) {
                return $category;
            }
        }

        abort(404);
    }
}