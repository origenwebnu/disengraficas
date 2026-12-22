<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class HomeCatalog
{
    /** @return Collection<int, Category> */
    public static function categoriesWithCovers(): Collection
    {
        $categories = Category::query()
            ->where('published', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        foreach ($categories as $category) {
            $product = Product::query()
                ->where('published', true)
                ->whereHas('categories', fn ($q) => $q->where('categories.id', $category->id))
                ->whereHas('images')
                ->with(['images' => fn ($q) => $q->orderBy('sort_order')->limit(1)])
                ->orderBy('sort_order')
                ->first();

            $category->setAttribute('cover_url', $product?->images->first()?->url);
        }

        return $categories;
    }

    /** @return Collection<int, Product> */
    public static function featuredProducts(int $limit = 8): Collection
    {
        $imageLoad = fn ($q) => $q->orderBy('sort_order')->limit(1);

        if (! self::hasFeaturedColumn()) {
            return self::latestProductsQuery($imageLoad, $limit)->get();
        }

        $picked = Product::query()
            ->with(['images' => $imageLoad])
            ->where('published', true)
            ->where('featured_on_home', true)
            ->orderByDesc('id')
            ->limit($limit)
            ->get();

        if ($picked->count() >= $limit) {
            return $picked;
        }

        $exclude = $picked->pluck('id')->all();
        $fill = self::latestProductsQuery($imageLoad, $limit - $picked->count())
            ->when($exclude !== [], fn ($q) => $q->whereNotIn('id', $exclude))
            ->get();

        return $picked->concat($fill);
    }

    private static function latestProductsQuery(callable $imageLoad, int $limit): \Illuminate\Database\Eloquent\Builder
    {
        $query = Product::query()
            ->with(['images' => $imageLoad])
            ->where('published', true)
            ->limit($limit);

        try {
            if (Schema::hasColumn('products', 'created_at')) {
                return $query->orderByDesc('created_at');
            }
        } catch (\Throwable) {
            // fall through
        }

        return $query->orderByDesc('id');
    }

    private static function hasFeaturedColumn(): bool
    {
        try {
            return Schema::hasColumn('products', 'featured_on_home');
        } catch (\Throwable) {
            return false;
        }
    }
}