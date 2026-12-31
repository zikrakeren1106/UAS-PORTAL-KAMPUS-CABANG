@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_description', 'Kelola akun pengelola Portal Kampus Cabang')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="font-label text-label-sm uppercase tracking-wider text-light-primary/75">Khusus Admin</p>
            <h2 class="mt-1 font-headline text-headline-lg-mobile text-light-on-surface sm:text-headline-lg">Manajemen Pengguna</h2>
            <p class="mt-2 max-w-2xl font-body text-body-md text-light-on-surface-variant">
                Kelola akun admin dan editor Portal Kampus Cabang beserta peran dan hak aksesnya.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm">
            <span class="inline-flex items-center gap-2 self-start rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-xs font-label text-label-md text-light-on-surface-variant sm:self-auto">
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">group</span>
                <span>Total</span>
                <span class="font-mono text-mono-sm text-light-primary tabular-nums">{{ $users->total() }}</span>
                <span>pengguna</span>
            </span>
            <a
                href="{{ route('admin.users.create') }}"
                class="inline-flex min-h-10 items-center justify-center gap-gutter-xs rounded bg-light-primary px-gutter-md py-gutter-sm font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
            >
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">person_add</span>
                <span>Tambah Pengguna</span>
            </a>
        </div>
    </div>

    <section class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
        <div class="border-b border-light-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Daftar Akun</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">
                Hak akses setiap akun mengikuti peran yang tertera. Pengelolaan akun hanya dapat dilakukan oleh Admin.
            </p>
        </div>

        @if ($users->isEmpty())
            <div class="flex flex-col items-center gap-gutter-sm px-gutter-lg py-section-sm text-center">
                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-light-surface-container-low text-light-on-surface-variant" aria-hidden="true">
                    <span class="material-symbols-outlined" style="font-size: 24px;">group</span>
                </span>
                <p class="font-title text-title-md text-light-on-surface">Belum ada pengguna</p>
                <p class="max-w-sm font-body text-body-sm text-light-on-surface-variant">Akun pengguna yang terdaftar akan tampil pada daftar ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] border-collapse text-left">
                    <thead class="border-b border-light-outline-variant bg-light-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Nama Pengguna</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Email</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Peran</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Terdaftar</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm text-right font-label text-label-md text-light-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($users as $akun)
                            @php
                                $inisialAkun = \Illuminate\Support\Str::of($akun->name)
                                    ->explode(' ')
                                    ->filter()
                                    ->take(2)
                                    ->map(fn (string $bagian): string => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($bagian, 0, 1)))
                                    ->implode('');
                                $akunSendiri = (int) $akun->id === (int) auth()->id();
                            @endphp
                            <tr class="align-top transition-colors duration-state-change hover:bg-light-surface-container-low">
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex items-center gap-gutter-sm">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-light-outline-variant bg-light-secondary-container font-label text-label-md text-light-on-secondary-container" aria-hidden="true">
                                            {{ $inisialAkun !== '' ? $inisialAkun : 'AD' }}
                                        </span>
                                        <div class="flex min-w-0 flex-wrap items-center gap-2">
                                            <span class="font-title text-title-sm text-light-on-surface">{{ $akun->name }}</span>
                                            @if ($akunSendiri)
                                                <span class="inline-flex items-center rounded-full bg-light-surface-container-high px-gutter-sm py-0.5 font-label text-label-sm text-light-on-surface-variant">Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ $akun->email }}</td>
                                <td class="px-gutter-md py-gutter-md">
                                    @if ($akun->isAdmin())
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-light-primary px-gutter-sm py-gutter-xs font-label text-label-sm text-light-on-primary">
                                            <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">admin_panel_settings</span>
                                            <span>{{ $akun->role->label() }}</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-light-secondary-container px-gutter-sm py-gutter-xs font-label text-label-sm text-light-on-secondary-container">
                                            <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">edit_note</span>
                                            <span>{{ $akun->role?->label() ?? 'Editor' }}</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums">
                                    @if ($akun->created_at)
                                        <time datetime="{{ $akun->created_at->toDateString() }}">{{ $akun->created_at->locale('id')->translatedFormat('j F Y') }}</time>
                                    @else
                                        <span>&mdash;</span>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap justify-end gap-gutter-xs">
                                        <a
                                            href="{{ route('admin.users.edit', $akun) }}"
                                            class="inline-flex min-h-9 items-center justify-center gap-1 rounded border border-light-outline-variant px-gutter-sm py-1.5 font-label text-label-md text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
                                        >
                                            <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>
                                        @unless ($akunSendiri)
                                            <form method="POST" action="{{ route('admin.users.destroy', $akun) }}" onsubmit="return confirm('Hapus akun ini? Tindakan tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex min-h-9 items-center justify-center gap-1 rounded border border-red-200 px-gutter-sm py-1.5 font-label text-label-md text-red-700 transition-colors hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-300"
                                                >
                                                    <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">delete</span>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        @else
                                            <span class="inline-flex min-h-9 items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-sm py-1.5 font-label text-label-sm text-light-on-surface-variant">
                                                Akun aktif
                                            </span>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{ $users->links('admin.partials.pagination', ['label' => 'pengguna']) }}
    </section>
@endsection
