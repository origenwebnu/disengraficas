<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Productos</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="p-6 font-sans">
<div class="max-w-6xl mx-auto">
    <a href="{{ route('admin.orders') }}" class="text-green-700">← Pedidos</a>
    <h1 class="text-2xl font-bold mt-4">Productos ({{ $products->count() }})</h1>
    <ul class="mt-6 space-y-2">
        @foreach($products as $p)
            <li class="border bg-white p-3 rounded"><a href="{{ route('catalog.show', $p->slug) }}" class="text-green-700 font-medium">{{ $p->name }}</a></li>
        @endforeach
    </ul>
</div>
</body>
</html>