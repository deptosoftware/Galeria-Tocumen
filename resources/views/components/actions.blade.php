@props(['folder'])

<!-- Barra de búsqueda con búsqueda en tiempo real y botón para limpiar -->
<div class="mb-6 p-4 bg-white shadow rounded flex justify-center">
    <div class="w-full max-w-md flex gap-2">
        <input type="text" id="searchInput" name="search" placeholder="Buscar archivos por nombre..."
               value="{{ request('search') }}"
               class="w-full border px-3 py-2 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

        <button type="button"
                onclick="document.getElementById('searchInput').value=''; window.location.href='{{ route('gallery.folder', $folder ?? '') }}';"
                class="bg-gray-300 text-black px-4 py-2 rounded hover:bg-gray-400 text-sm">
            Limpiar
        </button>
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    let timer = null;

    searchInput.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(() => {
            const query = encodeURIComponent(this.value);
            const base = "{{ route('gallery.folder', $folder ?? '') }}";
            window.location.href = query ? `${base}?search=${query}` : base;
        }, 400); // Espera 400ms tras escribir
    });
</script>
