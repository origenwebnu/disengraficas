@extends('layouts.app')
@section('title', 'Disengraficas | Empaques ecológicos')
@section('main_class', 'pt-0')
@section('content')
<section class="home-hero" aria-label="Banners">
    <div class="home-hero__slides">
        @foreach($bannerSlides as $i => $slide)
            <div class="home-hero__slide {{ $i === 0 ? 'is-active' : '' }}" data-slide="{{ $i }}">
                <img src="{{ $slide['src'] }}" alt="{{ $slide['alt'] }}" class="home-hero__img" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
            </div>
        @endforeach
    </div>
    <div class="home-hero__dots" role="tablist" aria-label="Diapositivas">
        @foreach($bannerSlides as $i => $slide)
            <button type="button" class="home-hero__dot {{ $i === 0 ? 'is-active' : '' }}" data-goto="{{ $i }}" aria-label="Ir a diapositiva {{ $i + 1 }}"></button>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-16">
    <div class="text-center max-w-2xl mx-auto">
        <p class="text-brand-600 text-sm font-semibold uppercase tracking-wide">Catálogo</p>
        <h2 class="text-2xl md:text-3xl font-bold text-brand-900 mt-2">Cajas plegadizas</h2>
        <p class="text-neutral-600 mt-3">Explora nuestras líneas de empaques por categoría.</p>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-5 mt-10">
        @foreach($categories as $c)
            <a href="{{ route('catalog.legacy_category', $c->slug) }}" class="category-card group block rounded-2xl border border-brand-100 bg-white overflow-hidden shadow-sm">
                <div class="aspect-[4/3] bg-brand-50 overflow-hidden">
                    @if($c->cover_url)
                        <img src="{{ $c->cover_url }}" alt="" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-brand-300 text-xs px-2 text-center">Sin imagen</div>
                    @endif
                </div>
                <h3 class="p-3 text-center text-sm font-semibold text-brand-900 leading-snug">{{ $c->name }}</h3>
            </a>
        @endforeach
    </div>
</section>

<section class="bg-white border-y border-brand-100 py-14 md:py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-xl md:text-2xl font-bold text-center text-brand-900 uppercase tracking-wide">Productos destacados de la semana</h2>
        @if($featured->isEmpty())
            <p class="text-center text-neutral-600 mt-8">Próximamente más productos en el catálogo.</p>
        @else
            <div class="product-carousel mt-10" data-carousel>
                <button type="button" class="product-carousel__btn product-carousel__btn--prev" data-carousel-prev aria-label="Anterior">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <div class="product-carousel__viewport overflow-hidden">
                    <div class="product-carousel__track flex transition-transform duration-500 ease-out" data-carousel-track>
                        @foreach($featured->chunk(4) as $chunk)
                            <div class="product-carousel__page min-w-full grid grid-cols-2 lg:grid-cols-4 gap-4 px-1">
                                @foreach($chunk as $p)
                                    <a href="{{ $p->legacyDetailPath() }}" class="group rounded-2xl border border-brand-100 bg-[#fafdf7] overflow-hidden hover:border-brand-300 shadow-sm">
                                        @if($p->images->first())
                                            <img src="{{ $p->images->first()->url }}" alt="" class="w-full aspect-square object-cover">
                                        @else
                                            <div class="aspect-square bg-brand-50"></div>
                                        @endif
                                        <div class="p-3">
                                            <h3 class="text-sm font-semibold line-clamp-2 group-hover:text-brand-700">{{ $p->name }}</h3>
                                            <p class="text-xs text-brand-600 mt-1">{{ (float)$p->price > 0 ? '$'.number_format($p->price, 0, ',', '.') : 'Cotizar' }}</p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
                <button type="button" class="product-carousel__btn product-carousel__btn--next" data-carousel-next aria-label="Siguiente">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        @endif
    </div>
</section>

<section class="home-cta">
    <div class="max-w-7xl mx-auto px-4 py-14 md:py-20 text-center text-white">
        <p class="text-brand-100 text-xs md:text-sm font-semibold uppercase tracking-[0.2em]">Simplemente la mejor opción</p>
        <h2 class="text-2xl md:text-4xl font-bold mt-4 max-w-4xl mx-auto leading-tight">Fabricación y comercialización de productos gráficos para resolver las necesidades de nuestros clientes</h2>
        <div class="grid md:grid-cols-3 gap-8 md:gap-6 mt-12 max-w-5xl mx-auto text-left md:text-center">
            <div class="home-cta__cell">
                <p class="text-lg font-bold uppercase">Comunícate</p>
                <p class="text-brand-100 mt-2 text-sm">Escríbenos y resolvemos tus dudas.</p>
                <a href="/contactanos" class="inline-block mt-4 text-sm font-semibold underline hover:text-brand-50">Contáctanos</a>
            </div>
            <div class="home-cta__cell md:border-x border-white/20 md:px-6">
                <p class="text-xs uppercase text-brand-100">Llámanos</p>
                <p class="text-2xl md:text-3xl font-bold mt-2">{{ ($siteContact ?? [])['phone_display'] ?? '(57 1) 4761288' }}</p>
                <p class="text-brand-100 mt-2 text-sm">Soluciones impresas para tu negocio.</p>
            </div>
            <div class="home-cta__cell">
                <p class="text-lg font-bold uppercase">Calidad</p>
                <p class="text-brand-100 mt-2 text-sm">Productos, servicios y compromiso con el planeta.</p>
                <a href="/como-elegir-mi-empaque-ecologico" class="inline-block mt-4 text-sm font-semibold underline hover:text-brand-50">Empaque ecológico</a>
            </div>
        </div>
    </div>
</section>
@endsection