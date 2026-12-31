@props(['label', 'name', 'options' => [], 'value' => '', 'required' => false, 'help' => null, 'placeholder' => null])

@php
    $id = $attributes->get('id') ?? 'field-'.\Illuminate\Support\Str::slug(str_replace(['[', ']', '_'], '-', $name));
    $selectedValue = old($name, $value);
    $hasError = $errors->has($name);
    $inputClasses = 'w-full rounded border bg-light-surface-container-lowest px-gutter-sm py-2 font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/20 '
        .($hasError ? 'border-red-400 focus:border-red-600' : 'border-light-outline-variant focus:border-light-primary');
@endphp

<div class="flex flex-col gap-1.5">
    <label for="{{ $id }}" class="font-label text-label-md text-light-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-red-700" aria-hidden="true">*</span>
        @endif
    </label>
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($required) required @endif
        @if ($help) aria-describedby="{{ $id }}-help" @endif
        @error($name) aria-invalid="true" @enderror
        {{ $attributes->except(['id'])->merge(['class' => $inputClasses]) }}
    >
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $selectedValue === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if ($help)
        <p id="{{ $id }}-help" class="font-body text-body-sm text-light-on-surface-variant">{{ $help }}</p>
    @endif
    @error($name)
        <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
