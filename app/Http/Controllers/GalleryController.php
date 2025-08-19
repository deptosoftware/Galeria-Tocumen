<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;


class GalleryController extends Controller
{
    protected $basePath = 'gallery';

    public function index()
    {
        if (!session('access_granted')) {
            return view('gallery.login');
        }
        return redirect()->route('gallery.folder', '');
    }

    public function login(Request $request)
    {
        $accessCode = env('GALLERY_ACCESS_CODE');
        if ($request->input('code') === $accessCode) {
            session(['access_granted' => true]);
            return redirect()->route('gallery.folder', '');
        }
        return back()->withErrors(['code' => 'Código incorrecto']);
    }

    public function logout()
    {
        session()->forget('access_granted');
        return redirect()->route('gallery');
    }

    public function browse(Request $request, $folder = '')
{
    if (!session('access_granted')) {
        return redirect()->route('gallery');
    }

    $path = public_path($this->basePath . '/' . $folder);
    if (!File::exists($path)) {
        abort(404);
    }

    $search = $request->input('search');

    $items = File::files($path);
    $dirs = File::directories($path);

    $images = collect($items)->filter(function ($file) {
        return in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp', 'pdf']);
    });

    if ($search) {
        $images = $images->filter(function ($file) use ($search) {
            return Str::contains(strtolower($file->getFilename()), strtolower($search));
        });
    }

    // PAGINACIÓN DE IMÁGENES
    $perPage = 12;
    $page = LengthAwarePaginator::resolveCurrentPage();
    $sliced = $images->slice(($page - 1) * $perPage, $perPage)->values();
    $paginatedImages = new LengthAwarePaginator(
        $sliced,
        $images->count(),
        $perPage,
        $page,
        ['path' => $request->url(), 'query' => $request->query()]
    );

    $allFolders = File::directories(public_path($this->basePath));

    return view('gallery.index', [
        'folder' => $folder,
        'images' => $paginatedImages,
        'folders' => $dirs,
        'base' => $this->basePath,
        'allFolders' => $allFolders
    ]);
}
}
