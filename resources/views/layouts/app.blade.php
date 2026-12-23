@php
    use App\Support\PublicAsset;

    $contact = $siteContact ?? [
        'whatsapp_url' => 'https://wa.me/573168541909',
        'phone_display' => '(57 1) 4761288',
        'phone_tel' => '+5714761288',
        'facebook_url' => '',
        'instagram_url' => '',
        'youtube_url' => '',
    ];
    $siteCss = PublicAsset::url('css/app.css');
    $siteJs = PublicAsset::url('js/site.js');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Disengraficas')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" href="{{ $siteCss }}" as="style">
    <link rel="stylesheet" href="{{ $siteCss }}">
    <style>
        .site-header{position:fixed;top:0;left:0;right:0;z-index:50;background:#fff;border-bottom:1px solid #e4f6d0}
        body.site-body{padding-top:4rem;margin:0;min-height:100vh}
        .site-header .site-logo{max-height:2.5rem;width:auto;height:auto;display:block}
        @media(min-width:768px){body.site-body{padding-top:4.25rem}.site-header .site-logo{max-height:2.75rem}}
    </style>
    @stack('head')
</head>
<body class="site-body min-h-screen flex flex-col bg-[#fafdf7] text-neutral-900 font-sans">
<header id="site-header" class="site-header border-b border-brand-100 transition-shadow">
    <div class="max-w-7xl mx-auto px-4 h-16 md:h-[4.25rem] flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="shrink-0">
            <img src="/images/logo-2026.png" alt="Disengraficas" class="site-logo h-10 md:h-11 w-auto" width="180" height="44" decoding="async"
                 onerror="this.onerror=null;this.src='/brand/logo.png';">
        </a>
        <div class="flex items-center gap-3 md:gap-6 ml-auto">
            <nav class="hidden lg:flex flex-wrap items-center justify-end gap-x-5 gap-y-1 text-sm font-medium text-neutral-700">
                <a href="{{ route('home') }}" class="hover:text-brand-600">Inicio</a>
                <a href="{{ route('catalog.legacy_root') }}" class="hover:text-brand-600">Cajas plegadizas</a>
                <a href="/cajas-plegadizas" class="hover:text-brand-600">Empaques laboratorio</a>
                <a href="/acerca-de-nosotros" class="hover:text-brand-600">Empresa</a>
                <a href="/notas-ecologicas" class="hover:text-brand-600">Notas ecológicas</a>
                <a href="/contactanos" class="hover:text-brand-600">Contacto</a>
            </nav>
            <div class="relative flex items-center">
                <button type="button" id="search-toggle" class="search-toggle p-2 rounded-full text-brand-700 hover:bg-brand-50" aria-expanded="false" aria-controls="search-flyout" aria-label="Buscar productos">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/></svg>
                </button>
                <form id="search-flyout" action="{{ route('catalog.index') }}" method="get" class="search-flyout hidden absolute right-0 top-full mt-2 z-50">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar productos…" autocomplete="off"
                           class="w-56 sm:w-72 border border-brand-200 rounded-full px-4 py-2 text-sm shadow-lg bg-white focus:outline-none focus:ring-2 focus:ring-brand-400">
                </form>
            </div>
            <button type="button" id="nav-mobile-toggle" class="lg:hidden p-2 rounded-lg text-brand-800 hover:bg-brand-50" aria-label="Menú">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>
    <div id="nav-mobile" class="lg:hidden hidden border-t border-brand-100 bg-white px-4 py-3">
        <nav class="flex flex-col gap-2 text-sm font-medium text-neutral-700">
            <a href="{{ route('home') }}" class="py-1 hover:text-brand-600">Inicio</a>
            <a href="{{ route('catalog.legacy_root') }}" class="py-1 hover:text-brand-600">Cajas plegadizas</a>
            <a href="/cajas-plegadizas" class="py-1 hover:text-brand-600">Empaques laboratorio</a>
            <a href="/acerca-de-nosotros" class="py-1 hover:text-brand-600">Empresa</a>
            <a href="/notas-ecologicas" class="py-1 hover:text-brand-600">Notas ecológicas</a>
            <a href="/contactanos" class="py-1 hover:text-brand-600">Contacto</a>
        </nav>
    </div>
</header>
<main class="flex-1 @yield('main_class')">@yield('content')</main>
<footer class="mt-auto border-t border-brand-100 bg-brand-950 text-brand-50 text-sm">
    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4">
                @if($contact['facebook_url'] ?? false)
                    <a href="{{ $contact['facebook_url'] }}" class="text-brand-200 hover:text-white" target="_blank" rel="noopener noreferrer" aria-label="Facebook">Facebook</a>
                @endif
                @if($contact['instagram_url'] ?? false)
                    <a href="{{ $contact['instagram_url'] }}" class="text-brand-200 hover:text-white" target="_blank" rel="noopener noreferrer" aria-label="Instagram">Instagram</a>
                @endif
                @if($contact['youtube_url'] ?? false)
                    <a href="{{ $contact['youtube_url'] }}" class="text-brand-200 hover:text-white" target="_blank" rel="noopener noreferrer" aria-label="YouTube">YouTube</a>
                @endif
            </div>
            <a href="tel:{{ preg_replace('/\s+/', '', $contact['phone_tel'] ?? '+5714761288') }}" class="text-brand-100 font-medium hover:text-white">
                Tel. {{ $contact['phone_display'] }}
            </a>
        </div>
        <p class="text-brand-300 text-xs mt-6 leading-relaxed">
            © {{ date('Y') }} Disengraficas — empaques ecológicos. · Diseño web: <a href="https://origenweb.co" class="underline hover:text-white" target="_blank" rel="noopener">OrigenWeb</a>
        </p>
    </div>
</footer>
<a href="{{ $contact['whatsapp_url'] }}" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
    <svg viewBox="0 0 24 24" class="w-7 h-7 fill-current" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
</a>
<script src="{{ $siteJs }}" defer></script>
@stack('scripts')
</body>
</html>