@extends('layouts.app')

@section('title', 'Explorador de Galería')
@section('heading', 'Explorador de Galería')



@section('content')
    <x-actions :folder="$folder" />

    <div class="flex flex-col min-h-[600px]">
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6 flex-grow">
            @foreach ($folders as $dir)
                <x-folder-card :dir="$dir" :folder="$folder" />
            @endforeach

            @foreach ($images as $image)
                <x-image-card :image="$image" :folder="$folder" :base="$base" :all-folders="$allFolders" />
            @endforeach
        </div>

        <x-pagination :paginator="$images" />
    </div>
    @include('components.modal')

@endsection
