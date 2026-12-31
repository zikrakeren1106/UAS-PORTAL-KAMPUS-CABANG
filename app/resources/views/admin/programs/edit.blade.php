@extends('layouts.admin')

@section('title', 'Edit Program Studi')
@section('page_title', 'Edit Program Studi')
@section('page_description', 'Perbarui data program studi cabang utama')

@section('content')
    <div class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.programs.index') }}" class="inline-flex w-fit items-center gap-1 font-label text-label-md text-light-primary hover:underline">
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_back</span>
            <span>Kembali ke daftar program studi</span>
        </a>
        <h2 class="font-headline text-headline-lg-mobile text-light-on-surface sm:text-headline-lg">Edit Program Studi</h2>
        <p class="max-w-2xl font-body text-body-md text-light-on-surface-variant">{{ $program->name }}</p>
    </div>

    @include('admin.programs._form', ['program' => $program])
@endsection
