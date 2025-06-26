<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Galería')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 p-4 font-sans">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">@yield('heading', 'Explorador de Galería')</h1>
            <a href="{{ route('gallery.logout') }}" class="text-sm bg-gray-300 px-3 py-1 rounded">Cerrar sesión</a>
        </div>

        @yield('content')
    </div>
</body>
</html>
