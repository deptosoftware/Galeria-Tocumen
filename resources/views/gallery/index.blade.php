@extends('layouts.app')


@section('title', 'Explorador de Galería')
@section('heading', 'Explorador de Galería')

@section('content')
    <x-actions :folder="$folder" />

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
        @foreach ($folders as $dir)
            <x-folder-card :dir="$dir" :folder="$folder" />
        @endforeach

        @foreach ($images as $image)
            <x-image-card :image="$image" :folder="$folder" :base="$base" :all-folders="$allFolders" />
        @endforeach
    </div>

    <x-modal />
@endsection
