<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar: {{ $post->title }}</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.13/dist/trix.css">
</head>
<body class="font-sans bg-neutral-50 min-h-screen p-6">
<div class="max-w-4xl mx-auto">
    <p class="mb-4"><a href="{{ route('admin.news') }}" class="text-brand-600">← Notas</a></p>
    @if(session('success'))
        <p class="mb-4 text-brand-700 font-medium">{{ session('success') }}</p>
    @endif
    <form method="post" action="{{ route('admin.news.update', $post) }}" class="bg-white rounded-xl border p-6 space-y-4">
        @csrf
        @method('PATCH')
        <h1 class="text-xl font-bold">Editar nota</h1>
        <label class="block">
            <span class="text-sm font-medium">Título</span>
            <input name="title" value="{{ old('title', $post->title) }}" required class="mt-1 w-full border rounded-lg px-3 py-2">
        </label>
        <label class="block">
            <span class="text-sm font-medium">Slug (URL)</span>
            <input name="slug" value="{{ old('slug', $post->slug) }}" required pattern="[a-z0-9\-]+" class="mt-1 w-full border rounded-lg px-3 py-2 font-mono text-sm">
            <span class="text-xs text-neutral-500">/notas-ecologicas/{{ old('slug', $post->slug) }}</span>
        </label>
        <label class="block">
            <span class="text-sm font-medium">Intro</span>
            <input type="hidden" name="intro" id="intro" value="{{ old('intro', $post->intro) }}">
            <trix-editor input="intro" class="mt-1 border rounded-lg min-h-[160px] product-html"></trix-editor>
        </label>
        <label class="block">
            <span class="text-sm font-medium">Contenido</span>
            <input type="hidden" name="body" id="body" value="{{ old('body', $post->body) }}">
            <trix-editor input="body" class="mt-1 border rounded-lg min-h-[360px] product-html"></trix-editor>
        </label>
        <label class="block">
            <span class="text-sm font-medium">Orden</span>
            <input type="number" name="sort_order" value="{{ old('sort_order', $post->sort_order) }}" min="0" class="mt-1 w-32 border rounded-lg px-3 py-2">
        </label>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="published" value="1" @checked(old('published', $post->published))>
            <span class="text-sm">Publicada</span>
        </label>
        <button type="submit" class="bg-brand-500 text-white px-6 py-2 rounded-full font-semibold">Guardar</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/trix@2.1.13/dist/trix.js"></script>
</body>
</html>