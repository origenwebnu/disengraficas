<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsPost extends Model
{
    protected $fillable = [
        'legacy_id',
        'slug',
        'title',
        'intro',
        'body',
        'sort_order',
        'published',
    ];

    protected $casts = [
        'published' => 'boolean',
        'sort_order' => 'integer',
        'legacy_id' => 'integer',
    ];

    public function excerpt(int $length = 280): string
    {
        $text = strip_tags((string) ($this->intro ?: $this->body));
        $text = preg_replace('/\s+/u', ' ', $text) ?? '';
        $text = trim($text);
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        return mb_substr($text, 0, $length - 1).'…';
    }
}