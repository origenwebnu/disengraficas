<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar: {{ $product->name }}</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.13/dist/trix.css">
</head>
<body class="font-sans bg-neutral-50 min-h-screen p-6">
<div class="max-w-4xl mx-auto">
    <p class="mb-4"><a href="{{ route('admin.products') }}" class="text-brand-600">← Productos</a></p>
    @if(session('success'))
        <p class="mb-4 text-brand-700 font-medium">{{ session('success') }}</p>
    @endif
    <form method="post" action="{{ route('admin.products.update', $product) }}" class="bg-white rounded-xl border p-6 space-y-4">
        @csrf
        @method('PATCH')
        <h1 class="text-xl font-bold">Editar producto</h1>
        <p class="text-sm text-neutral-500">URL pública: <a class="text-brand-600 underline" href="{{ $product->legacyDetailPath() }}" target="_blank" rel="noopener">{{ $product->legacyDetailPath() }}</a></p>
        <label class="block">
            <span class="text-sm font-medium">Nombre</span>
            <input name="name" value="{{ old('name', $product->name) }}" required class="mt-1 w-full border rounded-lg px-3 py-2">
        </label>
        <label class="block">
            <span class="text-sm font-medium">Descripción (HTML)</span>
            <input type="hidden" name="description" id="description" value="{{ old('description', $product->description) }}">
            <trix-editor input="description" class="mt-1 border rounded-lg min-h-[280px] product-html"></trix-editor>
        </label>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="published" value="1" @checked(old('published', $product->published))>
            <span class="text-sm">Publicado en catálogo</span>
        </label>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="featured_on_home" value="1" @checked(old('featured_on_home', $product->featured_on_home))>
            <span class="text-sm">Destacado en inicio (máx. 8; si hay menos, se completan con los últimos agregados)</span>
        </label>
        <button type="submit" class="bg-brand-500 text-white px-6 py-2 rounded-full font-semibold">Guardar</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/trix@2.1.13/dist/trix.js"></script>
</body>
</html>