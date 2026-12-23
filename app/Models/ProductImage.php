<?php

namespace App\Models;

use App\Support\ProductImageUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    public $timestamps = false;

    protected $fillable = ['product_id', 'url', 'alt', 'sort_order'];

    /** @return Attribute<string, string> */
    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ProductImageUrl::toPublicUrl($value),
            set: fn (string $value) => $value,
        );
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}