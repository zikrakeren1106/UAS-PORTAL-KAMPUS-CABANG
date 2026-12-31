<?php

namespace App\Http\Requests\Admin;

use App\Models\Announcement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        $announcement = $this->route('announcement');

        if ($announcement instanceof Announcement) {
            return (bool) $this->user()?->can('update', $announcement);
        }

        return (bool) $this->user()?->can('create', Announcement::class);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
        }

        if (is_array($this->input('body'))) {
            $this->merge([
                'body' => collect($this->input('body'))
                    ->filter(fn (mixed $paragraph): bool => is_string($paragraph) && trim($paragraph) !== '')
                    ->map(fn (string $paragraph): string => trim($paragraph))
                    ->values()
                    ->all(),
            ]);
        }

        foreach (['is_published', 'is_placeholder'] as $field) {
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
        $announcement = $this->route('announcement');
        $announcementId = $announcement instanceof Announcement ? $announcement->getKey() : null;

        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:150', Rule::unique(Announcement::class, 'slug')->ignore($announcementId)],
            'category' => ['required', 'string', Rule::in(config('portal.announcement_categories'))],
            'excerpt' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'array', 'min:1'],
            'body.*' => ['required', 'string', 'max:5000'],
            'published_at' => ['required', 'date'],
            'is_published' => ['sometimes', 'boolean'],
            'is_placeholder' => ['sometimes', 'boolean'],
        ];
    }
}
