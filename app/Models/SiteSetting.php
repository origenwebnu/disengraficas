<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = ['key', 'value'];

    public static function get(string $key, ?string $default = null): ?string
    {
        try {
            if (! self::hasSettingsTable()) {
                return $default;
            }
            $all = Cache::remember('site_settings', 300, function () {
                return self::query()->pluck('value', 'key')->all();
            });
        } catch (\Throwable) {
            return $default;
        }

        $value = $all[$key] ?? null;

        return ($value !== null && $value !== '') ? $value : $default;
    }

    public static function set(string $key, ?string $value): void
    {
        self::query()->updateOrCreate(['key' => $key], ['value' => $value ?? '']);
        Cache::forget('site_settings');
    }

    /** @return array<string, string> */
    public static function contactBundle(): array
    {
        return [
            'whatsapp_url' => self::get('whatsapp_url', 'https://wa.me/573168541909') ?? 'https://wa.me/573168541909',
            'phone_display' => self::get('phone_display', '(57 1) 4761288') ?? '(57 1) 4761288',
            'phone_tel' => self::get('phone_tel', '+5714761288') ?? '+5714761288',
            'facebook_url' => self::get('facebook_url', '') ?? '',
            'instagram_url' => self::get('instagram_url', '') ?? '',
            'youtube_url' => self::get('youtube_url', '') ?? '',
        ];
    }

    private static function hasSettingsTable(): bool
    {
        try {
            return Schema::hasTable('site_settings');
        } catch (\Throwable) {
            return false;
        }
    }
}