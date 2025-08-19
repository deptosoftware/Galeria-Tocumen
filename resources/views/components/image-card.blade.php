@props(['image', 'folder', 'base'])

@php
    use Illuminate\Support\Facades\File;

    $filename = $image->getFilename();
    $fileBasename = pathinfo($filename, PATHINFO_FILENAME);
    $relativePath = $folder ? $folder . '/' : '';
    $originalUrl = asset("{$base}/{$relativePath}{$filename}");

    // NUEVO NOMBRE DE CARPETA: sin punto
    $thumbRelative = "{$base}/{$folder}/thumbnails/{$fileBasename}.webp";
    $thumbPath = public_path($thumbRelative);

    $thumbUrl = File::exists($thumbPath) ? asset($thumbRelative) : $originalUrl;
@endphp

<div class="image-card" data-name="{{ $filename }}">
    <div class="bg-white rounded shadow p-3 text-center relative group">

        {{-- Contenedor con tamaño fijo y loader --}}
        <div class="relative w-full h-32 flex items-center justify-center bg-gray-100 overflow-hidden rounded">
            <div class="absolute inset-0 flex items-center justify-center loader" style="z-index: 1;">
                <div class="w-6 h-6 border-4 border-blue-400 border-t-transparent rounded-full animate-spin"></div>
            </div>

            <img src="{{ $thumbUrl }}" alt="{{ $filename }}"
                class="mx-auto max-h-32 object-contain cursor-pointer transition-opacity duration-300 opacity-0"
                loading="lazy" onload="this.style.opacity='1'; this.previousElementSibling.style.display='none';"
                onclick="openModal('{{ $originalUrl }}')">
        </div>

        <p class="text-xs mt-2 break-words">{{ $filename }}</p>
        <div class="flex justify-center gap-2 mt-2 text-xs">
            <a href="{{ $originalUrl }}" download class="bg-blue-500 text-white px-2 py-1 rounded">Descargar</a>
            <button onclick="copyToClipboard('{{ $originalUrl }}')" class="bg-gray-500 text-white px-2 py-1 rounded">
                Copiar URL
            </button>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text)
            .then(() => alert('URL copiada al portapapeles'))
            .catch(err => alert('Error al copiar: ' + err));
    }

    function openModal(imageUrl) {
        const modal = document.getElementById('image-modal');
        const modalImg = document.getElementById('modal-image');

        if (modal && modalImg) {
            modalImg.src = imageUrl;
            modal.classList.remove('hidden');
        }
    }

    function closeModal() {
        const modal = document.getElementById('image-modal');
        if (modal) modal.classList.add('hidden');
    }
    </script>
