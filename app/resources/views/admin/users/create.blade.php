@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page_title', 'Tambah Pengguna')
@section('page_description', 'Tambahkan akun admin atau editor baru')

@section('content')
    <div class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.users.index') }}" class="inline-flex w-fit items-center gap-1 font-label text-label-md text-light-primary hover:underline">
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_back</span>
            <span>Kembali ke daftar pengguna</span>
        </a>
        <h2 class="font-headline text-headline-lg-mobile text-light-on-surface sm:text-headline-lg">Pengguna Baru</h2>
        <p class="max-w-2xl font-body text-body-md text-light-on-surface-variant">Lengkapi identitas, peran, dan password awal untuk akun pengelola baru.</p>
    </div>

    @include('admin.users._form', ['user' => null, 'roleOptions' => $roleOptions])
@endsection
