<?php

namespace App\Support;

class ProductImageUrl
{
    public static function baseUrl(): ?string
    {
        $base = trim((string) env('PRODUCT_IMAGES_BASE_URL', ''));

        return $base !== '' ? rtrim($base, '/') : null;
    }

    /** Path under /images/ on the remote host, e.g. stories/virtuemart/product/foo.jpg */
    public static function relativeUnderImages(string $url): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        $path = $url;
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            $parsed = parse_url($url);
            $path = $parsed['path'] ?? '';
        }

        $path = '/'.ltrim($path, '/');

        if (preg_match('#/images/(.+)$#', $path, $m)) {
            return $m[1];
        }

        if (str_starts_with(ltrim($path, '/'), 'images/')) {
            return substr(ltrim($path, '/'), strlen('images/'));
        }

        return null;
    }

    public static function toPublicUrl(string $storedUrl): string
    {
        $base = self::baseUrl();
        if ($base === null) {
            return $storedUrl;
        }

        $rel = self::relativeUnderImages($storedUrl);
        if ($rel === null || $rel === '') {
            return $storedUrl;
        }

        return $base.'/'.ltrim($rel, '/');
    }

    /** @return string|null New absolute URL, or null if path could not be resolved */
    public static function rewriteToBase(string $storedUrl, ?string $base = null): ?string
    {
        $base = $base !== null && $base !== '' ? rtrim($base, '/') : self::baseUrl();
        if ($base === null || $base === '') {
            return null;
        }

        $rel = self::relativeUnderImages($storedUrl);
        if ($rel === null || $rel === '') {
            return null;
        }

        return $base.'/'.ltrim($rel, '/');
    }
}