@extends('layouts.admin')

@section('title', 'Tambah Profil Cabang')
@section('page_title', 'Tambah Profil Cabang')
@section('page_description', 'Tambahkan profil kampus cabang baru')

@section('content')
    <div class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.branches.index') }}" class="inline-flex w-fit items-center gap-1 font-label text-label-md text-light-primary hover:underline">
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_back</span>
            <span>Kembali ke daftar cabang</span>
        </a>
        <h2 class="font-headline text-headline-lg-mobile text-light-on-surface sm:text-headline-lg">Profil Cabang Baru</h2>
        <p class="max-w-2xl font-body text-body-md text-light-on-surface-variant">
            @if (\App\Models\Branch::query()->exists())
                Cabang baru akan ditambahkan sebagai cabang pendukung. Gunakan aksi Jadikan Utama setelah profil tersimpan untuk menjadikannya cabang utama portal.
            @else
                Karena belum ada cabang lain, cabang ini akan otomatis menjadi cabang utama portal.
            @endif
        </p>
    </div>

    @include('admin.branches._form', ['branch' => null])
@endsection
