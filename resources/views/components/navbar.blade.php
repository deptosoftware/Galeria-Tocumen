<nav class="bg-white shadow mb-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center gap-4">
                <a href="{{ route('gallery.folder', '') }}" class="text-xl font-bold text-blue-600 hover:text-blue-800">
                    Galería Tocumen
                </a>
            </div>

            <div class="flex space-x-4">
                <a href="{{ route('gallery.folder', '') }}" class="text-gray-700 hover:text-blue-600">Inicio</a>
                <a href="{{ route('gallery.logout') }}" class="text-gray-700 hover:text-red-600">Salir</a>
            </div>
        </div>
    </div>
</nav>
