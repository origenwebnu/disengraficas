<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Rubik&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans bg-brand-50 min-h-screen flex items-center justify-center p-4" style="font-family: Rubik, sans-serif">
<form method="post" action="{{ route('admin.login.post') }}" class="bg-white p-8 rounded-2xl shadow w-full max-w-md space-y-4">
    @csrf
    <h1 class="text-xl font-bold">Administración</h1>
    <input name="email" type="email" required class="w-full border rounded-lg px-3 py-2" placeholder="Correo">
    <input name="password" type="password" required class="w-full border rounded-lg px-3 py-2" placeholder="Contraseña">
  @if($errors->any())<p class="text-red-600 text-sm">{{ $errors->first() }}</p>@endif
    <button class="w-full bg-[#79b835] text-white py-2 rounded-lg font-semibold">Entrar</button>
</form>
</body>
</html>