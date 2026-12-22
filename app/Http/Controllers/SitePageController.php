<?php

namespace App\Http\Controllers;

use App\Models\SitePage;
use App\Services\LegacyHtml;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SitePageController extends Controller
{
    public function show(string $slug): View|RedirectResponse
    {
        $page = SitePage::query()
            ->where('slug', $slug)
            ->where('published', true)
            ->firstOrFail();

        $page->setAttribute('body_html', LegacyHtml::rewriteLinksForApp((string) $page->body));

        return view('pages.show', compact('page'));
    }
}