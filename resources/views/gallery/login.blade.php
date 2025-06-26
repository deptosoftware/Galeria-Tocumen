@extends('layouts.app')

@section('title', 'Acceso Restringido')
@section('heading', 'Acceso Restringido')

@section('content')
    <div class="bg-white shadow p-6 rounded w-full max-w-sm mx-auto">
        <form method="POST" action="{{ route('gallery.login') }}" class="space-y-4">
            @csrf
            <input type="text" name="code" placeholder="Código de acceso"
                class="w-full border border-gray-300 rounded px-3 py-2" required>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                Ingresar
            </button>
        </form>

        @if (!empty($error))
            <div class="text-red-600 text-sm mt-4">{{ $error }}</div>
        @endif
    </div>
@endsection
