<?php

namespace App\Http\Controllers;

use App\Support\HomeCatalog;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = HomeCatalog::categoriesWithCovers();
        $featured = HomeCatalog::featuredProducts(8);
        $bannerSlides = [
            ['src' => '/images/bn1.jpeg', 'alt' => 'Disengraficas'],
            ['src' => '/images/bn2.jpeg', 'alt' => 'Empaques ecológicos'],
            ['src' => '/images/bn3.jpeg', 'alt' => 'Cajas plegadizas'],
            ['src' => '/images/bn4.jpeg', 'alt' => 'Calidad gráfica'],
        ];

        return view('home', compact('categories', 'featured', 'bannerSlides'));
    }
}