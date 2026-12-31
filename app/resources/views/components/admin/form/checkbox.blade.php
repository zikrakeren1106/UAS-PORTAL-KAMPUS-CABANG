@props(['label', 'name', 'checked' => false, 'help' => null])

@php
    $id = $attributes->get('id') ?? 'field-'.\Illuminate\Support\Str::slug(str_replace(['[', ']', '_'], '-', $name));
    $isChecked = filter_var(old($name, $checked), FILTER_VALIDATE_BOOLEAN);
@endphp

<div class="flex flex-col gap-1">
    <input type="hidden" name="{{ $name }}" value="0">
    <label for="{{ $id }}" class="flex cursor-pointer items-start gap-gutter-sm rounded py-1">
        <input
            type="checkbox"
            id="{{ $id }}"
            name="{{ $name }}"
            value="1"
            @checked($isChecked)
            {{ $attributes->except(['id'])->merge(['class' => 'mt-0.5 h-4 w-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary/30']) }}
        >
        <span class="flex flex-col gap-0.5">
            <span class="font-label text-label-md text-light-on-surface">{{ $label }}</span>
            @if ($help)
                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $help }}</span>
            @endif
        </span>
    </label>
    @error($name)
        <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
