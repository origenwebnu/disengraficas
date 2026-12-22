<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar: {{ $page->title }}</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.13/dist/trix.css">
</head>
<body class="font-sans bg-neutral-50 min-h-screen p-6">
<div class="max-w-4xl mx-auto">
    <p class="mb-4"><a href="{{ route('admin.pages') }}" class="text-brand-600">← Páginas</a></p>
    @if(session('success'))
        <p class="mb-4 text-brand-700 font-medium">{{ session('success') }}</p>
    @endif
    <form method="post" action="{{ route('admin.pages.update', $page) }}" class="bg-white rounded-xl border p-6 space-y-4">
        @csrf
        @method('PATCH')
        <h1 class="text-xl font-bold">Editar página</h1>
        <p class="text-sm text-neutral-500">URL: <a class="text-brand-600 underline" href="/{{ $page->slug }}" target="_blank" rel="noopener">/{{ $page->slug }}</a> (el slug no se cambia aquí; pide soporte si necesitas otro enlace)</p>
        <label class="block">
            <span class="text-sm font-medium">Título</span>
            <input name="title" value="{{ old('title', $page->title) }}" required class="mt-1 w-full border rounded-lg px-3 py-2">
        </label>
        <label class="block">
            <span class="text-sm font-medium">Contenido</span>
            <input type="hidden" name="body" id="body" value="{{ old('body', $page->body) }}">
            <trix-editor input="body" class="mt-1 border rounded-lg min-h-[360px] product-html"></trix-editor>
        </label>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="published" value="1" @checked(old('published', $page->published))>
            <span class="text-sm">Publicada</span>
        </label>
        <button type="submit" class="bg-brand-500 text-white px-6 py-2 rounded-full font-semibold">Guardar</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/trix@2.1.13/dist/trix.js"></script>
</body>
</html>