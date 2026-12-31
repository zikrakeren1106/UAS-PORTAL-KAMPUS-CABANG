@php
    $categories = array_combine(config('portal.gallery_categories'), config('portal.gallery_categories'));
@endphp

<form
    method="POST"
    action="{{ $galleryItem ? route('admin.gallery.update', $galleryItem) : route('admin.gallery.store') }}"
    enctype="multipart/form-data"
    class="flex flex-col gap-gutter-lg"
>
    @csrf
    @if ($galleryItem)
        @method('PUT')
    @endif

    <x-admin.form-errors />

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Informasi Kegiatan</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Judul, kategori, tanggal, dan deskripsi dokumentasi kegiatan.</p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
            <div class="lg:col-span-2">
                <x-admin.form.input name="title" label="Judul Kegiatan" :value="$galleryItem?->title" :required="true" maxlength="150" />
            </div>

            <x-admin.form.input
                name="slug"
                label="Slug"
                :value="$galleryItem?->slug"
                maxlength="150"
                placeholder="otomatis-dari-judul"
                help="Opsional. Biarkan kosong untuk membuat slug unik otomatis."
            />

            <x-admin.form.select
                name="category"
                label="Kategori Kegiatan"
                :options="$categories"
                :value="$galleryItem?->category ?? 'Akademik'"
                placeholder="Pilih kategori"
                :required="true"
            />

            <x-admin.form.input
                type="date"
                name="event_date"
                label="Tanggal Kegiatan"
                :value="$galleryItem?->event_date?->toDateString() ?? now()->toDateString()"
                :required="true"
                help="Tanggal ini tampil sebagai tanggal dokumentasi pada halaman galeri publik."
            />

            <div class="flex flex-col justify-center">
                <x-admin.form.checkbox
                    name="is_published"
                    label="Terbitkan dokumentasi"
                    :checked="$galleryItem?->is_published ?? true"
                    help="Dokumentasi draf tidak ditampilkan di halaman galeri publik."
                />
            </div>

            <div class="lg:col-span-2">
                <x-admin.form.textarea
                    name="excerpt"
                    label="Ringkasan"
                    :value="$galleryItem?->excerpt"
                    :required="true"
                    :rows="2"
                    maxlength="1000"
                    help="Teks singkat yang tampil pada kartu galeri publik."
                />
            </div>

            <div class="lg:col-span-2">
                <x-admin.form.textarea
                    name="description"
                    label="Deskripsi Lengkap"
                    :value="$galleryItem?->description"
                    :required="true"
                    :rows="4"
                    maxlength="5000"
                    help="Tampil pada pratinjau detail (lightbox) galeri."
                />
            </div>
        </div>
    </section>

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Foto Kegiatan</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
            <div class="flex flex-col gap-gutter-sm">
                <label for="gallery-image" class="font-label text-label-md text-light-on-surface">
                    Foto Kegiatan
                    @if (! $galleryItem)
                        <span class="text-red-700" aria-hidden="true">*</span>
                    @endif
                </label>

                @if ($galleryItem?->image)
                    <div class="flex items-start gap-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-low p-gutter-sm">
                        <img src="{{ content_image_url($galleryItem->image) }}" alt="Foto kegiatan saat ini" class="h-20 w-28 rounded border border-light-outline-variant object-cover">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-label text-label-md text-light-on-surface">Foto saat ini</span>
                            <span class="break-all font-mono text-mono-sm text-light-on-surface-variant">{{ $galleryItem->image }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Unggah file baru hanya bila ingin mengganti foto.</span>
                        </div>
                    </div>
                @endif

                <input
                    id="gallery-image"
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    @if (! $galleryItem) required @endif
                    @error('image') aria-invalid="true" @enderror
                    class="block w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-sm text-light-on-surface-variant file:mr-gutter-sm file:rounded file:border-0 file:bg-light-primary file:px-gutter-sm file:py-1.5 file:font-label file:text-label-md file:text-light-on-primary"
                >
                @error('image')
                    <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <x-admin.form.input
                name="image_alt"
                label="Teks Alternatif Foto"
                :value="$galleryItem?->image_alt"
                maxlength="150"
                help="Gunakan teks yang menggambarkan isi foto. Bila kosong, judul kegiatan dipakai sebagai teks alternatif."
            />
        </div>
    </section>

    <div class="flex flex-col-reverse gap-gutter-sm sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.gallery.index') }}"
            class="inline-flex min-h-10 items-center justify-center rounded border border-light-outline-variant px-gutter-lg py-gutter-sm font-label text-label-lg text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex min-h-10 items-center justify-center gap-gutter-xs rounded bg-light-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-light-on-primary transition-colors hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
        >
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">save</span>
            <span>{{ $galleryItem ? 'Simpan Perubahan' : 'Simpan Dokumentasi' }}</span>
        </button>
    </div>
</form>
