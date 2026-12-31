@extends('layouts.admin')

@section('title', 'Tambah Dokumentasi Galeri')
@section('page_title', 'Tambah Dokumentasi')
@section('page_description', 'Tambahkan dokumentasi kegiatan untuk cabang utama')

@section('content')
    <div class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.gallery.index') }}" class="inline-flex w-fit items-center gap-1 font-label text-label-md text-light-primary hover:underline">
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_back</span>
            <span>Kembali ke daftar galeri</span>
        </a>
        <h2 class="font-headline text-headline-lg-mobile text-light-on-surface sm:text-headline-lg">Dokumentasi Baru</h2>
        <p class="max-w-2xl font-body text-body-md text-light-on-surface-variant">Tambahkan foto dan informasi kegiatan untuk cabang utama {{ $mainBranch->name }}.</p>
    </div>

    @include('admin.gallery._form', ['galleryItem' => null])
@endsection
