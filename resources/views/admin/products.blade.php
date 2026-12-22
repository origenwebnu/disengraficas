<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Productos</title><link rel="stylesheet" href="/css/app.css"></head>
<body class="p-6 font-sans">
<div class="max-w-6xl mx-auto">
    <a href="{{ route('admin.orders') }}" class="text-green-700">← Pedidos</a>
    <a href="{{ route('admin.pages') }}" class="text-green-700">Páginas</a>
    <a href="{{ route('admin.news') }}" class="text-green-700">Notas</a>
    <a href="{{ route('admin.settings') }}" class="text-green-700">Configuración</a>
    <h1 class="text-2xl font-bold mt-4">Productos ({{ $products->count() }})</h1>
    <ul class="mt-6 space-y-2">
        @foreach($products as $p)
            <li class="border bg-white p-3 rounded flex justify-between gap-2 items-center">
                <a href="{{ $p->legacyDetailPath() }}" class="text-green-700 font-medium" target="_blank" rel="noopener">{{ $p->name }}</a>
                <a href="{{ route('admin.products.edit', $p) }}" class="text-sm text-neutral-600 underline">Editar</a>
            </li>
        @endforeach
    </ul>
</div>
</body>
</html>