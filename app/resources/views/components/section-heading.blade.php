@props(['label', 'title', 'description' => null, 'actionLabel' => null, 'actionUrl' => null, 'bordered' => false])

<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md {{ $bordered ? 'border-b border-light-outline-variant pb-gutter-md' : '' }}">
    <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-primary">{{ $label }}</span>
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">{{ $title }}</h2>
        @if ($description)
            <p class="font-body text-body-md text-light-on-surface-variant max-w-prose text-pretty">{{ $description }}</p>
        @endif
    </div>

    @if ($actionLabel && $actionUrl)
        <a
            href="{{ $actionUrl }}"
            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 rounded-sm"
        >
            <span>{{ $actionLabel }}</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
    @endif
</div>
