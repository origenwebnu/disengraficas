@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="max-w-6xl mx-auto px-4 py-10 grid lg:grid-cols-2 gap-10">
    <div>
        @if($product->images->isNotEmpty())
            <img id="product-main-image" src="{{ $product->images->first()->url }}" class="rounded-2xl border w-full aspect-[4/3] object-cover" alt="{{ $product->name }}">
            @if($product->images->count() > 1)
                <div class="flex flex-wrap gap-2 mt-3">
                    @foreach($product->images as $image)
                        <button type="button"
                                class="rounded-lg border-2 overflow-hidden w-16 h-16 flex-shrink-0 hover:border-brand-400 focus:border-brand-500"
                                onclick="document.getElementById('product-main-image').src='{{ $image->url }}'">
                            <img src="{{ $image->url }}" alt="" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
    <div>
        <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
        <p class="mt-4 text-brand-700 font-semibold">{{ (float)$product->price > 0 ? '$'.number_format($product->price, 0, ',', '.').' COP' : 'Precio a cotizar' }}</p>
        @if($product->description_html ?? $product->description)
            <div class="product-html mt-6">{!! $product->description_html ?? $product->description !!}</div>
        @endif
        <div class="mt-10 rounded-2xl border bg-brand-50/50 p-6">
            <h2 class="text-lg font-semibold">Solicitar pedido</h2>
            <p class="text-sm text-neutral-600 mt-1">Sin pago en línea. Te contactamos para confirmar.</p>
            @if(session('success'))
                <p class="mt-4 text-brand-700 font-medium">{{ session('success') }}</p>
            @endif
            <form method="post" action="{{ route('order.store') }}" class="mt-4 space-y-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input name="customer_name" required placeholder="Nombre *" class="w-full border rounded-lg px-3 py-2">
                <input name="customer_email" type="email" required placeholder="Correo *" class="w-full border rounded-lg px-3 py-2">
                <input name="customer_phone" placeholder="Teléfono" class="w-full border rounded-lg px-3 py-2">
                <input name="company" placeholder="Empresa" class="w-full border rounded-lg px-3 py-2">
                <input name="quantity" type="number" min="1" value="1" required class="w-32 border rounded-lg px-3 py-2">
                <textarea name="notes" rows="3" placeholder="Notas del pedido" class="w-full border rounded-lg px-3 py-2"></textarea>
                <button type="submit" class="bg-brand-500 text-white px-6 py-3 rounded-full font-semibold hover:bg-brand-600">Enviar solicitud</button>
            </form>
        </div>
    </div>
</div>
@endsection