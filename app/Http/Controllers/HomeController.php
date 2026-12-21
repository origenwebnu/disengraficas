<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()->where('published', true)->orderBy('sort_order')->limit(8)->get();
        $featured = Product::query()
            ->with(['images' => fn ($q) => $q->limit(1)])
            ->where('published', true)
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        return view('home', compact('categories', 'featured'));
    }
}