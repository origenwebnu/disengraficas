<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Disengraficas')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Rubik', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: {
                            50:'#f4fbea',100:'#e4f6d0',200:'#c9eda5',300:'#a8e075',400:'#89d04a',
                            500:'#79b835',600:'#5c9424',700:'#48711f',800:'#3b5a1e',900:'#334d1d',950:'#192a0b',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen flex flex-col bg-[#fafdf7] text-neutral-900 font-sans">
<header class="border-b border-brand-100 bg-white shadow-sm">
    <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('home') }}"><img src="/brand/logo.png" alt="Disengraficas" class="h-11 w-auto"></a>
        <nav class="flex gap-6 text-sm font-medium text-neutral-700">
            <a href="{{ route('home') }}" class="hover:text-brand-600">Inicio</a>
            <a href="{{ route('catalog.index') }}" class="hover:text-brand-600">Catálogo</a>
            <a href="{{ route('contact') }}" class="hover:text-brand-600">Contacto</a>
            <a href="{{ route('admin.login') }}" class="bg-brand-500 text-white px-4 py-2 rounded-full hover:bg-brand-600">Admin</a>
        </nav>
    </div>
</header>
<main class="flex-1">@yield('content')</main>
<footer class="mt-auto border-t border-brand-100 bg-brand-950 text-brand-50 text-sm">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <p class="font-medium">Disengraficas — empaques ecológicos</p>
        <p class="text-brand-200">Teléfono: (57 1) 4761288</p>
    </div>
</footer>
</body>
</html>