<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\GalleryItemController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

// Autentikasi panel admin
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Area admin: seluruh route wajib melewati autentikasi.
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');

    // Manajemen pengguna hanya untuk admin; editor menerima HTTP 403.
    Route::prefix('pengguna')
        ->name('users.')
        ->middleware('admin')
        ->group(function (): void {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/baru', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        });

    // Profil kampus cabang (branches)
    Route::prefix('profil-kampus')->name('branches.')->group(function (): void {
        Route::get('/', [BranchController::class, 'index'])->name('index');
        Route::get('/baru', [BranchController::class, 'create'])->name('create');
        Route::post('/', [BranchController::class, 'store'])->name('store');
        Route::get('/{branch}/edit', [BranchController::class, 'edit'])->name('edit');
        Route::put('/{branch}', [BranchController::class, 'update'])->name('update');
        Route::delete('/{branch}', [BranchController::class, 'destroy'])->name('destroy');
        Route::post('/{branch}/jadikan-utama', [BranchController::class, 'promote'])->name('promote');
    });

    // Berita
    Route::prefix('berita')->name('news.')->group(function (): void {
        Route::get('/', [NewsController::class, 'index'])->name('index');
        Route::get('/baru', [NewsController::class, 'create'])->name('create');
        Route::post('/', [NewsController::class, 'store'])->name('store');
        Route::get('/{news}/edit', [NewsController::class, 'edit'])->name('edit');
        Route::put('/{news}', [NewsController::class, 'update'])->name('update');
        Route::delete('/{news}', [NewsController::class, 'destroy'])->name('destroy');
    });

    // Pengumuman
    Route::prefix('pengumuman')->name('announcements.')->group(function (): void {
        Route::get('/', [AnnouncementController::class, 'index'])->name('index');
        Route::get('/baru', [AnnouncementController::class, 'create'])->name('create');
        Route::post('/', [AnnouncementController::class, 'store'])->name('store');
        Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('edit');
        Route::put('/{announcement}', [AnnouncementController::class, 'update'])->name('update');
        Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->name('destroy');
    });

    // Galeri kegiatan
    Route::prefix('galeri')->name('gallery.')->group(function (): void {
        Route::get('/', [GalleryItemController::class, 'index'])->name('index');
        Route::get('/baru', [GalleryItemController::class, 'create'])->name('create');
        Route::post('/', [GalleryItemController::class, 'store'])->name('store');
        Route::get('/{galleryItem}/edit', [GalleryItemController::class, 'edit'])->name('edit');
        Route::put('/{galleryItem}', [GalleryItemController::class, 'update'])->name('update');
        Route::delete('/{galleryItem}', [GalleryItemController::class, 'destroy'])->name('destroy');
    });

    // Program studi
    Route::prefix('program-studi')->name('programs.')->group(function (): void {
        Route::get('/', [StudyProgramController::class, 'index'])->name('index');
        Route::get('/baru', [StudyProgramController::class, 'create'])->name('create');
        Route::post('/', [StudyProgramController::class, 'store'])->name('store');
        Route::get('/{program}/edit', [StudyProgramController::class, 'edit'])->name('edit');
        Route::put('/{program}', [StudyProgramController::class, 'update'])->name('update');
        Route::delete('/{program}', [StudyProgramController::class, 'destroy'])->name('destroy');
    });

    // Fasilitas
    Route::prefix('fasilitas')->name('facilities.')->group(function (): void {
        Route::get('/', [FacilityController::class, 'index'])->name('index');
        Route::get('/baru', [FacilityController::class, 'create'])->name('create');
        Route::post('/', [FacilityController::class, 'store'])->name('store');
        Route::get('/{facility}/edit', [FacilityController::class, 'edit'])->name('edit');
        Route::put('/{facility}', [FacilityController::class, 'update'])->name('update');
        Route::delete('/{facility}', [FacilityController::class, 'destroy'])->name('destroy');
    });
});

// Halaman publik Tugas 8
Route::get('/', [PublicPageController::class, 'home'])->name('beranda');
Route::get('/profil', [PublicPageController::class, 'profile'])->name('profil');
Route::get('/program-studi', [PublicPageController::class, 'programs'])->name('program-studi');
Route::get('/fasilitas', [PublicPageController::class, 'facilities'])->name('fasilitas');
Route::get('/galeri', [PublicPageController::class, 'gallery'])->name('galeri');
Route::get('/berita', [PublicPageController::class, 'news'])->name('berita.index');
Route::get('/berita/{slug}', [PublicPageController::class, 'newsShow'])->name('berita.show');
