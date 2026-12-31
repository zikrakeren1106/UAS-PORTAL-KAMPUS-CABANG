<?php

namespace App\Http\Requests\Admin;

use App\Models\News;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $news = $this->route('news');

        if ($news instanceof News) {
            return (bool) $this->user()?->can('update', $news);
        }

        return (bool) $this->user()?->can('create', News::class);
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

        foreach (['is_published', 'is_sample'] as $field) {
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
        $news = $this->route('news');
        $newsId = $news instanceof News ? $news->getKey() : null;

        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:150', Rule::unique(News::class, 'slug')->ignore($newsId)],
            'category' => ['required', 'string', Rule::in(config('portal.news_categories'))],
            'excerpt' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'array', 'min:1'],
            'body.*' => ['required', 'string', 'max:5000'],
            'image' => [$newsId ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:150'],
            'published_at' => ['required', 'date'],
            'is_published' => ['sometimes', 'boolean'],
            'is_sample' => ['sometimes', 'boolean'],
        ];
    }
}
