<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Configuración del sitio</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body class="font-sans bg-neutral-50 min-h-screen p-6">
<div class="max-w-xl mx-auto">
    <p class="mb-4 flex gap-4 flex-wrap text-sm">
        <a href="{{ route('admin.orders') }}" class="text-brand-600">Pedidos</a>
        <a href="{{ route('admin.products') }}" class="text-brand-600">Productos</a>
        <a href="{{ route('admin.pages') }}" class="text-brand-600">Páginas</a>
        <a href="{{ route('admin.news') }}" class="text-brand-600">Notas</a>
    </p>
    @if(session('success'))
        <p class="mb-4 text-brand-700 font-medium">{{ session('success') }}</p>
    @endif
    <h1 class="text-2xl font-bold mb-6">Contacto y WhatsApp</h1>
    <form method="post" action="{{ route('admin.settings.update') }}" class="bg-white rounded-xl border p-6 space-y-4">
        @csrf
        @method('PATCH')
        <label class="block">
            <span class="text-sm font-medium">URL de WhatsApp (flotante)</span>
            <input name="whatsapp_url" type="url" required value="{{ old('whatsapp_url', $settings['whatsapp_url']) }}" class="mt-1 w-full border rounded-lg px-3 py-2 font-mono text-sm">
        </label>
        <label class="block">
            <span class="text-sm font-medium">Teléfono (texto footer)</span>
            <input name="phone_display" required value="{{ old('phone_display', $settings['phone_display']) }}" class="mt-1 w-full border rounded-lg px-3 py-2">
        </label>
        <label class="block">
            <span class="text-sm font-medium">Teléfono (enlace tel:)</span>
            <input name="phone_tel" value="{{ old('phone_tel', $settings['phone_tel']) }}" class="mt-1 w-full border rounded-lg px-3 py-2" placeholder="+5714761288">
        </label>
        <label class="block">
            <span class="text-sm font-medium">Facebook (opcional)</span>
            <input name="facebook_url" type="url" value="{{ old('facebook_url', $settings['facebook_url']) }}" class="mt-1 w-full border rounded-lg px-3 py-2">
        </label>
        <label class="block">
            <span class="text-sm font-medium">Instagram (opcional)</span>
            <input name="instagram_url" type="url" value="{{ old('instagram_url', $settings['instagram_url']) }}" class="mt-1 w-full border rounded-lg px-3 py-2">
        </label>
        <label class="block">
            <span class="text-sm font-medium">YouTube (opcional)</span>
            <input name="youtube_url" type="url" value="{{ old('youtube_url', $settings['youtube_url']) }}" class="mt-1 w-full border rounded-lg px-3 py-2">
        </label>
        <button type="submit" class="bg-brand-500 text-white px-6 py-2 rounded-full font-semibold">Guardar</button>
    </form>
</div>
</body>
</html>