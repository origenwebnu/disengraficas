@extends('layouts.app')
@section('title', 'Disengraficas | Catálogo')
@section('content')
<section class="bg-gradient-to-br from-brand-500 to-brand-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-16">
        <p class="text-brand-100 text-sm font-semibold uppercase">Empaques ecológicos</p>
        <h1 class="text-4xl font-bold mt-2">Catálogo de productos</h1>
        <p class="mt-4 max-w-2xl text-lg text-brand-50/95">Consulta nuestros empaques y envía tu solicitud de pedido en línea.</p>
        <a href="{{ route('catalog.index') }}" class="inline-block mt-8 bg-white text-brand-700 px-6 py-3 rounded-full font-semibold">Ver catálogo</a>
    </div>
</section>
<div class="max-w-6xl mx-auto px-4 py-14">
    <h2 class="text-2xl font-bold">Categorías</h2>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mt-6">
        @foreach($categories as $c)
            <a href="{{ route('catalog.index', ['categoria' => $c->slug]) }}" class="rounded-xl border border-brand-100 bg-white p-5 shadow-sm hover:border-brand-400">
                <h3 class="font-semibold text-brand-800">{{ $c->name }}</h3>
            </a>
        @endforeach
    </div>
</div>
@endsection