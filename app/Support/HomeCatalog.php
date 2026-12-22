<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;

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
        $picked = Product::query()
            ->with(['images' => fn ($q) => $q->orderBy('sort_order')->limit(1)])
            ->where('published', true)
            ->where('featured_on_home', true)
            ->orderByDesc('updated_at')
            ->limit($limit)
            ->get();

        if ($picked->count() >= $limit) {
            return $picked;
        }

        $exclude = $picked->pluck('id')->all();
        $fill = Product::query()
            ->with(['images' => fn ($q) => $q->orderBy('sort_order')->limit(1)])
            ->where('published', true)
            ->when($exclude !== [], fn ($q) => $q->whereNotIn('id', $exclude))
            ->orderByDesc('created_at')
            ->limit($limit - $picked->count())
            ->get();

        return $picked->concat($fill);
    }
}