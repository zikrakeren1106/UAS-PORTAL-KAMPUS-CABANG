@props(['branch'])

@php
    $navigationLinks = [
        ['label' => 'Beranda', 'url' => route('beranda')],
        ['label' => 'Profil Kampus Cabang', 'url' => route('profil')],
        ['label' => 'Visi dan Misi', 'url' => route('profil') . '#visi-misi'],
        ['label' => 'Program Studi', 'url' => route('program-studi')],
    ];

    $informationLinks = [
        ['label' => 'Berita Kampus', 'url' => route('berita.index')],
        ['label' => 'Pengumuman Akademik', 'url' => route('beranda') . '#pengumuman'],
        ['label' => 'Galeri Kegiatan', 'url' => route('galeri')],
        ['label' => 'Fasilitas Kampus', 'url' => route('fasilitas')],
    ];
@endphp

<footer class="bg-light-primary text-light-on-primary border-t border-light-primary-container">
    <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-light-on-primary text-[24px]" aria-hidden="true">account_balance</span>
                <span class="font-headline text-title-lg text-light-on-primary">{{ $branch['portal_name'] }}</span>
            </div>
            <p class="font-body text-body-md text-light-on-primary-container max-w-prose">
                Portal informasi resmi institusi pendidikan tinggi Kampus Cabang untuk layanan informasi akademik, berita kegiatan, dan pengumuman sivitas.
            </p>
            <div class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
                <span class="inline-flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-[16px] shrink-0" aria-hidden="true">location_on</span>
                    <span>{{ $branch['address'] }}</span>
                </span>
                <span class="inline-flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-[16px] shrink-0" aria-hidden="true">call</span>
                    <span>{{ $branch['phone'] }} · {{ $branch['hours'] }}</span>
                </span>
                <span class="inline-flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-[16px] shrink-0" aria-hidden="true">mail</span>
                    <span>{{ $branch['email'] }}</span>
                </span>
            </div>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-sm text-light-on-primary">Navigasi Portal</h3>
            <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-primary-container">
                @foreach ($navigationLinks as $link)
                    <li>
                        <a href="{{ $link['url'] }}" class="hover:text-light-on-primary hover:underline transition-colors duration-state-change">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-sm text-light-on-primary">Informasi &amp; Layanan</h3>
            <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-primary-container">
                @foreach ($informationLinks as $link)
                    <li>
                        <a href="{{ $link['url'] }}" class="hover:text-light-on-primary hover:underline transition-colors duration-state-change">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="border-t border-light-primary-container">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm font-body text-body-sm text-light-on-primary-container">
            <span>&copy; 2026 {{ $branch['portal_name'] }} · Proyek 33. Seluruh hak cipta dilindungi.</span>
            <span>Bahasa Indonesia · Standar Aksesibilitas Akademik</span>
        </div>
    </div>
</footer>
