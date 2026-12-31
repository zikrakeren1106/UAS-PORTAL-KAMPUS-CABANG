@php
    $categories = array_combine(config('portal.news_categories'), config('portal.news_categories'));

    $paragraphs = old('body', $news?->body ?? ['']);
    if (! is_array($paragraphs) || $paragraphs === []) {
        $paragraphs = [''];
    }
    $paragraphs = array_values(array_map(fn (mixed $paragraph): string => (string) $paragraph, $paragraphs));
@endphp

<form
    method="POST"
    action="{{ $news ? route('admin.news.update', $news) : route('admin.news.store') }}"
    enctype="multipart/form-data"
    class="flex flex-col gap-gutter-lg"
>
    @csrf
    @if ($news)
        @method('PUT')
    @endif

    <x-admin.form-errors />

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Informasi Berita</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Judul, kategori, tanggal publikasi, dan ringkasan yang tampil pada kartu berita.</p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
            <div class="lg:col-span-2">
                <x-admin.form.input name="title" label="Judul Berita" :value="$news?->title" :required="true" maxlength="180" />
            </div>

            <x-admin.form.input
                name="slug"
                label="Slug"
                :value="$news?->slug"
                maxlength="150"
                placeholder="otomatis-dari-judul"
                help="Opsional. Biarkan kosong untuk membuat slug unik otomatis."
            />

            <x-admin.form.select
                name="category"
                label="Kategori"
                :options="$categories"
                :value="$news?->category ?? 'Akademik'"
                placeholder="Pilih kategori"
                :required="true"
            />

            <x-admin.form.input
                type="date"
                name="published_at"
                label="Tanggal Publikasi"
                :value="$news?->published_at?->toDateString() ?? now()->toDateString()"
                :required="true"
            />

            <div class="flex flex-col justify-center gap-gutter-sm">
                <x-admin.form.checkbox
                    name="is_published"
                    label="Terbitkan berita"
                    :checked="$news?->is_published ?? true"
                    help="Berita draf tidak ditampilkan di halaman publik."
                />
                <x-admin.form.checkbox
                    name="is_sample"
                    label="Tandai sebagai berita contoh"
                    :checked="$news?->is_sample ?? false"
                    help="Menampilkan lencana dan catatan Contoh pada halaman publik."
                />
            </div>

            <div class="lg:col-span-2">
                <x-admin.form.textarea
                    name="excerpt"
                    label="Ringkasan"
                    :value="$news?->excerpt"
                    :required="true"
                    :rows="3"
                    maxlength="1000"
                    help="Tampil pada kartu berita dan meta deskripsi."
                />
            </div>
        </div>
    </section>

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Isi Berita</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Setiap kotak mewakili satu paragraf pada halaman detail berita.</p>
        </div>

        <div
            x-data="{
                paragraphs: @js($paragraphs),
                addParagraph() { this.paragraphs.push(''); },
                removeParagraph(index) {
                    if (this.paragraphs.length > 1) {
                        this.paragraphs.splice(index, 1);
                    } else {
                        this.paragraphs = [''];
                    }
                }
            }"
            class="flex flex-col gap-gutter-sm"
        >
            <template x-for="(paragraph, index) in paragraphs" :key="index">
                <div class="flex items-start gap-gutter-sm">
                    <textarea
                        :name="`body[${index}]`"
                        x-model="paragraphs[index]"
                        rows="4"
                        required
                        class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
                        :aria-label="`Paragraf ${index + 1}`"
                    ></textarea>
                    <button
                        type="button"
                        @click="removeParagraph(index)"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded border border-red-200 text-red-700 transition-colors hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-300"
                        aria-label="Hapus paragraf"
                        title="Hapus paragraf"
                    >
                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">delete</span>
                    </button>
                </div>
            </template>

            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <button
                    type="button"
                    @click="addParagraph()"
                    class="inline-flex min-h-10 items-center gap-1 rounded border border-light-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
                >
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">add</span>
                    <span>Tambah Paragraf</span>
                </button>
                <span class="font-body text-body-sm text-light-on-surface-variant">Minimal satu paragraf berisi teks.</span>
            </div>
            @error('body')
                <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
            @enderror
            @error('body.*')
                <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </section>

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Gambar Berita</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
            <div class="flex flex-col gap-gutter-sm">
                <label for="news-image" class="font-label text-label-md text-light-on-surface">
                    Gambar Utama
                    @if (! $news)
                        <span class="text-red-700" aria-hidden="true">*</span>
                    @endif
                </label>

                @if ($news?->image)
                    <div class="flex items-start gap-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-low p-gutter-sm">
                        <img src="{{ content_image_url($news->image) }}" alt="Gambar berita saat ini" class="h-20 w-28 rounded border border-light-outline-variant object-cover">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-label text-label-md text-light-on-surface">Gambar saat ini</span>
                            <span class="break-all font-mono text-mono-sm text-light-on-surface-variant">{{ $news->image }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Unggah file baru hanya bila ingin mengganti gambar.</span>
                        </div>
                    </div>
                @endif

                <input
                    id="news-image"
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    @if (! $news) required @endif
                    @error('image') aria-invalid="true" @enderror
                    class="block w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-sm text-light-on-surface-variant file:mr-gutter-sm file:rounded file:border-0 file:bg-light-primary file:px-gutter-sm file:py-1.5 file:font-label file:text-label-md file:text-light-on-primary"
                >
                @error('image')
                    <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <x-admin.form.input
                name="image_alt"
                label="Teks Alternatif Gambar"
                :value="$news?->image_alt"
                maxlength="150"
                help="Gunakan teks yang menggambarkan isi gambar. Bila kosong, judul berita dipakai sebagai teks alternatif."
            />
        </div>
    </section>

    <div class="flex flex-col-reverse gap-gutter-sm sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.news.index') }}"
            class="inline-flex min-h-10 items-center justify-center rounded border border-light-outline-variant px-gutter-lg py-gutter-sm font-label text-label-lg text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex min-h-10 items-center justify-center gap-gutter-xs rounded bg-light-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-light-on-primary transition-colors hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
        >
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">save</span>
            <span>{{ $news ? 'Simpan Perubahan' : 'Simpan Berita' }}</span>
        </button>
    </div>
</form>
