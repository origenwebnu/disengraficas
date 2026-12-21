@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="max-w-6xl mx-auto px-4 py-10 grid lg:grid-cols-2 gap-10">
    <div>
        @if($product->images->first())
            <img src="{{ $product->images->first()->url }}" class="rounded-2xl border w-full" alt="">
        @endif
    </div>
    <div>
        <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
        <p class="mt-4 text-brand-700 font-semibold">{{ (float)$product->price > 0 ? '$'.number_format($product->price, 0, ',', '.').' COP' : 'Precio a cotizar' }}</p>
        @if($product->description)
            <p class="mt-6 text-neutral-700">{{ $product->description }}</p>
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