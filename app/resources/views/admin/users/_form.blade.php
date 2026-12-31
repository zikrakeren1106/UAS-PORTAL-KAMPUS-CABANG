@php
    $editing = isset($user) && $user !== null;
    $selectedRole = old('role', $user?->role?->value ?? \App\Enums\UserRole::Editor->value);
@endphp

<form
    method="POST"
    action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}"
    class="flex flex-col gap-gutter-lg"
>
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <x-admin.form-errors />

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Informasi Akun</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Identitas pengguna dan peran aksesnya di panel admin Portal Kampus Cabang.</p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
            <x-admin.form.input
                name="name"
                label="Nama Lengkap"
                :value="$user?->name"
                :required="true"
                maxlength="150"
                autocomplete="name"
                placeholder="Nama lengkap pengguna"
            />

            <x-admin.form.input
                type="email"
                name="email"
                label="Email"
                :value="$user?->email"
                :required="true"
                maxlength="150"
                autocomplete="email"
                placeholder="nama@kampuscabang.ac.id"
                help="Email dipakai untuk login dan harus unik."
            />

            <div class="lg:col-span-2">
                <x-admin.form.select
                    name="role"
                    label="Peran"
                    :options="$roleOptions"
                    :value="$selectedRole"
                    :required="true"
                    help="Admin dapat mengelola seluruh modul termasuk manajemen pengguna. Editor hanya dapat mengelola konten portal."
                />
            </div>
        </div>
    </section>

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Password</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">
                @if ($editing)
                    Kosongkan kedua kolom password jika tidak ingin mengubah password saat ini. Jika diisi, minimal 8 karakter.
                @else
                    Password wajib diisi minimal 8 karakter dan harus dikonfirmasi.
                @endif
            </p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
            <div class="flex flex-col gap-1.5">
                <label for="field-password" class="font-label text-label-md text-light-on-surface">
                    Password
                    @if (! $editing)
                        <span class="text-red-700" aria-hidden="true">*</span>
                    @endif
                </label>
                <input
                    type="password"
                    id="field-password"
                    name="password"
                    autocomplete="new-password"
                    minlength="8"
                    placeholder="{{ $editing ? 'Biarkan kosong jika tidak diubah' : 'Minimal 8 karakter' }}"
                    @if (! $editing) required @endif
                    @if ($editing) aria-describedby="field-password-help" @endif
                    @error('password') aria-invalid="true" @enderror
                    class="w-full rounded border bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:outline-none focus:ring-2 focus:ring-light-primary/20 {{ $errors->has('password') ? 'border-red-400 focus:border-red-600' : 'border-light-outline-variant focus:border-light-primary' }}"
                >
                @if ($editing)
                    <p id="field-password-help" class="font-body text-body-sm text-light-on-surface-variant">Password tidak ditampilkan dan tidak tersimpan di form.</p>
                @endif
                @error('password')
                    <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="field-password-confirmation" class="font-label text-label-md text-light-on-surface">
                    Konfirmasi Password
                    @if (! $editing)
                        <span class="text-red-700" aria-hidden="true">*</span>
                    @endif
                </label>
                <input
                    type="password"
                    id="field-password-confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    minlength="8"
                    placeholder="{{ $editing ? 'Ulangi password baru' : 'Ulangi password' }}"
                    @if (! $editing) required @endif
                    @error('password_confirmation') aria-invalid="true" @enderror
                    class="w-full rounded border bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:outline-none focus:ring-2 focus:ring-light-primary/20 {{ $errors->has('password_confirmation') ? 'border-red-400 focus:border-red-600' : 'border-light-outline-variant focus:border-light-primary' }}"
                >
                @error('password_confirmation')
                    <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <div class="flex flex-col-reverse gap-gutter-sm sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.users.index') }}"
            class="inline-flex min-h-10 items-center justify-center rounded border border-light-outline-variant px-gutter-lg py-gutter-sm font-label text-label-lg text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex min-h-10 items-center justify-center gap-gutter-xs rounded bg-light-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-light-on-primary transition-colors hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
        >
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">save</span>
            <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</span>
        </button>
    </div>
</form>
