@extends('layouts.admin')

@section('title', 'Tambah Fasilitas')
@section('page_title', 'Tambah Fasilitas')
@section('page_description', 'Tambahkan fasilitas baru untuk cabang utama')

@section('content')
    <div class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.facilities.index') }}" class="inline-flex w-fit items-center gap-1 font-label text-label-md text-light-primary hover:underline">
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_back</span>
            <span>Kembali ke daftar fasilitas</span>
        </a>
        <h2 class="font-headline text-headline-lg-mobile text-light-on-surface sm:text-headline-lg">Fasilitas Baru</h2>
        <p class="max-w-2xl font-body text-body-md text-light-on-surface-variant">Isi data fasilitas untuk cabang utama {{ $mainBranch->name }}.</p>
    </div>

    @include('admin.facilities._form', ['facility' => null])
@endsection
