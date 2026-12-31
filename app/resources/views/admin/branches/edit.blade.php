@extends('layouts.admin')

@section('title', 'Edit Profil Cabang')
@section('page_title', 'Edit Profil Cabang')
@section('page_description', 'Perbarui profil kampus cabang')

@section('content')
    <div class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.branches.index') }}" class="inline-flex w-fit items-center gap-1 font-label text-label-md text-light-primary hover:underline">
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_back</span>
            <span>Kembali ke daftar cabang</span>
        </a>
        <h2 class="font-headline text-headline-lg-mobile text-light-on-surface sm:text-headline-lg">Edit Profil Cabang</h2>
        <p class="max-w-2xl font-body text-body-md text-light-on-surface-variant">{{ $branch->name }}</p>
    </div>

    @if ($branch->isMain())
        <div class="flex flex-wrap items-center gap-2 rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-surface-variant">
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">star</span>
            <span>Cabang ini adalah <span class="font-label text-label-md text-light-on-surface">Cabang Utama</span> portal. Perubahan profil di sini langsung memengaruhi halaman publik.</span>
        </div>
    @endif

    @include('admin.branches._form', ['branch' => $branch])
@endsection
