<?php

use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('beranda');
Route::get('/profil', [PublicPageController::class, 'profile'])->name('profil');
Route::get('/program-studi', [PublicPageController::class, 'programs'])->name('program-studi');
Route::get('/fasilitas', [PublicPageController::class, 'facilities'])->name('fasilitas');
Route::get('/galeri', [PublicPageController::class, 'gallery'])->name('galeri');
Route::get('/berita', [PublicPageController::class, 'news'])->name('berita.index');
Route::get('/berita/{slug}', [PublicPageController::class, 'newsShow'])->name('berita.show');
