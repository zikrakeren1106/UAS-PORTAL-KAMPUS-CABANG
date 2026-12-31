@php
    $degrees = array_combine(config('portal.degrees'), config('portal.degrees'));
@endphp

<form
    method="POST"
    action="{{ $program ? route('admin.programs.update', $program) : route('admin.programs.store') }}"
    class="flex flex-col gap-gutter-lg"
>
    @csrf
    @if ($program)
        @method('PUT')
    @endif

    <x-admin.form-errors />

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Informasi Program Studi</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Identitas, jenjang, akreditasi, deskripsi, dan urutan tampil program studi.</p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
            <div class="lg:col-span-2">
                <x-admin.form.input name="name" label="Nama Program Studi" :value="$program?->name" :required="true" maxlength="150" />
            </div>

            <x-admin.form.input
                name="slug"
                label="Slug"
                :value="$program?->slug"
                maxlength="150"
                placeholder="otomatis-dari-nama"
                help="Opsional. Biarkan kosong untuk membuat slug unik otomatis."
            />

            <x-admin.form.select
                name="degree"
                label="Jenjang"
                :options="$degrees"
                :value="$program?->degree ?? 'S1'"
                placeholder="Pilih jenjang"
                :required="true"
            />

            <x-admin.form.input
                name="accreditation"
                label="Akreditasi"
                :value="$program?->accreditation"
                :required="true"
                maxlength="50"
                placeholder="Contoh: Unggul atau Baik Sekali"
            />

            <x-admin.form.input
                type="number"
                name="sort_order"
                label="Urutan Tampil"
                :value="$program?->sort_order ?? 0"
                :required="true"
                min="0"
                max="65535"
                help="Angka lebih kecil tampil lebih dahulu di halaman publik."
            />

            <div class="flex flex-col justify-center gap-gutter-sm">
                <x-admin.form.checkbox
                    name="is_published"
                    label="Terbitkan program studi"
                    :checked="$program?->is_published ?? true"
                    help="Data draf tidak ditampilkan di halaman publik."
                />
                <x-admin.form.checkbox
                    name="is_placeholder"
                    label="Tandai sebagai data contoh"
                    :checked="$program?->is_placeholder ?? false"
                    help="Menampilkan lencana Contoh dan dihitung sebagai data contoh."
                />
            </div>

            <div class="lg:col-span-2">
                <x-admin.form.textarea
                    name="description"
                    label="Deskripsi"
                    :value="$program?->description"
                    :required="true"
                    :rows="4"
                    maxlength="2000"
                />
            </div>
        </div>
    </section>

    <div class="flex flex-col-reverse gap-gutter-sm sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.programs.index') }}"
            class="inline-flex min-h-10 items-center justify-center rounded border border-light-outline-variant px-gutter-lg py-gutter-sm font-label text-label-lg text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex min-h-10 items-center justify-center gap-gutter-xs rounded bg-light-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-light-on-primary transition-colors hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
        >
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">save</span>
            <span>{{ $program ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</span>
        </button>
    </div>
</form>
