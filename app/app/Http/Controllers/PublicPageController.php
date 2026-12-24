<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\LengthAwarePaginator;

class PublicPageController extends Controller
{
    public function home(): \Illuminate\View\View
    {
        $news = collect($this->newsItems())->sortByDesc('published_at')->values();
        $gallery = collect($this->galleryItems())->sortByDesc('published_at')->values();

        return view('pages.home', [
            'branch' => $this->branch(),
            'heroSlides' => $this->heroSlides(),
            'directorGreeting' => $this->directorGreeting(),
            'stats' => $this->homeStats(),
            'news' => $news->take(2)->all(),
            'announcements' => array_slice($this->announcements(), 0, 3),
            'gallery' => $gallery->take(3)->all(),
            'programs' => array_slice($this->programItems(), 0, 4),
            'facilities' => array_slice($this->facilityItems(), 0, 4),
        ]);
    }

    public function profile(): \Illuminate\View\View
    {
        return view('pages.profile', [
            'branch' => $this->branch(),
            'stats' => $this->profileStats(),
            'leaders' => $this->leaders(),
        ]);
    }

    public function programs(): \Illuminate\View\View
    {
        $programs = $this->programItems();

        return view('pages.programs', [
            'branch' => $this->branch(),
            'programs' => $programs,
            'totalPrograms' => count($programs),
            'samplePrograms' => collect($programs)->where('is_placeholder', true)->count(),
        ]);
    }

    public function facilities(): \Illuminate\View\View
    {
        $facilities = $this->facilityItems();

        return view('pages.facilities', [
            'branch' => $this->branch(),
            'facilities' => $facilities,
            'totalFacilities' => count($facilities),
            'sampleFacilities' => collect($facilities)->where('is_placeholder', true)->count(),
        ]);
    }

    public function gallery(): \Illuminate\View\View
    {
        return view('pages.gallery', [
            'branch' => $this->branch(),
            'gallery' => collect($this->galleryItems())->sortByDesc('published_at')->values()->all(),
            'categories' => ['Semua', 'Akademik', 'Riset & Inovasi', 'Kemahasiswaan'],
        ]);
    }

    public function news(): \Illuminate\View\View
    {
        $allNews = collect($this->newsItems())->sortByDesc('published_at')->values();
        $perPage = 4;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $allNews->forPage($currentPage, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $currentItems,
            $allNews->count(),
            $perPage,
            $currentPage,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'pageName' => 'page',
            ]
        );

        return view('pages.news.index', [
            'branch' => $this->branch(),
            'news' => $paginator,
            'announcements' => $this->announcements(),
        ]);
    }

    public function newsShow(string $slug): \Illuminate\View\View
    {
        $allNews = collect($this->newsItems());
        $news = $allNews->firstWhere('slug', $slug);

        if (! $news) {
            abort(404);
        }

        $related = $allNews
            ->where('slug', '!=', $slug)
            ->sortByDesc('published_at')
            ->take(3)
            ->values()
            ->all();

        return view('pages.news.show', [
            'branch' => $this->branch(),
            'news' => $news,
            'related' => $related,
        ]);
    }

    /**
     * Profil kampus. Nilai identitas, visi, misi, dan kontak mengikuti referensi desain.
     *
     * @return array<string, mixed>
     */
    private function branch(): array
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
                'image' => 'images/hero_kampus.jpg',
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
        return [
            'name' => 'Dr. Hendra Wijaya, M.Kom.',
            'role' => 'Direktur Kampus Cabang',
            'image' => 'images/sambutan_direktur.jpg',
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
     * @return array<int, array<string, mixed>>
     */
    private function leaders(): array
    {
        return [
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
        ];
    }

    /**
     * Empat program pertama mengikuti referensi desain; delapan program bertanda
     * is_placeholder adalah data contoh yang ditandai "Contoh" pada tampilan.
     *
     * @return array<int, array<string, mixed>>
     */
    private function programItems(): array
    {
        return [
            [
                'slug' => 'teknik-informatika',
                'name' => 'Teknik Informatika',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Rekayasa perangkat lunak, kecerdasan buatan, dan arsitektur sistem terdistribusi.',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'sistem-informasi',
                'name' => 'Sistem Informasi',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Analisis proses bisnis, tata kelola teknologi informasi, dan analitik data organisasi.',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'manajemen',
                'name' => 'Manajemen',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Pengembangan kewirausahaan, manajemen operasional, dan strategi bisnis berkelanjutan.',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'teknik-elektronika',
                'name' => 'Teknik Elektronika',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'description' => 'Otomasi industri, instrumentasi kendali, dan pemeliharaan sistem kelistrikan terapan.',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'contoh-akuntansi',
                'name' => 'Akuntansi',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: pelaporan keuangan, audit, dan akuntansi manajemen.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-teknik-sipil',
                'name' => 'Teknik Sipil',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: struktur bangunan, transportasi, dan manajemen konstruksi.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-ilmu-komunikasi',
                'name' => 'Ilmu Komunikasi',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: komunikasi organisasi, media digital, dan hubungan masyarakat.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-desain-komunikasi-visual',
                'name' => 'Desain Komunikasi Visual',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: desain grafis, ilustrasi, dan komunikasi visual digital.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-administrasi-publik',
                'name' => 'Administrasi Publik',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: kebijakan publik, tata kelola pemerintahan, dan pelayanan publik.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-administrasi-bisnis',
                'name' => 'Administrasi Bisnis',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: administrasi perkantoran, pemasaran, dan operasional bisnis.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-teknik-mesin',
                'name' => 'Teknik Mesin',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: gambar teknik, proses manufaktur, dan perawatan mesin industri.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-komputerisasi-akuntansi',
                'name' => 'Komputerisasi Akuntansi',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: sistem informasi akuntansi dan pengolahan data keuangan.',
                'is_placeholder' => true,
            ],
        ];
    }

    /**
     * Empat fasilitas pertama mengikuti referensi desain; dua fasilitas terakhir
     * bertanda is_placeholder adalah data contoh.
     *
     * @return array<int, array<string, mixed>>
     */
    private function facilityItems(): array
    {
        return [
            [
                'slug' => 'laboratorium-terpadu',
                'name' => 'Laboratorium Terpadu',
                'icon' => 'computer',
                'description' => 'Komputasi, jaringan, dan elektronika industri.',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Laboratorium komputer dan teknik modern di Kampus Cabang',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'perpustakaan-digital',
                'name' => 'Perpustakaan Digital',
                'icon' => 'local_library',
                'description' => 'Akses jurnal ilmiah dan ruang baca tenang.',
                'image' => 'images/berita_riset.jpg',
                'image_alt' => 'Suasana belajar dan diskusi mahasiswa di perpustakaan kampus',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'auditorium-utama',
                'name' => 'Auditorium Utama',
                'icon' => 'stadium',
                'description' => 'Kapasitas 600 kursi untuk seminar dan wisuda.',
                'image' => 'images/berita_seminar.jpg',
                'image_alt' => 'Kegiatan seminar di Auditorium Utama Kampus Cabang',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'klinik-layanan-konseling',
                'name' => 'Klinik & Layanan Konseling',
                'icon' => 'medical_services',
                'description' => 'Layanan kesehatan sivitas akademika.',
                'image' => null,
                'image_alt' => null,
                'is_placeholder' => false,
            ],
            [
                'slug' => 'contoh-ruang-diskusi-kolaboratif',
                'name' => 'Ruang Diskusi Kolaboratif',
                'icon' => 'groups',
                'description' => 'Data contoh fasilitas: ruang diskusi kelompok dan belajar bersama mahasiswa.',
                'image' => 'images/berita_riset.jpg',
                'image_alt' => 'Data contoh suasana diskusi kelompok mahasiswa',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-lapangan-olahraga',
                'name' => 'Lapangan Olahraga Terpadu',
                'icon' => 'sports_soccer',
                'description' => 'Data contoh fasilitas: lapangan untuk kegiatan olahraga dan seni mahasiswa.',
                'image' => 'images/galeri_olahraga.jpg',
                'image_alt' => 'Data contoh kegiatan olahraga mahasiswa di lapangan kampus',
                'is_placeholder' => true,
            ],
        ];
    }

    /**
     * Tiga pengumuman pertama mengikuti referensi BerandaDesktop. Dua pengumuman
     * terakhir adalah data contoh bertanda "Contoh".
     *
     * @return array<int, array<string, mixed>>
     */
    private function announcements(): array
    {
        return [
            [
                'slug' => 'jadwal-registrasi-ulang-krs-semester-genap-2026-2027',
                'category' => 'Akademik',
                'published_at' => '2026-12-20',
                'title' => 'Jadwal Registrasi Ulang & Pengisian KRS Semester Genap 2026/2027',
                'excerpt' => 'Berlaku bagi seluruh mahasiswa aktif program sarjana dan diploma mulai 4 Januari 2027.',
                'body' => [
                    'Berlaku bagi seluruh mahasiswa aktif program sarjana dan diploma mulai 4 Januari 2027.',
                    'Mahasiswa diimbau menyiapkan dokumen administrasi dan memantau kanal informasi resmi kampus untuk petunjuk teknis pengisian KRS.',
                ],
                'is_placeholder' => false,
            ],
            [
                'slug' => 'pembukaan-pendaftaran-beasiswa-prestasi-akademik-semester-genap',
                'category' => 'Beasiswa',
                'published_at' => '2026-12-16',
                'title' => 'Pembukaan Pendaftaran Beasiswa Prestasi Akademik Semester Genap',
                'excerpt' => 'Berkas pengajuan diterima melalui bagian kemahasiswaan paling lambat 15 Januari 2027.',
                'body' => [
                    'Berkas pengajuan diterima melalui bagian kemahasiswaan paling lambat 15 Januari 2027.',
                    'Informasi persyaratan lengkap akan disampaikan melalui kanal resmi kampus.',
                ],
                'is_placeholder' => false,
            ],
            [
                'slug' => 'penyesuaian-jam-layanan-perpustakaan-libur-akhir-tahun',
                'category' => 'Kampus',
                'published_at' => '2026-12-11',
                'title' => 'Penyesuaian Jam Layanan Perpustakaan Selama Libur Akhir Tahun',
                'excerpt' => 'Layanan peminjaman fisik tutup sementara pada 25 Desember 2026 hingga 1 Januari 2027.',
                'body' => [
                    'Layanan peminjaman fisik tutup sementara pada 25 Desember 2026 hingga 1 Januari 2027.',
                    'Informasi lebih lanjut mengenai layanan perpustakaan dapat ditanyakan ke layanan humas kampus.',
                ],
                'is_placeholder' => false,
            ],
            [
                'slug' => 'contoh-layanan-administrasi-akademik-masa-ujian-akhir',
                'category' => 'Kampus',
                'published_at' => '2026-12-08',
                'title' => '[Contoh] Layanan Administrasi Akademik Selama Masa Ujian Akhir Semester',
                'excerpt' => 'Data contoh (placeholder) untuk menggambarkan tampilan pengumuman layanan administrasi akademik.',
                'body' => [
                    'Data contoh (placeholder) untuk menggambarkan tampilan pengumuman layanan administrasi akademik.',
                    'Konten ini bukan pengumuman resmi dan akan digantikan dengan informasi sebenarnya pada tahap pengembangan backend.',
                ],
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-jadwal-kegiatan-pembekalan-alumni',
                'category' => 'Kemahasiswaan',
                'published_at' => '2026-12-02',
                'title' => '[Contoh] Jadwal Kegiatan Pembekalan Alumni',
                'excerpt' => 'Data contoh (placeholder) untuk menggambarkan tampilan pengumuman kegiatan kemahasiswaan.',
                'body' => [
                    'Data contoh (placeholder) untuk menggambarkan tampilan pengumuman kegiatan kemahasiswaan.',
                    'Konten ini bukan pengumuman resmi dan akan digantikan dengan informasi sebenarnya pada tahap pengembangan backend.',
                ],
                'is_placeholder' => true,
            ],
        ];
    }

    /**
     * Enam berita pertama mengikuti konten yang tersedia pada layar referensi desain.
     * Berita bertanda is_sample memakai judul contoh dan ditandai "Contoh" pada tampilan.
     * Seluruh isi lengkap berita masih berupa placeholder.
     *
     * @return array<int, array<string, mixed>>
     */
    private function newsItems(): array
    {
        $placeholderParagraph = 'Isi lengkap berita ini belum tersedia pada dokumen PRD maupun referensi desain. Paragraf ini merupakan placeholder yang akan digantikan dengan isi berita resmi melalui halaman admin pada tahap pengembangan backend.';

        return [
            [
                'slug' => 'seminar-nasional-teknologi-terapan-2026',
                'title' => 'Seminar Nasional Teknologi Terapan dan Transformasi Industri Daerah',
                'category' => 'Akademik',
                'published_at' => '2026-12-18',
                'image' => 'images/berita_seminar.jpg',
                'image_alt' => 'Peserta seminar nasional di auditorium kampus',
                'excerpt' => 'Menghadirkan pembicara dari kalangan akademisi dan praktisi industri untuk membahas inovasi digital di sektor publik.',
                'body' => [
                    'Menghadirkan pembicara dari kalangan akademisi dan praktisi industri untuk membahas inovasi digital di sektor publik.',
                    $placeholderParagraph,
                    'Sementara itu, ringkasan di atas dapat digunakan sebagai gambaran tampilan halaman detail berita.',
                ],
                'is_sample' => false,
                'is_placeholder' => true,
            ],
            [
                'slug' => 'tim-riset-mahasiswa-raih-hibah-inovasi-nasional',
                'title' => 'Tim Riset Mahasiswa Kampus Cabang Raih Hibah Inovasi Nasional',
                'category' => 'Kemahasiswaan',
                'published_at' => '2026-12-14',
                'image' => 'images/berita_riset.jpg',
                'image_alt' => 'Mahasiswa berdiskusi di perpustakaan kampus',
                'excerpt' => 'Tiga tim peneliti muda berhasil lolos pendanaan riset terapan bidang energi bersih dan sistem informasi desa.',
                'body' => [
                    'Tiga tim peneliti muda berhasil lolos pendanaan riset terapan bidang energi bersih dan sistem informasi desa.',
                    $placeholderParagraph,
                    'Sementara itu, ringkasan di atas dapat digunakan sebagai gambaran tampilan halaman detail berita.',
                ],
                'is_sample' => false,
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-kunjungan-industri-mahasiswa-teknik-elektronika',
                'title' => '[Contoh] Kunjungan Industri Mahasiswa Teknik Elektronika',
                'category' => 'Kegiatan',
                'published_at' => '2026-12-10',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Kegiatan praktikum di laboratorium kampus',
                'excerpt' => 'Data contoh berita untuk menggambarkan kunjungan lapangan ke fasilitas otomasi manufaktur.',
                'body' => [
                    'Data contoh (placeholder) berita kunjungan industri. Konten ini bukan berita resmi kampus.',
                    $placeholderParagraph,
                    'Sementara itu, ringkasan di atas dapat digunakan sebagai gambaran tampilan halaman detail berita.',
                ],
                'is_sample' => true,
                'is_placeholder' => true,
            ],
            [
                'slug' => 'wisuda-sarjana-dan-diploma-angkatan-xvi',
                'title' => 'Wisuda Sarjana dan Diploma Angkatan XVI',
                'category' => 'Akademik',
                'published_at' => '2026-12-05',
                'image' => 'images/galeri_wisuda.jpg',
                'image_alt' => 'Prosesi wisuda sarjana dan diploma Kampus Cabang',
                'excerpt' => 'Pengukuhan 340 lulusan program sarjana dan diploma Kampus Cabang dalam rapat senat terbuka yang dihadiri pimpinan universitas serta orang tua wisudawan.',
                'body' => [
                    'Pengukuhan 340 lulusan program sarjana dan diploma Kampus Cabang dalam rapat senat terbuka yang dihadiri pimpinan universitas serta orang tua wisudawan.',
                    $placeholderParagraph,
                    'Sementara itu, ringkasan di atas dapat digunakan sebagai gambaran tampilan halaman detail berita.',
                ],
                'is_sample' => false,
                'is_placeholder' => true,
            ],
            [
                'slug' => 'pameran-inovasi-dan-riset-mahasiswa',
                'title' => 'Pameran Inovasi dan Riset Mahasiswa',
                'category' => 'Riset & Inovasi',
                'published_at' => '2026-11-28',
                'image' => 'images/berita_riset.jpg',
                'image_alt' => 'Pameran inovasi dan riset mahasiswa',
                'excerpt' => 'Ekspo karya prototipe perangkat lunak, sistem IoT pertanian, dan inovasi energi terbarukan hasil penelitian mahasiswa lintas program studi.',
                'body' => [
                    'Ekspo karya prototipe perangkat lunak, sistem IoT pertanian, dan inovasi energi terbarukan hasil penelitian mahasiswa lintas program studi.',
                    $placeholderParagraph,
                    'Sementara itu, ringkasan di atas dapat digunakan sebagai gambaran tampilan halaman detail berita.',
                ],
                'is_sample' => false,
                'is_placeholder' => true,
            ],
            [
                'slug' => 'pekan-olahraga-dan-seni-mahasiswa',
                'title' => 'Pekan Olahraga dan Seni Mahasiswa',
                'category' => 'Kemahasiswaan',
                'published_at' => '2026-11-15',
                'image' => 'images/galeri_olahraga.jpg',
                'image_alt' => 'Kegiatan pekan olahraga dan seni mahasiswa',
                'excerpt' => 'Ajang sportivitas, kreativitas seni, dan kolaborasi antar himpunan mahasiswa.',
                'body' => [
                    'Kompetisi olahraga, bazar organisasi kemahasiswaan, dan pentas seni antar himpunan program studi di lapangan utama kampus.',
                    $placeholderParagraph,
                    'Sementara itu, ringkasan di atas dapat digunakan sebagai gambaran tampilan halaman detail berita.',
                ],
                'is_sample' => false,
                'is_placeholder' => true,
            ],
            [
                'slug' => 'praktikum-laboratorium-sistem-terpadu',
                'title' => 'Praktikum Laboratorium Sistem Terpadu',
                'category' => 'Riset & Inovasi',
                'published_at' => '2026-11-02',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Sesi praktikum mahasiswa di Laboratorium Terpadu',
                'excerpt' => 'Kegiatan praktikum komputasi dan otomasi industri mahasiswa semester ganjil.',
                'body' => [
                    'Sesi praktikum mahasiswa Teknik Informatika dan Elektronika menggunakan perangkat otomasi industri di Laboratorium Terpadu.',
                    $placeholderParagraph,
                    'Sementara itu, ringkasan di atas dapat digunakan sebagai gambaran tampilan halaman detail berita.',
                ],
                'is_sample' => false,
                'is_placeholder' => true,
            ],
            [
                'slug' => 'pengenalan-kampus-mahasiswa-baru',
                'title' => 'Pengenalan Kampus Mahasiswa Baru',
                'category' => 'Kemahasiswaan',
                'published_at' => '2026-09-14',
                'image' => 'images/hero_kampus.jpg',
                'image_alt' => 'Kegiatan pengenalan kampus mahasiswa baru di gedung utama',
                'excerpt' => 'Penyambutan mahasiswa baru tahun akademik 2026/2027 di gedung utama.',
                'body' => [
                    'Penyambutan mahasiswa baru angkatan 2026/2027 di halaman gedung utama Kampus Cabang dengan pengenalan layanan akademik dan fasilitas.',
                    $placeholderParagraph,
                    'Sementara itu, ringkasan di atas dapat digunakan sebagai gambaran tampilan halaman detail berita.',
                ],
                'is_sample' => false,
                'is_placeholder' => true,
            ],
        ];
    }

    /**
     * Enam dokumentasi kegiatan sesuai referensi GaleriKegiatan.
     *
     * @return array<int, array<string, mixed>>
     */
    private function galleryItems(): array
    {
        return [
            [
                'slug' => 'seminar-nasional-teknologi-terapan-2026',
                'category' => 'Akademik',
                'title' => 'Seminar Nasional Teknologi Terapan 2026',
                'published_at' => '2026-12-18',
                'image' => 'images/berita_seminar.jpg',
                'image_alt' => 'Seminar Nasional Teknologi Terapan 2026',
                'excerpt' => 'Forum ilmiah tahunan bersama praktisi industri dan dosen di Auditorium Utama.',
                'description' => 'Forum ilmiah tahunan yang menghadirkan pembicara industri dan akademisi membahas transformasi digital serta kecerdasan buatan terapan di Auditorium Utama.',
            ],
            [
                'slug' => 'wisuda-sarjana-dan-diploma-angkatan-xvi',
                'category' => 'Akademik',
                'title' => 'Wisuda Sarjana dan Diploma Angkatan XVI',
                'published_at' => '2026-12-05',
                'image' => 'images/galeri_wisuda.jpg',
                'image_alt' => 'Wisuda Sarjana dan Diploma Angkatan XVI',
                'excerpt' => 'Pengukuhan 340 lulusan terbaik Kampus Cabang dalam rapat senat terbuka.',
                'description' => 'Pengukuhan 340 lulusan program sarjana dan diploma Kampus Cabang dalam rapat senat terbuka yang dihadiri pimpinan universitas serta orang tua wisudawan.',
            ],
            [
                'slug' => 'pameran-inovasi-dan-riset-mahasiswa',
                'category' => 'Riset & Inovasi',
                'title' => 'Pameran Inovasi dan Riset Mahasiswa',
                'published_at' => '2026-11-28',
                'image' => 'images/berita_riset.jpg',
                'image_alt' => 'Pameran Inovasi dan Riset Mahasiswa',
                'excerpt' => 'Pameran prototipe teknologi tepat guna dan hasil riset terapan mahasiswa.',
                'description' => 'Ekspo karya prototipe perangkat lunak, sistem IoT pertanian, dan inovasi energi terbarukan hasil penelitian mahasiswa lintas program studi.',
            ],
            [
                'slug' => 'pekan-olahraga-dan-seni-mahasiswa',
                'category' => 'Kemahasiswaan',
                'title' => 'Pekan Olahraga dan Seni Mahasiswa',
                'published_at' => '2026-11-15',
                'image' => 'images/galeri_olahraga.jpg',
                'image_alt' => 'Pekan Olahraga dan Seni Mahasiswa',
                'excerpt' => 'Ajang sportivitas, kreativitas seni, dan kolaborasi antar himpunan mahasiswa.',
                'description' => 'Kompetisi olahraga, bazar organisasi kemahasiswaan, dan pentas seni antar himpunan program studi di lapangan utama kampus.',
            ],
            [
                'slug' => 'praktikum-laboratorium-sistem-terpadu',
                'category' => 'Riset & Inovasi',
                'title' => 'Praktikum Laboratorium Sistem Terpadu',
                'published_at' => '2026-11-02',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Praktikum Laboratorium Sistem Terpadu',
                'excerpt' => 'Kegiatan praktikum komputasi dan otomasi industri mahasiswa semester ganjil.',
                'description' => 'Sesi praktikum mahasiswa Teknik Informatika dan Elektronika menggunakan perangkat otomasi industri di Laboratorium Terpadu.',
            ],
            [
                'slug' => 'pengenalan-kampus-mahasiswa-baru',
                'category' => 'Kemahasiswaan',
                'title' => 'Pengenalan Kampus Mahasiswa Baru',
                'published_at' => '2026-09-14',
                'image' => 'images/hero_kampus.jpg',
                'image_alt' => 'Pengenalan Kampus Mahasiswa Baru',
                'excerpt' => 'Penyambutan mahasiswa baru tahun akademik 2026/2027 di gedung utama.',
                'description' => 'Penyambutan mahasiswa baru angkatan 2026/2027 di halaman gedung utama Kampus Cabang dengan pengenalan layanan akademik dan fasilitas.',
            ],
        ];
    }
}
