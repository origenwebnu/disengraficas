<?php

namespace App\Http\Controllers;

use App\Models\NewsPost;
use App\Services\LegacyHtml;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $posts = NewsPost::query()
            ->where('published', true)
            ->orderByDesc('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('news.index', compact('posts'));
    }

    public function show(string $slug): View
    {
        $post = NewsPost::query()
            ->where('slug', $slug)
            ->where('published', true)
            ->firstOrFail();

        $post->setAttribute('intro_html', LegacyHtml::rewriteLinksForApp((string) $post->intro));
        $post->setAttribute('body_html', LegacyHtml::rewriteLinksForApp((string) $post->body));

        return view('news.show', compact('post'));
    }
}