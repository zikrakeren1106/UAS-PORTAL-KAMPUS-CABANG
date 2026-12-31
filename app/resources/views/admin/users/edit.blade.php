@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Pengguna')
@section('page_description', 'Perbarui data dan peran akun pengelola')

@section('content')
    <div class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.users.index') }}" class="inline-flex w-fit items-center gap-1 font-label text-label-md text-light-primary hover:underline">
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_back</span>
            <span>Kembali ke daftar pengguna</span>
        </a>
        <h2 class="font-headline text-headline-lg-mobile text-light-on-surface sm:text-headline-lg">Edit Pengguna</h2>
        <p class="max-w-2xl font-body text-body-md text-light-on-surface-variant">{{ $user->name }} &middot; {{ $user->email }}</p>
    </div>

    @include('admin.users._form', ['user' => $user, 'roleOptions' => $roleOptions])
@endsection
