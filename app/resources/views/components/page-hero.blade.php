@props(['title', 'description' => null, 'breadcrumb' => [], 'image' => null, 'imageAlt' => ''])

<section class="relative bg-light-primary text-light-on-primary overflow-hidden">
    @if ($image)
        <img src="{{ content_image_url($image) }}" alt="{{ $imageAlt }}" class="absolute inset-0 w-full h-full object-cover opacity-25">
    @endif

    <div class="relative z-10 max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-section-sm lg:py-section flex flex-col gap-gutter-md">
        @if (count($breadcrumb) > 0)
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-gutter-xs font-label text-label-md text-light-on-primary-container">
                    @foreach ($breadcrumb as $crumb)
                        <li class="inline-flex items-center gap-gutter-xs">
                            @if (! empty($crumb['url']) && ! $loop->last)
                                <a href="{{ $crumb['url'] }}" class="hover:text-light-on-primary hover:underline">{{ $crumb['label'] }}</a>
                            @else
                                <span class="text-light-on-primary" @if ($loop->last) aria-current="page" @endif>{{ $crumb['label'] }}</span>
                            @endif
                            @if (! $loop->last)
                                <span aria-hidden="true">/</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance max-w-3xl">{{ $title }}</h1>

        @if ($description)
            <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container max-w-2xl text-pretty">{{ $description }}</p>
        @endif
    </div>
</section>
