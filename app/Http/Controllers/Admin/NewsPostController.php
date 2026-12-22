<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsPostController extends Controller
{
    public function index(): View
    {
        $posts = NewsPost::orderByDesc('sort_order')->orderBy('title')->get();

        return view('admin.news', compact('posts'));
    }

    public function edit(NewsPost $post): View
    {
        return view('admin.news-edit', compact('post'));
    }

    public function update(Request $request, NewsPost $post): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9\-]+$/'],
            'intro' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'published' => ['sometimes', 'boolean'],
        ]);

        $post->update([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'intro' => $data['intro'] ?? '',
            'body' => $data['body'] ?? '',
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'published' => $request->boolean('published'),
        ]);

        return redirect()->route('admin.news.edit', $post)->with('success', 'Nota guardada.');
    }
}