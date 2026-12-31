<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        $program = $this->route('program');

        if ($program instanceof StudyProgram) {
            return (bool) $this->user()?->can('update', $program);
        }

        return (bool) $this->user()?->can('create', StudyProgram::class);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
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
        $program = $this->route('program');
        $programId = $program instanceof StudyProgram ? $program->getKey() : null;

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', Rule::unique(StudyProgram::class, 'slug')->ignore($programId)],
            'degree' => ['required', 'string', Rule::in(config('portal.degrees'))],
            'accreditation' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_published' => ['sometimes', 'boolean'],
            'is_placeholder' => ['sometimes', 'boolean'],
        ];
    }
}
