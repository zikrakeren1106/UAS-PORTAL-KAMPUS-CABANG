@props(['branch'])

<section id="visi-misi" class="scroll-mt-24 py-section-sm lg:py-section bg-light-surface border-b border-light-outline-variant">
    <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
        <div class="flex flex-col gap-gutter-xs max-w-2xl">
            <span class="font-label text-label-md uppercase tracking-wider text-light-primary">Arah Strategis</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Visi dan Misi Kampus Cabang</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-stretch">
            <div class="lg:col-span-5 bg-light-primary text-light-on-primary rounded-md p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-md">
                    <div class="inline-flex items-center gap-gutter-sm self-start px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                        <span class="font-label text-label-md">{{ $branch['vision_label'] }}</span>
                    </div>
                    <p class="font-display text-headline-md text-light-on-primary text-pretty">
                        &ldquo;{{ $branch['vision'] }}&rdquo;
                    </p>
                </div>
                <p class="font-body text-body-md text-light-on-primary-container text-pretty">{{ $branch['vision_note'] }}</p>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                @foreach ($branch['missions'] as $mission)
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="w-10 h-10 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $mission['icon'] }}</span>
                        </div>
                        <h3 class="font-title text-title-md text-light-on-surface">{{ $mission['title'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $mission['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
