<?php

namespace App\Http\Requests\Admin;

use App\Models\GalleryItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GalleryItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $galleryItem = $this->route('galleryItem');

        if ($galleryItem instanceof GalleryItem) {
            return (bool) $this->user()?->can('update', $galleryItem);
        }

        return (bool) $this->user()?->can('create', GalleryItem::class);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
        }

        if ($this->has('is_published')) {
            $this->merge(['is_published' => $this->boolean('is_published')]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $galleryItem = $this->route('galleryItem');
        $galleryItemId = $galleryItem instanceof GalleryItem ? $galleryItem->getKey() : null;

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', Rule::unique(GalleryItem::class, 'slug')->ignore($galleryItemId)],
            'category' => ['required', 'string', Rule::in(config('portal.gallery_categories'))],
            'event_date' => ['required', 'date'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => [$galleryItemId ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:150'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
