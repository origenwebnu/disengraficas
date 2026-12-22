<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class ProductSlugQuery
{
    public static function hasVmSlugColumn(): bool
    {
        static $has = null;
        if ($has === null) {
            $has = Schema::hasColumn((new Product)->getTable(), 'vm_slug');
        }

        return $has;
    }

    /** @param  list<string>  $candidates */
    public static function applySlugMatch(Builder $query, array $candidates): void
    {
        $candidates = array_values(array_filter($candidates));
        if ($candidates === []) {
            return;
        }

        $query->where(function (Builder $q) use ($candidates) {
            $q->whereIn('slug', $candidates);
            if (self::hasVmSlugColumn()) {
                $q->orWhereIn('vm_slug', $candidates);
            }
        });
    }
}