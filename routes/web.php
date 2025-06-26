<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;

Route::get('/', [GalleryController::class, 'index'])->name('gallery');
Route::post('/login', [GalleryController::class, 'login'])->name('gallery.login');
Route::get('/logout', [GalleryController::class, 'logout'])->name('gallery.logout');
Route::get('/folder/{folder?}', [GalleryController::class, 'browse'])->where('folder', '.*')->name('gallery.folder');
Route::get('/folder/{folder?}/zip', [GalleryController::class, 'downloadZip'])->name('gallery.zip');


Route::post('/folder/{folder?}/upload', [GalleryController::class, 'upload'])->name('gallery.upload');
Route::post('/folder/{folder?}/rename', [GalleryController::class, 'rename'])->name('gallery.rename');
Route::post('/folder/{folder?}/delete', [GalleryController::class, 'delete'])->name('gallery.delete');
Route::post('/folder/{folder?}/mkdir', [GalleryController::class, 'makeDirectory'])->name('gallery.mkdir');
Route::post('/folder/{folder?}/move', [GalleryController::class, 'move'])->name('gallery.move');
