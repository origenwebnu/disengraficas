@extends('layouts.app')
@section('title', $category->name ?? 'Catálogo')
@section('content')
@php($legacyCatalog = $legacyCatalog ?? false)
<div class="max-w-6xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold">{{ $category->name ?? 'Catálogo' }}</h1>
    @if(!empty($categoryDescriptionHtml))
        <div class="product-html mt-6 max-w-none">{!! $categoryDescriptionHtml !!}</div>
    @endif
    <div class="flex flex-wrap gap-2 mt-6">
        @if($legacyCatalog)
            <a href="{{ route('catalog.legacy_root') }}" class="px-4 py-2 rounded-full text-sm {{ !$category ? 'bg-brand-500 text-white' : 'border border-brand-200' }}">Todas</a>
            @foreach($categories as $c)
                <a href="{{ route('catalog.legacy_category', $c->slug) }}" class="px-4 py-2 rounded-full text-sm {{ ($category && $category->id === $c->id) ? 'bg-brand-500 text-white' : 'border border-brand-200' }}">{{ $c->name }}</a>
            @endforeach
        @else
            <a href="{{ route('catalog.index') }}" class="px-4 py-2 rounded-full text-sm {{ !$category ? 'bg-brand-500 text-white' : 'border border-brand-200' }}">Todos</a>
            @foreach($categories as $c)
                <a href="{{ route('catalog.index', ['categoria' => $c->slug]) }}" class="px-4 py-2 rounded-full text-sm {{ ($category && $category->id === $c->id) ? 'bg-brand-500 text-white' : 'border border-brand-200' }}">{{ $c->name }}</a>
            @endforeach
        @endif
    </div>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 mt-8">
        @foreach($products as $p)
            <a href="{{ $p->legacyDetailPath() }}" class="rounded-2xl border bg-white overflow-hidden shadow-sm hover:border-brand-300">
                @if($p->images->first())
                    <img src="{{ $p->images->first()->url }}" alt="" class="w-full aspect-[4/3] object-cover">
                @endif
                <div class="p-4">
                    <h3 class="font-semibold">{{ $p->name }}</h3>
                    <p class="text-sm text-brand-600 mt-2">{{ (float)$p->price > 0 ? '$'.number_format($p->price, 0, ',', '.').' COP' : 'Cotizar' }}</p>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection