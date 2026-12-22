<?php

namespace App\Services;

class LegacyHtml
{
    /** Descripción VirtueMart: conservar HTML y enlaces. */
    public static function normalizeDescription(string $html): string
    {
        if ($html === '') {
            return '';
        }
        $html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $html = str_replace(["\r\n", "\r"], "\n", $html);

        return trim($html);
    }

    public static function rewriteLinksForApp(string $html): string
    {
        if ($html === '') {
            return '';
        }

        $base = rtrim((string) config('app.url'), '/');
        return preg_replace('#https?://(?:www\.)?disengraficas\.com#i', $base, $html) ?? $html;
    }
}