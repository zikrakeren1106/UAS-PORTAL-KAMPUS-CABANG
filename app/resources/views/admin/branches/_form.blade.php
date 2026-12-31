@php
    $historyItems = old('history', $branch?->history ?? []);
    if (! is_array($historyItems) || $historyItems === []) {
        $historyItems = [''];
    }
    $historyItems = array_values(array_map(fn (mixed $paragraph): string => (string) $paragraph, $historyItems));

    $missionsItems = [];
    $rawMissions = old('missions');
    if (is_array($rawMissions)) {
        foreach ($rawMissions as $mission) {
            if (! is_array($mission)) {
                continue;
            }
            $missionsItems[] = [
                'icon' => (string) ($mission['icon'] ?? ''),
                'title' => (string) ($mission['title'] ?? ''),
                'description' => (string) ($mission['description'] ?? ''),
            ];
        }
    } else {
        foreach (($branch?->missions ?? []) as $mission) {
            if (! is_array($mission)) {
                continue;
            }
            $missionsItems[] = [
                'icon' => (string) ($mission['icon'] ?? ''),
                'title' => (string) ($mission['title'] ?? ''),
                'description' => (string) ($mission['description'] ?? ''),
            ];
        }
    }

    $leadersItems = [];
    $rawLeaders = old('leaders');
    if (is_array($rawLeaders)) {
        $index = 0;
        foreach ($rawLeaders as $leader) {
            if (! is_array($leader)) {
                continue;
            }
            $index++;
            $existingImage = $leader['existing_image'] ?? null;
            $existingImage = is_string($existingImage) && $existingImage !== '' ? $existingImage : null;
            $leadersItems[] = [
                '_key' => 'leader-'.$index,
                'name' => (string) ($leader['name'] ?? ''),
                'role' => (string) ($leader['role'] ?? ''),
                'description' => (string) ($leader['description'] ?? ''),
                'existing_image' => $existingImage,
                'existing_image_url' => $existingImage !== null ? content_image_url($existingImage) : null,
                'preview' => null,
                'featured' => filter_var($leader['featured'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'is_placeholder' => filter_var($leader['is_placeholder'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'remove_image' => filter_var($leader['remove_image'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
        }
    } else {
        $index = 0;
        foreach (($branch?->leaders ?? []) as $leader) {
            if (! is_array($leader)) {
                continue;
            }
            $index++;
            $storedImage = $leader['image'] ?? null;
            $storedImage = is_string($storedImage) && $storedImage !== '' ? $storedImage : null;
            $leadersItems[] = [
                '_key' => 'leader-'.$index,
                'name' => (string) ($leader['name'] ?? ''),
                'role' => (string) ($leader['role'] ?? ''),
                'description' => (string) ($leader['description'] ?? ''),
                'existing_image' => $storedImage,
                'existing_image_url' => $storedImage !== null ? content_image_url($storedImage) : null,
                'preview' => null,
                'featured' => filter_var($leader['featured'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'is_placeholder' => filter_var($leader['is_placeholder'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'remove_image' => false,
            ];
        }
    }

@endphp

<form
    method="POST"
    action="{{ $branch ? route('admin.branches.update', $branch) : route('admin.branches.store') }}"
    enctype="multipart/form-data"
    class="flex flex-col gap-gutter-lg"
>
    @csrf
    @if ($branch)
        @method('PUT')
    @endif

    <x-admin.form-errors />

    {{-- Identitas Cabang --}}
    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Identitas Cabang</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Nama dan identitas portal yang tampil pada halaman publik.</p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
            <div class="lg:col-span-2">
                <x-admin.form.input name="name" label="Nama Lengkap Cabang" :value="$branch?->name" :required="true" maxlength="150" placeholder="Contoh: Kampus Cabang Kota Semarang" />
            </div>

            <x-admin.form.input
                name="slug"
                label="Slug"
                :value="$branch?->slug"
                maxlength="150"
                placeholder="otomatis-dari-nama"
                help="Opsional. Biarkan kosong untuk membuat slug unik otomatis."
            />

            <x-admin.form.input name="short_name" label="Nama Singkat" :value="$branch?->short_name" :required="true" maxlength="100" placeholder="Contoh: Kampus Semarang" />

            <x-admin.form.input name="portal_name" label="Nama Portal" :value="$branch?->portal_name" :required="true" maxlength="100" placeholder="Contoh: Portal Kampus Cabang Semarang" />

            <x-admin.form.input name="tagline" label="Tagline" :value="$branch?->tagline" maxlength="150" placeholder="Contoh: Institusi Pendidikan Tinggi" />
        </div>
    </section>

    {{-- Kontak & Lokasi --}}
    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Kontak &amp; Lokasi</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Alamat, kontak, jam layanan, tahun berdiri, dan akreditasi cabang.</p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
            <div class="lg:col-span-2">
                <x-admin.form.textarea name="address" label="Alamat Lengkap" :value="$branch?->address" :required="true" :rows="2" maxlength="255" />
            </div>

            <x-admin.form.input name="address_short" label="Alamat Singkat" :value="$branch?->address_short" maxlength="255" help="Dipakai pada bagian yang membutuhkan alamat ringkas, misalnya footer." />

            <x-admin.form.input name="phone" label="Telepon" :value="$branch?->phone" :required="true" maxlength="30" />

            <x-admin.form.input type="email" name="email" label="Email" :value="$branch?->email" :required="true" maxlength="150" />

            <x-admin.form.input name="hours" label="Jam Layanan" :value="$branch?->hours" maxlength="100" placeholder="Contoh: Senin–Jumat 08.00–16.00 WIB" />

            <x-admin.form.input type="number" name="founded" label="Tahun Berdiri" :value="$branch?->founded" min="1900" max="{{ (int) now()->year }}" help="Opsional. Empat digit tahun, misalnya 2008." />

            <x-admin.form.input name="accreditation" label="Akreditasi" :value="$branch?->accreditation" maxlength="100" placeholder="Contoh: Unggul (BAN-PT)" />
        </div>
    </section>

    {{-- Gambar Hero --}}
    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Gambar Hero</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
        </div>

        <div
            x-data="{
                heroPreview: null,
                removeHero: {{ old('remove_hero_image', false) ? 'true' : 'false' }},
                handleHero(event) {
                    const file = event.target.files[0];
                    this.removeHero = false;
                    this.heroPreview = file ? URL.createObjectURL(file) : null;
                }
            }"
            class="flex flex-col gap-gutter-sm"
        >
            @if ($branch?->hero_image)
                <div x-show="! heroPreview && ! removeHero" class="flex items-start gap-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-low p-gutter-sm">
                    <img src="{{ content_image_url($branch->hero_image) }}" alt="Gambar hero saat ini" class="h-20 w-32 rounded border border-light-outline-variant object-cover">
                    <div class="flex flex-col gap-0.5">
                        <span class="font-label text-label-md text-light-on-surface">Gambar hero saat ini</span>
                        <span class="break-all font-mono text-mono-sm text-light-on-surface-variant">{{ $branch->hero_image }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Unggah file baru hanya bila ingin mengganti gambar.</span>
                    </div>
                </div>
            @endif

            <template x-if="heroPreview">
                <div class="flex items-start gap-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-low p-gutter-sm">
                    <img :src="heroPreview" alt="Pratinjau gambar hero baru" class="h-20 w-32 rounded border border-light-outline-variant object-cover">
                    <div class="flex flex-col gap-0.5">
                        <span class="font-label text-label-md text-light-on-surface">Pratinjau gambar hero baru</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Gambar ini akan menggantikan gambar hero saat ini setelah disimpan.</span>
                    </div>
                </div>
            </template>

            <div class="flex flex-col gap-1.5">
                <label for="branch-hero-image" class="font-label text-label-md text-light-on-surface">Pilih Gambar Hero</label>
                <input
                    id="branch-hero-image"
                    type="file"
                    name="hero_image"
                    accept="image/jpeg,image/png,image/webp"
                    @change="handleHero($event)"
                    @error('hero_image') aria-invalid="true" @enderror
                    class="block w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-sm text-light-on-surface-variant file:mr-gutter-sm file:rounded file:border-0 file:bg-light-primary file:px-gutter-sm file:py-1.5 file:font-label file:text-label-md file:text-light-on-primary"
                >
                @error('hero_image')
                    <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            @if ($branch?->hero_image)
                <input type="hidden" name="remove_hero_image" value="0">
                <label for="branch-remove-hero" class="flex cursor-pointer items-start gap-gutter-sm rounded py-1">
                    <input
                        type="checkbox"
                        id="branch-remove-hero"
                        name="remove_hero_image"
                        value="1"
                        x-model="removeHero"
                        @checked(old('remove_hero_image'))
                        class="mt-0.5 h-4 w-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary/30"
                    >
                    <span class="flex flex-col gap-0.5">
                        <span class="font-label text-label-md text-light-on-surface">Hapus gambar hero saat ini</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Gambar akan dihapus dari profil cabang setelah perubahan disimpan.</span>
                    </span>
                </label>
            @endif
        </div>
    </section>

    {{-- Ringkasan & Sejarah --}}
    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Ringkasan &amp; Sejarah</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Ringkasan singkat dan paragraf sejarah kampus cabang.</p>
        </div>

        <div class="flex flex-col gap-gutter-md">
            <x-admin.form.textarea name="summary" label="Ringkasan" :value="$branch?->summary" :rows="3" maxlength="2000" help="Tampil sebagai pengantar profil cabang." />

            <div class="flex flex-col gap-gutter-sm">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <div>
                        <p class="font-label text-label-md text-light-on-surface">Sejarah Kampus</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Setiap kotak mewakili satu paragraf sejarah pada halaman profil.</p>
                    </div>
                </div>

                <input type="hidden" name="history_present" value="1">

                <div
                    x-data="{
                        paragraphs: @js($historyItems),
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
                                :name="`history[${index}]`"
                                x-model="paragraphs[index]"
                                rows="3"
                                class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
                                :aria-label="`Paragraf sejarah ${index + 1}`"
                            ></textarea>
                            <button
                                type="button"
                                @click="removeParagraph(index)"
                                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded border border-red-200 text-red-700 transition-colors hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-300"
                                aria-label="Hapus paragraf sejarah"
                                title="Hapus paragraf"
                            >
                                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">delete</span>
                            </button>
                        </div>
                    </template>

                    <button
                        type="button"
                        @click="addParagraph()"
                        class="inline-flex min-h-10 w-fit items-center gap-1 rounded border border-light-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
                    >
                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">add</span>
                        <span>Tambah Paragraf Sejarah</span>
                    </button>

                    @if ($errors->has('history') || $errors->has('history.*'))
                        <div class="flex flex-col gap-0.5">
                            @foreach ($errors->get('history') as $message)
                                <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                            @endforeach
                            @foreach ($errors->get('history.*') as $messages)
                                @foreach ($messages as $message)
                                    <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                                @endforeach
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Visi &amp; Misi</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Pernyataan visi, catatan visi, dan daftar misi kampus.</p>
        </div>

        <div class="flex flex-col gap-gutter-md">
            <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                <x-admin.form.input name="vision_label" label="Label Visi" :value="$branch?->vision_label" maxlength="100" placeholder="Contoh: Visi Institusi 2030" />

                <x-admin.form.textarea name="vision" label="Pernyataan Visi" :value="$branch?->vision" :rows="3" maxlength="2000" />

                <div class="lg:col-span-2">
                    <x-admin.form.textarea name="vision_note" label="Catatan Visi" :value="$branch?->vision_note" :rows="2" maxlength="2000" help="Penjelasan singkat pendukung pernyataan visi." />
                </div>
            </div>

            <div class="flex flex-col gap-gutter-sm">
                <div>
                    <p class="font-label text-label-md text-light-on-surface">Misi Kampus</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Setiap baris berisi ikon Material Symbols, judul, dan deskripsi misi.</p>
                </div>

                <input type="hidden" name="missions_present" value="1">

                <div
                    x-data="{
                        missions: @js($missionsItems),
                        addMission() {
                            this.missions.push({ icon: '', title: '', description: '' });
                        },
                        removeMission(index) {
                            this.missions.splice(index, 1);
                        }
                    }"
                    class="flex flex-col gap-gutter-sm"
                >
                    <p x-show="missions.length === 0" class="rounded border border-dashed border-light-outline-variant px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-surface-variant">
                        Belum ada misi. Tambahkan minimal satu misi atau kosongkan bagian ini.
                    </p>

                    <template x-for="(mission, index) in missions" :key="index">
                        <div class="flex flex-col gap-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="font-label text-label-md text-light-on-surface" x-text="`Misi ${index + 1}`"></span>
                                <button
                                    type="button"
                                    @click="removeMission(index)"
                                    class="inline-flex min-h-9 items-center justify-center gap-1 rounded border border-red-200 px-gutter-sm py-1 font-label text-label-md text-red-700 transition-colors hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-300"
                                >
                                    <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">delete</span>
                                    <span>Hapus Misi</span>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 gap-gutter-sm lg:grid-cols-3">
                                <div>
                                    <label class="font-label text-label-md text-light-on-surface" :for="`mission-icon-${index}`">Ikon Material Symbols</label>
                                    <input
                                        type="text"
                                        :id="`mission-icon-${index}`"
                                        :name="`missions[${index}][icon]`"
                                        x-model="mission.icon"
                                        maxlength="50"
                                        required
                                        pattern="[a-z0-9_]+"
                                        placeholder="menu_book"
                                        class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
                                    >
                                </div>
                                <div class="lg:col-span-2">
                                    <label class="font-label text-label-md text-light-on-surface" :for="`mission-title-${index}`">Judul Misi</label>
                                    <input
                                        type="text"
                                        :id="`mission-title-${index}`"
                                        :name="`missions[${index}][title]`"
                                        x-model="mission.title"
                                        maxlength="150"
                                        required
                                        class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
                                    >
                                </div>
                                <div class="lg:col-span-3">
                                    <label class="font-label text-label-md text-light-on-surface" :for="`mission-description-${index}`">Deskripsi Misi</label>
                                    <textarea
                                        :id="`mission-description-${index}`"
                                        :name="`missions[${index}][description]`"
                                        x-model="mission.description"
                                        rows="2"
                                        maxlength="1000"
                                        required
                                        class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                    </template>

                    <button
                        type="button"
                        @click="addMission()"
                        class="inline-flex min-h-10 w-fit items-center gap-1 rounded border border-light-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
                    >
                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">add</span>
                        <span>Tambah Misi</span>
                    </button>

                    @if ($errors->has('missions') || $errors->has('missions.*'))
                        <div class="flex flex-col gap-0.5">
                            @foreach ($errors->get('missions') as $message)
                                <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                            @endforeach
                            @foreach ($errors->get('missions.*') as $messages)
                                @foreach ($messages as $message)
                                    <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                                @endforeach
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Pimpinan Kampus --}}
    <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <div class="mb-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Pimpinan Kampus</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">
                Data pimpinan yang tampil pada halaman profil. Tandai satu pimpinan sebagai unggulan agar tampil pada kartu utama.
                Foto pimpinan opsional, format JPG, PNG, atau WebP maksimal 2 MB.
            </p>
        </div>

        <input type="hidden" name="leaders_present" value="1">

        <div
            x-data="{
                leaders: @js($leadersItems),
                nextKey: {{ count($leadersItems) + 1 }},
                addLeader() {
                    this.leaders.push({
                        _key: 'leader-' + this.nextKey++,
                        name: '',
                        role: '',
                        description: '',
                        existing_image: null,
                        preview: null,
                        featured: false,
                        is_placeholder: false,
                        remove_image: false
                    });
                },
                removeLeader(index) {
                    this.leaders.splice(index, 1);
                },
                handleLeaderImage(event, index) {
                    const file = event.target.files[0];
                    const leader = this.leaders[index];
                    if (! leader) {
                        return;
                    }
                    leader.remove_image = false;
                    leader.preview = file ? URL.createObjectURL(file) : null;
                }
            }"
            class="flex flex-col gap-gutter-md"
        >
            <p x-show="leaders.length === 0" class="rounded border border-dashed border-light-outline-variant px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-surface-variant">
                Belum ada data pimpinan. Tambahkan pimpinan bila profil cabang memerlukannya.
            </p>

            <template x-for="(leader, index) in leaders" :key="leader._key">
                <div class="flex flex-col gap-gutter-md rounded border border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                        <span class="font-label text-label-md text-light-on-surface" x-text="`Pimpinan ${index + 1}`"></span>
                        <button
                            type="button"
                            @click="removeLeader(index)"
                            class="inline-flex min-h-9 items-center justify-center gap-1 rounded border border-red-200 px-gutter-sm py-1 font-label text-label-md text-red-700 transition-colors hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-300"
                        >
                            <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">delete</span>
                            <span>Hapus Pimpinan</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-sm lg:grid-cols-2">
                        <div>
                            <label class="font-label text-label-md text-light-on-surface" :for="`leader-name-${index}`">Nama Lengkap &amp; Gelar</label>
                            <input
                                type="text"
                                :id="`leader-name-${index}`"
                                :name="`leaders[${index}][name]`"
                                x-model="leader.name"
                                maxlength="150"
                                required
                                class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
                            >
                        </div>
                        <div>
                            <label class="font-label text-label-md text-light-on-surface" :for="`leader-role-${index}`">Jabatan</label>
                            <input
                                type="text"
                                :id="`leader-role-${index}`"
                                :name="`leaders[${index}][role]`"
                                x-model="leader.role"
                                maxlength="150"
                                required
                                class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
                            >
                        </div>
                        <div class="lg:col-span-2">
                            <label class="font-label text-label-md text-light-on-surface" :for="`leader-description-${index}`">Deskripsi Singkat</label>
                            <textarea
                                :id="`leader-description-${index}`"
                                :name="`leaders[${index}][description]`"
                                x-model="leader.description"
                                rows="2"
                                maxlength="1000"
                                required
                                class="mt-1.5 w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
                            ></textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                        <div class="flex flex-col gap-gutter-sm">
                            <label class="font-label text-label-md text-light-on-surface" :for="`leader-image-${index}`">Foto Pimpinan (Opsional)</label>

                            <template x-if="leader.existing_image && ! leader.preview && ! leader.remove_image">
                                <div class="flex items-start gap-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest p-gutter-sm">
                                    <img :src="leader.existing_image_url" alt="Foto pimpinan saat ini" class="h-20 w-16 rounded border border-light-outline-variant object-cover">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-label text-label-md text-light-on-surface">Foto saat ini</span>
                                        <span class="break-all font-mono text-mono-sm text-light-on-surface-variant" x-text="leader.existing_image"></span>
                                        <span class="font-body text-body-sm text-light-on-surface-variant">Unggah foto baru hanya bila ingin menggantinya.</span>
                                    </div>
                                </div>
                            </template>

                            <template x-if="leader.preview">
                                <div class="flex items-start gap-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest p-gutter-sm">
                                    <img :src="leader.preview" alt="Pratinjau foto pimpinan baru" class="h-20 w-16 rounded border border-light-outline-variant object-cover">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-label text-label-md text-light-on-surface">Pratinjau foto baru</span>
                                        <span class="font-body text-body-sm text-light-on-surface-variant">Foto ini akan menggantikan foto saat ini setelah disimpan.</span>
                                    </div>
                                </div>
                            </template>

                            <input
                                type="file"
                                :id="`leader-image-${index}`"
                                :name="`leaders[${index}][image]`"
                                accept="image/jpeg,image/png,image/webp"
                                @change="handleLeaderImage($event, index)"
                                class="block w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-sm text-light-on-surface-variant file:mr-gutter-sm file:rounded file:border-0 file:bg-light-primary file:px-gutter-sm file:py-1.5 file:font-label file:text-label-md file:text-light-on-primary"
                            >

                            <template x-if="leader.existing_image">
                                <div class="flex flex-col gap-gutter-sm">
                                    <input type="hidden" :name="`leaders[${index}][existing_image]`" :value="leader.existing_image">
                                    <input type="hidden" :name="`leaders[${index}][remove_image]`" value="0">
                                    <label class="flex cursor-pointer items-start gap-gutter-sm rounded py-1">
                                        <input
                                            type="checkbox"
                                            :name="`leaders[${index}][remove_image]`"
                                            value="1"
                                            x-model="leader.remove_image"
                                            class="mt-0.5 h-4 w-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary/30"
                                        >
                                        <span class="flex flex-col gap-0.5">
                                            <span class="font-label text-label-md text-light-on-surface">Hapus foto saat ini</span>
                                            <span class="font-body text-body-sm text-light-on-surface-variant">Foto akan dihapus dari pimpinan setelah perubahan disimpan.</span>
                                        </span>
                                    </label>
                                </div>
                            </template>
                        </div>

                        <div class="flex flex-col gap-gutter-sm lg:justify-center">
                            <input type="hidden" :name="`leaders[${index}][featured]`" value="0">
                            <label class="flex cursor-pointer items-start gap-gutter-sm rounded py-1">
                                <input
                                    type="checkbox"
                                    :name="`leaders[${index}][featured]`"
                                    value="1"
                                    x-model="leader.featured"
                                    class="mt-0.5 h-4 w-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary/30"
                                >
                                <span class="flex flex-col gap-0.5">
                                    <span class="font-label text-label-md text-light-on-surface">Tampilkan sebagai pimpinan unggulan</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">Pimpinan unggulan tampil lebih besar pada halaman profil publik.</span>
                                </span>
                            </label>

                            <input type="hidden" :name="`leaders[${index}][is_placeholder]`" value="0">
                            <label class="flex cursor-pointer items-start gap-gutter-sm rounded py-1">
                                <input
                                    type="checkbox"
                                    :name="`leaders[${index}][is_placeholder]`"
                                    value="1"
                                    x-model="leader.is_placeholder"
                                    class="mt-0.5 h-4 w-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary/30"
                                >
                                <span class="flex flex-col gap-0.5">
                                    <span class="font-label text-label-md text-light-on-surface">Tandai sebagai data contoh</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">Menandai data pimpinan sebagai contoh.</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
            </template>

            <button
                type="button"
                @click="addLeader()"
                class="inline-flex min-h-10 w-fit items-center gap-1 rounded border border-light-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
            >
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">add</span>
                <span>Tambah Pimpinan</span>
            </button>

            @if ($errors->has('leaders') || $errors->has('leaders.*'))
                <div class="flex flex-col gap-0.5">
                    @foreach ($errors->get('leaders') as $message)
                        <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                    @endforeach
                    @foreach ($errors->get('leaders.*') as $messages)
                        @foreach ($messages as $message)
                            <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                        @endforeach
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="flex flex-col-reverse gap-gutter-sm sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.branches.index') }}"
            class="inline-flex min-h-10 items-center justify-center rounded border border-light-outline-variant px-gutter-lg py-gutter-sm font-label text-label-lg text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex min-h-10 items-center justify-center gap-gutter-xs rounded bg-light-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-light-on-primary transition-colors hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
        >
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">save</span>
            <span>{{ $branch ? 'Simpan Perubahan' : 'Simpan Profil Cabang' }}</span>
        </button>
    </div>
</form>
