<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id', 'legacy_vm_id', 'slug', 'vm_slug', 'sku', 'name', 'description', 'price', 'published', 'featured_on_home', 'sort_order',
    ];

    protected $casts = [
        'published' => 'boolean',
        'featured_on_home' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_product', 'product_id', 'category_id');
    }

    public function primaryCategory(): ?Category
    {
        return $this->categories()->orderBy('sort_order')->orderBy('name')->first();
    }

    public function legacyDetailPath(): string
    {
        $catSlug = $this->primaryCategory()?->slug ?? 'catalogo';
        $productSlug = $this->vm_slug ?: $this->slug;

        return '/'.$catSlug.'/'.$productSlug.'-detail';
    }

    public function publicUrl(): string
    {
        return url($this->legacyDetailPath());
    }
}