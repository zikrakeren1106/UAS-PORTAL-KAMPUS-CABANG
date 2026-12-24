@props(['title' => 'Informasi Data Contoh'])

<div {{ $attributes->merge(['class' => 'flex items-start gap-gutter-sm rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm']) }} role="note">
    <span class="material-symbols-outlined text-[20px] text-light-primary shrink-0" aria-hidden="true">info</span>
    <div class="flex flex-col gap-gutter-xs">
        <p class="font-label text-label-md text-light-on-surface">{{ $title }}</p>
        <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $slot }}</p>
    </div>
</div>
