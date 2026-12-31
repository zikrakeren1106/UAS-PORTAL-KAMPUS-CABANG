<form
    method="POST"
    action="{{ $facility ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
    enctype="multipart/form-data"
    class="flex flex-col gap-gutter-lg"
>
    @csrf
    @if ($facility)
        @method('PUT')
    @endif

    <x-admin.form-errors />

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Informasi Fasilitas</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Nama, ikon, deskripsi, dan urutan tampil fasilitas.</p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
            <div class="lg:col-span-2">
                <x-admin.form.input name="name" label="Nama Fasilitas" :value="$facility?->name" :required="true" maxlength="150" />
            </div>

            <x-admin.form.input
                name="slug"
                label="Slug"
                :value="$facility?->slug"
                maxlength="150"
                placeholder="otomatis-dari-nama"
                help="Opsional. Biarkan kosong untuk membuat slug unik otomatis."
            />

            <x-admin.form.input
                name="icon"
                label="Nama Ikon Material Symbols"
                :value="$facility?->icon ?? 'domain'"
                :required="true"
                maxlength="50"
                placeholder="contoh: menu_book, science, wifi"
                help="Gunakan nama ikon Material Symbols dengan huruf kecil dan garis bawah, misalnya menu_book."
            />

            <x-admin.form.input
                type="number"
                name="sort_order"
                label="Urutan Tampil"
                :value="$facility?->sort_order ?? 0"
                :required="true"
                min="0"
                max="65535"
                help="Angka lebih kecil tampil lebih dahulu di halaman publik."
            />

            <div class="flex flex-col justify-center gap-gutter-sm">
                <x-admin.form.checkbox
                    name="is_published"
                    label="Terbitkan fasilitas"
                    :checked="$facility?->is_published ?? true"
                    help="Data draf tidak ditampilkan di halaman publik."
                />
                <x-admin.form.checkbox
                    name="is_placeholder"
                    label="Tandai sebagai data contoh"
                    :checked="$facility?->is_placeholder ?? false"
                    help="Menampilkan lencana Contoh dan dihitung sebagai data contoh."
                />
            </div>

            <div class="lg:col-span-2">
                <x-admin.form.textarea
                    name="description"
                    label="Deskripsi"
                    :value="$facility?->description"
                    :required="true"
                    :rows="3"
                    maxlength="2000"
                />
            </div>
        </div>
    </section>

    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Gambar Fasilitas (Opsional)</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
        </div>

        <div
            x-data="{
                preview: null,
                removeImage: {{ old('remove_image', false) ? 'true' : 'false' }},
                handleFile(event) {
                    const file = event.target.files[0];
                    this.removeImage = false;
                    this.preview = file ? URL.createObjectURL(file) : null;
                }
            }"
            class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2"
        >
            <div class="flex flex-col gap-gutter-sm">
                <label for="facility-image" class="font-label text-label-md text-light-on-surface">Gambar Fasilitas</label>

                @if ($facility?->image)
                    <div x-show="! preview && ! removeImage" class="flex items-start gap-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-low p-gutter-sm">
                        <img src="{{ content_image_url($facility->image) }}" alt="Gambar fasilitas saat ini" class="h-20 w-28 rounded border border-light-outline-variant object-cover">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-label text-label-md text-light-on-surface">Gambar saat ini</span>
                            <span class="break-all font-mono text-mono-sm text-light-on-surface-variant">{{ $facility->image }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Unggah file baru hanya bila ingin mengganti gambar.</span>
                        </div>
                    </div>
                @endif

                <template x-if="preview">
                    <div class="flex items-start gap-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-low p-gutter-sm">
                        <img :src="preview" alt="Pratinjau gambar baru" class="h-20 w-28 rounded border border-light-outline-variant object-cover">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-label text-label-md text-light-on-surface">Pratinjau gambar baru</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Gambar ini akan menggantikan gambar saat ini setelah disimpan.</span>
                        </div>
                    </div>
                </template>

                <input
                    id="facility-image"
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    @change="handleFile($event)"
                    @error('image') aria-invalid="true" @enderror
                    class="block w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-sm text-light-on-surface-variant file:mr-gutter-sm file:rounded file:border-0 file:bg-light-primary file:px-gutter-sm file:py-1.5 file:font-label file:text-label-md file:text-light-on-primary"
                >
                @error('image')
                    <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                @enderror

                @if ($facility?->image)
                    <input type="hidden" name="remove_image" value="0">
                    <label for="facility-remove-image" class="flex cursor-pointer items-start gap-gutter-sm rounded py-1">
                        <input
                            type="checkbox"
                            id="facility-remove-image"
                            name="remove_image"
                            value="1"
                            x-model="removeImage"
                            @checked(old('remove_image'))
                            class="mt-0.5 h-4 w-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary/30"
                        >
                        <span class="flex flex-col gap-0.5">
                            <span class="font-label text-label-md text-light-on-surface">Hapus gambar saat ini</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Gambar akan dihapus dari fasilitas setelah perubahan disimpan.</span>
                        </span>
                    </label>
                @endif
            </div>

            <x-admin.form.input
                name="image_alt"
                label="Teks Alternatif Gambar"
                :value="$facility?->image_alt"
                maxlength="150"
                help="Gunakan teks yang menggambarkan isi gambar. Bila kosong, nama fasilitas dipakai sebagai teks alternatif."
            />
        </div>
    </section>

    <div class="flex flex-col-reverse gap-gutter-sm sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.facilities.index') }}"
            class="inline-flex min-h-10 items-center justify-center rounded border border-light-outline-variant px-gutter-lg py-gutter-sm font-label text-label-lg text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex min-h-10 items-center justify-center gap-gutter-xs rounded bg-light-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-light-on-primary transition-colors hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
        >
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">save</span>
            <span>{{ $facility ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</span>
        </button>
    </div>
</form>
