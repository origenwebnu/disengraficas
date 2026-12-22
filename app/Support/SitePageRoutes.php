<?php

namespace App\Support;

use App\Http\Controllers\SitePageController;
use App\Models\SitePage;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class SitePageRoutes
{
    public static function register(): void
    {
        try {
            if (! Schema::hasTable('site_pages')) {
                return;
            }

            $slugs = SitePage::query()->where('published', true)->pluck('slug');
        } catch (\Throwable) {
            return;
        }

        foreach ($slugs as $slug) {
            if (! is_string($slug) || $slug === '') {
                continue;
            }
            Route::get('/'.$slug, [SitePageController::class, 'show'])
                ->defaults('slug', $slug)
                ->name('page.'.str_replace('-', '_', $slug));
        }
    }
}