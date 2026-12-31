<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $facility = $this->route('facility');

        if ($facility instanceof Facility) {
            return (bool) $this->user()?->can('update', $facility);
        }

        return (bool) $this->user()?->can('create', Facility::class);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
        }

        foreach (['is_published', 'is_placeholder', 'remove_image'] as $field) {
            if ($this->has($field)) {
                $this->merge([$field => $this->boolean($field)]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $facility = $this->route('facility');
        $facilityId = $facility instanceof Facility ? $facility->getKey() : null;

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', Rule::unique(Facility::class, 'slug')->ignore($facilityId)],
            'icon' => ['required', 'string', 'max:50', 'regex:/^[a-z0-9_]+$/'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['sometimes', 'boolean'],
            'image_alt' => ['nullable', 'string', 'max:150'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_published' => ['sometimes', 'boolean'],
            'is_placeholder' => ['sometimes', 'boolean'],
        ];
    }
}
