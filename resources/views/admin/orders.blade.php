<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Pedidos</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body class="p-6 font-sans">
<div class="max-w-6xl mx-auto">
    <div class="flex gap-4 mb-6">
        <h1 class="text-2xl font-bold flex-1">Pedidos</h1>
        <a href="{{ route('admin.products') }}" class="text-green-700">Productos</a>
        <a href="{{ route('admin.pages') }}" class="text-green-700">Páginas</a>
        <a href="{{ route('admin.news') }}" class="text-green-700">Notas</a>
        <a href="{{ route('admin.settings') }}" class="text-green-700">Configuración</a>
        <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="text-gray-600">Salir</button></form>
    </div>
    <table class="w-full text-sm border bg-white">
        <thead class="bg-green-50"><tr><th class="p-2">Pedido</th><th>Cliente</th><th>Total</th><th>Estado</th></tr></thead>
        <tbody>
        @forelse($orders as $o)
            <tr class="border-t">
                <td class="p-2">{{ $o->order_number }}</td>
                <td>{{ $o->customer_name }}<br><span class="text-gray-500">{{ $o->customer_email }}</span></td>
                <td>${{ number_format($o->total, 0, ',', '.') }}</td>
                <td>
                    <form method="post" action="{{ route('admin.orders.status', $o) }}">@csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="border rounded px-2 py-1">
                            @foreach(['pending','confirmed','in_production','shipped','cancelled'] as $s)
                                <option value="{{ $s }}" @selected($o->status===$s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-8 text-gray-500">Sin pedidos aún.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>