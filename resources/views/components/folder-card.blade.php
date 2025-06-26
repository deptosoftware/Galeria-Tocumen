@props(['dir', 'folder'])

@php
    $name = basename($dir);
    $path = trim(($folder ? $folder . '/' : '') . $name, '/');
@endphp

<a href="{{ route('gallery.folder', $path) }}"
   class="bg-white rounded shadow p-4 text-center hover:bg-gray-100">
    <div class="text-4xl">📁</div>
    <div class="text-sm mt-2 break-words">{{ $name }}</div>
</a>
