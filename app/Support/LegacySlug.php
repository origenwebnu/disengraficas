<?php

namespace App\Support;

class LegacySlug
{
    public static function fold(string $slug): string
    {
        $slug = rawurldecode(trim($slug));
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $slug);

        return strtolower($ascii !== false ? $ascii : $slug);
    }

    public static function matches(string $urlSlug, string $storedSlug): bool
    {
        $urlSlug = trim($urlSlug);
        $storedSlug = trim($storedSlug);
        if ($urlSlug === '' || $storedSlug === '') {
            return false;
        }
        if ($urlSlug === $storedSlug) {
            return true;
        }
        if (self::fold($urlSlug) === self::fold($storedSlug)) {
            return true;
        }

        $urlVariants = self::suffixVariants($urlSlug);
        $storedVariants = self::suffixVariants($storedSlug);
        foreach ($urlVariants as $u) {
            foreach ($storedVariants as $s) {
                if ($u === $s || self::fold($u) === self::fold($s)) {
                    return true;
                }
            }
        }

        return false;
    }

    /** @return list<string> */
    public static function suffixVariants(string $slug): array
    {
        $variants = [$slug];
        $stripped = preg_replace('/-\d+$/', '', $slug);
        if (is_string($stripped) && $stripped !== '' && $stripped !== $slug) {
            $variants[] = $stripped;
        }

        return array_values(array_unique($variants));
    }
}