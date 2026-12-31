@props(['icon' => 'inbox', 'title', 'description'])

<div class="flex flex-col items-center gap-gutter-sm px-gutter-lg py-section-sm text-center">
    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-light-surface-container-low text-light-on-surface-variant" aria-hidden="true">
        <span class="material-symbols-outlined" style="font-size: 24px;">{{ $icon }}</span>
    </span>
    <p class="font-title text-title-md text-light-on-surface">{{ $title }}</p>
    <p class="max-w-md font-body text-body-sm text-light-on-surface-variant">{{ $description }}</p>
</div>
