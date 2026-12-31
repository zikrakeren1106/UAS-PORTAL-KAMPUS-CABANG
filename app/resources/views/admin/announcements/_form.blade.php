@php
    $categories = array_combine(config('portal.announcement_categories'), config('portal.announcement_categories'));

    $paragraphs = old('body', $announcement?->body ?? ['']);
    if (! is_array($paragraphs) || $paragraphs === []) {
        $paragraphs = [''];
    }
    $paragraphs = array_values(array_map(fn (mixed $paragraph): string => (string) $paragraph, $paragraphs));
@endphp

<form
    method="POST"
    action="{{ $announcement ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
    class="flex flex-col gap-gutter-lg"
>
    @csrf
    @if ($announcement)
        @method('PUT')
    @endif

    <x-admin.form-errors />

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Informasi Pengumuman</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Judul, kategori, tanggal publikasi, dan ringkasan pengumuman.</p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
            <div class="lg:col-span-2">
                <x-admin.form.input name="title" label="Judul Pengumuman" :value="$announcement?->title" :required="true" maxlength="180" />
            </div>

            <x-admin.form.input
                name="slug"
                label="Slug"
                :value="$announcement?->slug"
                maxlength="150"
                placeholder="otomatis-dari-judul"
                help="Opsional. Biarkan kosong untuk membuat slug unik otomatis."
            />

            <x-admin.form.select
                name="category"
                label="Kategori"
                :options="$categories"
                :value="$announcement?->category ?? 'Akademik'"
                placeholder="Pilih kategori"
                :required="true"
            />

            <x-admin.form.input
                type="date"
                name="published_at"
                label="Tanggal Publikasi"
                :value="$announcement?->published_at?->toDateString() ?? now()->toDateString()"
                :required="true"
            />

            <div class="flex flex-col justify-center gap-gutter-sm">
                <x-admin.form.checkbox
                    name="is_published"
                    label="Terbitkan pengumuman"
                    :checked="$announcement?->is_published ?? true"
                    help="Pengumuman draf tidak ditampilkan di halaman publik."
                />
                <x-admin.form.checkbox
                    name="is_placeholder"
                    label="Tandai sebagai data contoh"
                    :checked="$announcement?->is_placeholder ?? false"
                    help="Menampilkan lencana Contoh dan dihitung sebagai data contoh."
                />
            </div>

            <div class="lg:col-span-2">
                <x-admin.form.textarea
                    name="excerpt"
                    label="Ringkasan"
                    :value="$announcement?->excerpt"
                    :required="true"
                    :rows="3"
                    maxlength="1000"
                    help="Teks singkat yang tampil pada kartu pengumuman."
                />
            </div>
        </div>
    </section>

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Isi Pengumuman</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Setiap kotak mewakili satu paragraf pengumuman.</p>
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

    <div class="flex flex-col-reverse gap-gutter-sm sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.announcements.index') }}"
            class="inline-flex min-h-10 items-center justify-center rounded border border-light-outline-variant px-gutter-lg py-gutter-sm font-label text-label-lg text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex min-h-10 items-center justify-center gap-gutter-xs rounded bg-light-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-light-on-primary transition-colors hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
        >
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">save</span>
            <span>{{ $announcement ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</span>
        </button>
    </div>
</form>
