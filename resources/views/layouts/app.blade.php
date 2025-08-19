<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Galería')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 p-4 font-sans">
    <div class="max-w-6xl mx-auto">

        {{-- Aquí va el componente de barra superior --}}
        <x-navbar :heading="View::yieldContent('heading', 'Explorador de Galería')" />

        @yield('content')
    </div>
</body>
</html>
