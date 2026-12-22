<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SitePageController extends Controller
{
    public function index(): View
    {
        $pages = SitePage::orderBy('title')->get();

        return view('admin.pages', compact('pages'));
    }

    public function edit(SitePage $page): View
    {
        return view('admin.page-edit', compact('page'));
    }

    public function update(Request $request, SitePage $page): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'published' => ['sometimes', 'boolean'],
        ]);

        $page->update([
            'title' => $data['title'],
            'body' => $data['body'] ?? '',
            'published' => $request->boolean('published'),
        ]);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Página guardada.');
    }
}