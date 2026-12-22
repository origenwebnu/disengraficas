<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Páginas del sitio</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body class="font-sans bg-neutral-50 min-h-screen p-6">
<div class="max-w-3xl mx-auto">
    <p class="mb-4 flex gap-4 flex-wrap">
        <a href="{{ route('admin.orders') }}" class="text-brand-600">Pedidos</a>
        <a href="{{ route('admin.products') }}" class="text-brand-600">Productos</a>
        <a href="{{ route('admin.news') }}" class="text-brand-600">Notas</a>
        <a href="{{ route('admin.settings') }}" class="text-brand-600">Configuración</a>
    </p>
    <h1 class="text-2xl font-bold mb-6">Páginas del sitio</h1>
    <ul class="space-y-2">
        @forelse($pages as $p)
            <li class="border bg-white p-3 rounded flex justify-between gap-3 items-center">
                <div>
                    <span class="font-medium">{{ $p->title }}</span>
                    <span class="text-sm text-neutral-500 block">/{{ $p->slug }}</span>
                </div>
                <div class="flex gap-2">
                    <a href="/{{ $p->slug }}" target="_blank" rel="noopener" class="text-sm text-brand-600">Ver</a>
                    <a href="{{ route('admin.pages.edit', $p) }}" class="text-sm underline">Editar</a>
                </div>
            </li>
        @empty
            <li class="text-neutral-600">No hay páginas. Ejecuta <code class="bg-neutral-200 px-1 rounded">php artisan disen:import-pages</code></li>
        @endforelse
    </ul>
</div>
</body>
</html>