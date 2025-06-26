@props(['image', 'folder', 'base', 'allFolders'])

@php
    $filename = $image->getFilename();
    $url = asset($base . '/' . ($folder ? $folder . '/' : '') . $filename);
@endphp

<div class="image-card" data-name="{{ $filename }}">
    <div class="bg-white rounded shadow p-3 text-center relative group">
        <img src="{{ $url }}" alt="{{ $filename }}" class="mx-auto max-h-24 object-contain cursor-pointer"
            loading="lazy" onclick="openModal('{{ $url }}')">

        <p class="text-xs mt-2 break-words">{{ $filename }}</p>

        <div class="flex justify-center gap-2 mt-2 text-xs">
            <a href="{{ $url }}" download class="bg-blue-500 text-white px-2 py-1 rounded">Descargar</a>
            <button onclick="copyToClipboard('{{ $url }}')"
                class="bg-gray-500 text-white px-2 py-1 rounded">Copiar URL</button>
        </div>
    </div>
</div>
