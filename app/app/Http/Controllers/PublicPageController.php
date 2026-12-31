<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Branch;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    /**
     * Cache data cabang utama selama satu request agar tidak query berulang.
     *
     * @var array<string, mixed>|null
     */
    private ?array $branchData = null;

    private ?Branch $mainBranch = null;

    private bool $mainBranchResolved = false;

    public function home(): View
    {
        $this->resetBranchResolution();

        return view('pages.home', [
            'branch' => $this->branch(),
            'heroSlides' => $this->heroSlides(),
            'directorGreeting' => $this->directorGreeting(),
            'stats' => $this->homeStats(),
            'news' => $this->newsItems(2),
            'announcements' => $this->announcementItems(3),
            'gallery' => $this->galleryItems(3),
            'programs' => $this->programItems(4),
            'facilities' => $this->facilityItems(4),
        ]);
    }

    public function profile(): View
    {
        $this->resetBranchResolution();

        return view('pages.profile', [
            'branch' => $this->branch(),
            'stats' => $this->profileStats(),
            'leaders' => $this->leaders(),
        ]);
    }

    public function programs(): View
    {
        $this->resetBranchResolution();

        $programs = $this->programItems();

        return view('pages.programs', [
            'branch' => $this->branch(),
            'programs' => $programs,
            'totalPrograms' => count($programs),
            'samplePrograms' => collect($programs)->where('is_placeholder', true)->count(),
        ]);
    }

    public function facilities(): View
    {
        $this->resetBranchResolution();

        $facilities = $this->facilityItems();

        return view('pages.facilities', [
            'branch' => $this->branch(),
            'facilities' => $facilities,
            'totalFacilities' => count($facilities),
            'sampleFacilities' => collect($facilities)->where('is_placeholder', true)->count(),
        ]);
    }

    public function gallery(): View
    {
        $this->resetBranchResolution();

        return view('pages.gallery', [
            'branch' => $this->branch(),
            'gallery' => $this->galleryItems(),
            'categories' => ['Semua', 'Akademik', 'Riset & Inovasi', 'Kemahasiswaan'],
        ]);
    }

    public function news(): View
    {
        $this->resetBranchResolution();

        $news = $this->newsQuery()
            ->paginate((int) config('portal.pagination.public_news', 4))
            ->withQueryString()
            ->through(fn (News $item): array => $this->newsPayload($item));

        return view('pages.news.index', [
            'branch' => $this->branch(),
            'news' => $news,
            'announcements' => $this->announcementItems(),
        ]);
    }

    public function newsShow(string $slug): View
    {
        $this->resetBranchResolution();

        /** @var News|null $news */
        $news = $this->newsQuery()->where('slug', $slug)->first();

        if (! $news) {
            abort(404);
        }

        $related = $this->newsQuery()
            ->where('slug', '!=', $slug)
            ->limit(3)
            ->get()
            ->map(fn (News $item): array => $this->newsPayload($item))
            ->all();

        return view('pages.news.show', [
            'branch' => $this->branch(),
            'news' => $this->newsPayload($news),
            'related' => $related,
        ]);
    }

    /**
     * Profil kampus dari cabang utama database. Fallback ke data referensi
     * Tugas 8 hanya dipakai bila tabel branches belum memiliki data sama sekali.
     *
     * @return array<string, mixed>
     */
    private function branch(): array
    {
        if ($this->branchData !== null) {
            return $this->branchData;
        }

        $branch = $this->mainBranch();

        if (! $branch) {
            return $this->branchData = $this->fallbackBranch();
        }

        return $this->branchData = [
            'portal_name' => $branch->portal_name,
            'name' => $branch->name,
            'short_name' => $branch->short_name,
            'tagline' => $branch->tagline,
            'address' => $branch->address,
            'address_short' => $branch->address_short,
            'phone' => $branch->phone,
            'email' => $branch->email,
            'hours' => $branch->hours,
            'founded' => $branch->founded,
            'accreditation' => $branch->accreditation,
            'hero_image' => $branch->hero_image,
            'summary' => $branch->summary,
            'history' => $branch->history ?? [],
            'vision_label' => $branch->vision_label,
            'vision' => $branch->vision,
            'vision_note' => $branch->vision_note,
            'missions' => $branch->missions ?? [],
            'leaders' => $branch->leaders ?? [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function fallbackBranch(): array
    {
        return [
            'portal_name' => 'Portal Kampus Cabang',
            'name' => 'Kampus Cabang · Proyek 33',
            'short_name' => 'Kampus Cabang',
            'tagline' => 'Institusi Pendidikan Tinggi · Proyek 33',
            'address' => 'Jl. Pendidikan Raya No. 33, Kota Cabang 50241',
            'address_short' => 'Jl. Pendidikan Raya No. 33, Kota Cabang',
            'phone' => '(024) 555-0133',
            'email' => 'humas@kampuscabang.ac.id',
            'hours' => 'Senin–Jumat 08.00–16.00 WIB',
            'founded' => 2008,
            'accreditation' => 'Unggul (BAN-PT)',
            'hero_image' => 'images/hero_kampus.jpg',
            'summary' => 'Berlokasi di Jl. Pendidikan Raya No. 33, Kota Cabang, melayani pendidikan vokasi dan sarjana terakreditasi.',
            'history' => [
                'Kampus Cabang didirikan sebagai perpanjangan strategis institusi pendidikan tinggi induk untuk memperluas akses pembelajaran berkualitas di wilayah regional. Sejak awal berdirinya, kampus ini berfokus pada integrasi kurikulum akademik dengan kebutuhan industri, riset terapan, dan pengabdian kepada masyarakat.',
                'Didukung oleh 12 program studi terakreditasi, laboratorium terpadu, serta kemitraan aktif dengan dunia usaha dan pemerintah daerah, Kampus Cabang terus mencetak lulusan yang adaptif, berintegritas, dan siap berkarya di tingkat nasional maupun global.',
            ],
            'vision_label' => 'Visi Institusi 2030',
            'vision' => 'Menjadi kampus cabang unggulan di bidang pendidikan terapan, riset inovatif, dan pengabdian masyarakat yang berdaya saing nasional.',
            'vision_note' => 'Berlandaskan integritas akademik, kolaborasi industri, dan tata kelola perguruan tinggi yang transparan.',
            'missions' => [
                [
                    'icon' => 'menu_book',
                    'title' => 'Pendidikan Berkualitas',
                    'description' => 'Menyelenggarakan pembelajaran adaptif berbasis teknologi dan praktik industri di seluruh program studi.',
                ],
                [
                    'icon' => 'science',
                    'title' => 'Riset & Inovasi Terapan',
                    'description' => 'Mendorong penelitian dosen dan mahasiswa yang memberi solusi nyata bagi sektor industri dan masyarakat.',
                ],
                [
                    'icon' => 'handshake',
                    'title' => 'Kemitraan & Pengabdian',
                    'description' => 'Memperluas jejaring kerja sama dengan dunia usaha, lembaga riset, dan pemerintah daerah.',
                ],
                [
                    'icon' => 'verified_user',
                    'title' => 'Tata Kelola Profesional',
                    'description' => 'Mewujudkan layanan administrasi akademik yang akuntabel, responsif, dan ramah bagi seluruh sivitas.',
                ],
            ],
            'leaders' => [
                [
                    'name' => 'Dr. Hendra Wijaya, M.Kom.',
                    'role' => 'Direktur Kampus Cabang',
                    'description' => 'Memimpin pengembangan kebijakan akademik, penguatan mutu riset terapan, serta tata kelola kelembagaan Kampus Cabang.',
                    'image' => 'images/sambutan_direktur.jpg',
                    'featured' => true,
                    'is_placeholder' => false,
                ],
                [
                    'name' => 'Dr. Ratna Kusuma, M.T.',
                    'role' => 'Wakil Direktur I · Akademik',
                    'description' => 'Pengembangan kurikulum, akreditasi program studi, dan penjaminan mutu pembelajaran.',
                    'image' => null,
                    'featured' => false,
                    'is_placeholder' => false,
                ],
                [
                    'name' => 'Ir. Budi Santoso, M.M.',
                    'role' => 'Wakil Direktur II · Umum',
                    'description' => 'Pengelolaan sarana prasarana, laboratorium terpadu, serta layanan administrasi kampus.',
                    'image' => null,
                    'featured' => false,
                    'is_placeholder' => false,
                ],
                [
                    'name' => 'Drs. Arif Nugroho, M.Si.',
                    'role' => 'Wakil Direktur III · Kemahasiswaan & Kerja Sama',
                    'description' => 'Pembinaan organisasi mahasiswa, program beasiswa, dan kemitraan industri strategis.',
                    'image' => null,
                    'featured' => false,
                    'is_placeholder' => false,
                ],
            ],
        ];
    }

    /**
     * Slide hero. Slide pertama mengikuti hero BerandaDesktop; slide lain memakai dokumentasi kegiatan dari referensi desain.
     *
     * @return array<int, array<string, mixed>>
     */
    private function heroSlides(): array
    {
        return [
            [
                'image' => $this->branch()['hero_image'] ?: 'images/hero_kampus.jpg',
                'alt' => 'Gedung utama Kampus Cabang dengan halaman hijau',
                'badge' => 'Portal Resmi Kampus Cabang · Proyek 33',
                'title' => 'Membangun Generasi Unggul Melalui Pendidikan Tinggi Berkualitas',
                'description' => 'Kampus Cabang menghadirkan pembelajaran berbasis riset terapan, dosen berpengalaman, serta fasilitas modern untuk mahasiswa, dosen, staf, dan masyarakat umum.',
                'primary' => [
                    'label' => 'Profil Kampus Cabang',
                    'url' => route('profil'),
                ],
                'secondary' => [
                    'label' => 'Jelajahi Program Studi',
                    'url' => route('program-studi'),
                ],
                'tertiary' => [
                    'label' => 'Galeri Kegiatan',
                    'url' => route('galeri'),
                ],
            ],
            [
                'image' => 'images/galeri_wisuda.jpg',
                'alt' => 'Dokumentasi Wisuda Sarjana dan Diploma Angkatan XVI',
                'badge' => 'Dokumentasi Kampus · Akademik',
                'title' => 'Wisuda Sarjana dan Diploma Angkatan XVI',
                'description' => 'Pengukuhan 340 lulusan program sarjana dan diploma Kampus Cabang dalam rapat senat terbuka yang dihadiri pimpinan universitas serta orang tua wisudawan.',
                'primary' => [
                    'label' => 'Lihat Galeri Kegiatan',
                    'url' => route('galeri'),
                ],
                'secondary' => [
                    'label' => 'Profil Kampus Cabang',
                    'url' => route('profil'),
                ],
                'tertiary' => null,
            ],
            [
                'image' => 'images/berita_riset.jpg',
                'alt' => 'Dokumentasi Pameran Inovasi dan Riset Mahasiswa',
                'badge' => 'Dokumentasi Kampus · Riset & Inovasi',
                'title' => 'Pameran Inovasi dan Riset Mahasiswa',
                'description' => 'Ekspo karya prototipe perangkat lunak, sistem IoT pertanian, dan inovasi energi terbarukan hasil penelitian mahasiswa lintas program studi.',
                'primary' => [
                    'label' => 'Baca Berita Kampus',
                    'url' => route('berita.index'),
                ],
                'secondary' => [
                    'label' => 'Jelajahi Program Studi',
                    'url' => route('program-studi'),
                ],
                'tertiary' => null,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function directorGreeting(): array
    {
        $leaders = collect($this->leaders());
        $featured = $leaders->firstWhere('featured', true) ?? $leaders->first();

        return [
            'name' => ($featured['name'] ?? '') ?: 'Dr. Hendra Wijaya, M.Kom.',
            'role' => ($featured['role'] ?? '') ?: 'Direktur Kampus Cabang',
            'image' => ($featured['image'] ?? null) ?: 'images/sambutan_direktur.jpg',
            'label' => 'Sambutan Pimpinan Kampus',
            'title' => 'Komitmen Nyata untuk Mutu Akademik dan Kemajuan Wilayah',
            'paragraphs' => [
                'Selamat datang di Portal Resmi Kampus Cabang. Kami berkomitmen menghadirkan akses pendidikan tinggi berstandar nasional yang adaptif terhadap perkembangan teknologi, riset terapan, dan kebutuhan masyarakat sekitar.',
                'Melalui portal ini, sivitas akademika dan masyarakat dapat memantau informasi program studi, berita kegiatan, serta pengumuman resmi secara transparan.',
            ],
        ];
    }

    /**
     * Statistik Beranda sesuai referensi desain BerandaDesktop.
     *
     * @return array<int, array{value: string, label: string}>
     */
    private function homeStats(): array
    {
        return [
            ['value' => '12', 'label' => 'Program Studi Terakreditasi'],
            ['value' => '3.420', 'label' => 'Mahasiswa Aktif'],
            ['value' => '98', 'label' => 'Dosen & Tenaga Pengajar'],
            ['value' => '24', 'label' => 'Laboratorium & Ruang Riset'],
        ];
    }

    /**
     * Statistik halaman Profil sesuai referensi desain ProfilKampus.
     *
     * @return array<int, array{value: string, label: string}>
     */
    private function profileStats(): array
    {
        return [
            ['value' => '12', 'label' => 'Program Studi Aktif'],
            ['value' => '4.200+', 'label' => 'Mahasiswa Aktif'],
            ['value' => '180+', 'label' => 'Dosen & Peneliti'],
            ['value' => '94%', 'label' => 'Serapan Lulusan'],
        ];
    }

    /**
     * Pimpinan kampus dari kolom JSON leaders pada cabang utama.
     *
     * @return array<int, array<string, mixed>>
     */
    private function leaders(): array
    {
        $leaders = $this->branch()['leaders'] ?? [];

        if (! is_array($leaders)) {
            return [];
        }

        return collect($leaders)
            ->filter(fn (mixed $leader): bool => is_array($leader))
            ->map(fn (array $leader): array => [
                'name' => (string) ($leader['name'] ?? ''),
                'role' => (string) ($leader['role'] ?? ''),
                'description' => (string) ($leader['description'] ?? ''),
                'image' => $leader['image'] ?? null,
                'featured' => (bool) ($leader['featured'] ?? false),
                'is_placeholder' => (bool) ($leader['is_placeholder'] ?? false),
            ])
            ->values()
            ->all();
    }

    /**
     * Reset memo cabang per aksi. Instance controller dapat dipakai ulang oleh
     * router pada proses yang sama (mis. feature test atau worker panjang),
     * sehingga data cabang harus selalu diambil ulang untuk setiap request.
     */
    private function resetBranchResolution(): void
    {
        $this->branchData = null;
        $this->mainBranch = null;
        $this->mainBranchResolved = false;
    }

    /**
     * Cabang utama untuk profil sekaligus pemilik konten yang tampil di publik.
     */
    private function mainBranch(): ?Branch
    {
        if (! $this->mainBranchResolved) {
            $this->mainBranch = Branch::main();
            $this->mainBranchResolved = true;
        }

        return $this->mainBranch;
    }

    /**
     * Batasi query konten ke cabang utama. Bila cabang belum tersedia, query
     * dibuat tidak mengembalikan data apa pun.
     *
     * @param  Builder<*>  $query
     * @return Builder<*>
     */
    private function scopeToMainBranch(Builder $query): Builder
    {
        $branchId = $this->mainBranch()?->id;

        if ($branchId === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('branch_id', $branchId);
    }

    /**
     * @return Builder<News>
     */
    private function newsQuery(): Builder
    {
        return $this->scopeToMainBranch(News::query())->published()->latestFirst();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function newsItems(?int $limit = null): array
    {
        $query = $this->newsQuery();

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get()
            ->map(fn (News $item): array => $this->newsPayload($item))
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function newsPayload(News $item): array
    {
        return [
            'slug' => $item->slug,
            'title' => $item->title,
            'category' => $item->category,
            'published_at' => $item->published_at->toDateString(),
            'image' => $item->image,
            'image_alt' => $item->image_alt,
            'excerpt' => $item->excerpt,
            'body' => $item->body ?? [],
            'is_sample' => (bool) $item->is_sample,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function announcementItems(?int $limit = null): array
    {
        $query = $this->scopeToMainBranch(Announcement::query())->published()->latestFirst();

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get()
            ->map(fn (Announcement $item): array => [
                'slug' => $item->slug,
                'category' => $item->category,
                'published_at' => $item->published_at->toDateString(),
                'title' => $item->title,
                'excerpt' => $item->excerpt,
                'body' => $item->body ?? [],
                'is_placeholder' => (bool) $item->is_placeholder,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function galleryItems(?int $limit = null): array
    {
        $query = $this->scopeToMainBranch(GalleryItem::query())->published()->ordered();

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get()
            ->map(fn (GalleryItem $item): array => [
                'slug' => $item->slug,
                'category' => $item->category,
                'title' => $item->title,
                'published_at' => $item->event_date->toDateString(),
                'image' => $item->image,
                'image_alt' => $item->image_alt,
                'excerpt' => $item->excerpt,
                'description' => $item->description,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function programItems(?int $limit = null): array
    {
        $query = $this->scopeToMainBranch(StudyProgram::query())->published()->ordered();

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get()
            ->map(fn (StudyProgram $item): array => [
                'slug' => $item->slug,
                'name' => $item->name,
                'degree' => $item->degree,
                'accreditation' => $item->accreditation,
                'description' => $item->description,
                'is_placeholder' => (bool) $item->is_placeholder,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function facilityItems(?int $limit = null): array
    {
        $query = $this->scopeToMainBranch(Facility::query())->published()->ordered();

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get()
            ->map(fn (Facility $item): array => [
                'slug' => $item->slug,
                'name' => $item->name,
                'icon' => $item->icon,
                'description' => $item->description,
                'image' => $item->image,
                'image_alt' => $item->image_alt,
                'is_placeholder' => (bool) $item->is_placeholder,
            ])
            ->all();
    }
}
