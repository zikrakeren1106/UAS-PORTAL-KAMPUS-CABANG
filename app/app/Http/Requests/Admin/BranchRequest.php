<?php

namespace App\Http\Requests\Admin;

use App\Models\Branch;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BranchRequest extends FormRequest
{
    public function authorize(): bool
    {
        $branch = $this->route('branch');

        if ($branch instanceof Branch) {
            return (bool) $this->user()?->can('update', $branch);
        }

        return (bool) $this->user()?->can('create', Branch::class);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
        }

        if ($this->has('remove_hero_image')) {
            $this->merge(['remove_hero_image' => $this->boolean('remove_hero_image')]);
        }

        if (($this->has('history_present') && $this->boolean('history_present')) || $this->has('history')) {
            $history = $this->input('history', []);
            $this->merge(['history' => $this->cleanStrings(is_array($history) ? $history : [])]);
        }

        if (($this->has('missions_present') && $this->boolean('missions_present')) || $this->has('missions')) {
            $missions = $this->input('missions', []);
            $this->merge(['missions' => $this->cleanMissions(is_array($missions) ? $missions : [])]);
        }

        $leaderFiles = $this->file('leaders', []);
        $hasLeaders = $this->has('leaders')
            || ($this->has('leaders_present') && $this->boolean('leaders_present'))
            || (is_array($leaderFiles) && $leaderFiles !== []);

        if ($hasLeaders) {
            $leaders = $this->input('leaders', []);
            $this->merge([
                'leaders' => $this->cleanLeaders(
                    is_array($leaders) ? $leaders : [],
                    is_array($leaderFiles) ? $leaderFiles : []
                ),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $branch = $this->route('branch');
        $branchId = $branch instanceof Branch ? $branch->getKey() : null;

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', Rule::unique(Branch::class, 'slug')->ignore($branchId)],
            'short_name' => ['required', 'string', 'max:100'],
            'portal_name' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:255'],
            'address_short' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
            'hours' => ['nullable', 'string', 'max:100'],
            'founded' => ['nullable', 'integer', 'min:1900', 'max:'.(int) now()->year],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_hero_image' => ['sometimes', 'boolean'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'history' => ['nullable', 'array'],
            'history.*' => ['required', 'string', 'max:5000'],
            'vision_label' => ['nullable', 'string', 'max:100'],
            'vision' => ['nullable', 'string', 'max:2000'],
            'vision_note' => ['nullable', 'string', 'max:2000'],
            'missions' => ['nullable', 'array'],
            'missions.*.icon' => ['required', 'string', 'max:50', 'regex:/^[a-z0-9_]+$/'],
            'missions.*.title' => ['required', 'string', 'max:150'],
            'missions.*.description' => ['required', 'string', 'max:1000'],
            'leaders' => ['nullable', 'array'],
            'leaders.*.name' => ['required', 'string', 'max:150'],
            'leaders.*.role' => ['required', 'string', 'max:150'],
            'leaders.*.description' => ['required', 'string', 'max:1000'],
            'leaders.*.featured' => ['boolean'],
            'leaders.*.is_placeholder' => ['boolean'],
            'leaders.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'leaders.*.remove_image' => ['boolean'],
            'leaders.*.existing_image' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function cleanStrings(array $values): array
    {
        return collect($values)
            ->filter(fn (mixed $value): bool => is_string($value) && trim($value) !== '')
            ->map(fn (string $value): string => trim($value))
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{icon: string, title: string, description: string}>
     */
    private function cleanMissions(array $rows): array
    {
        $missions = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $mission = [
                'icon' => trim((string) ($row['icon'] ?? '')),
                'title' => trim((string) ($row['title'] ?? '')),
                'description' => trim((string) ($row['description'] ?? '')),
            ];

            if ($mission['icon'] === '' && $mission['title'] === '' && $mission['description'] === '') {
                continue;
            }

            $missions[] = $mission;
        }

        return $missions;
    }

    /**
     * @param  array<int|string, mixed>  $rows
     * @param  array<int|string, mixed>  $files
     * @return array<int, array<string, mixed>>
     */
    private function cleanLeaders(array $rows, array $files): array
    {
        $leaders = [];

        foreach ($rows as $index => $row) {
            if (! is_array($row)) {
                continue;
            }

            foreach (['featured', 'is_placeholder', 'remove_image'] as $booleanField) {
                $row[$booleanField] = filter_var($row[$booleanField] ?? false, FILTER_VALIDATE_BOOLEAN);
            }

            $fileRow = $files[$index] ?? null;
            $upload = is_array($fileRow) ? ($fileRow['image'] ?? null) : null;

            if ($upload instanceof UploadedFile) {
                $row['image'] = $upload;
            }

            $hasContent = filled($row['name'] ?? null)
                || filled($row['role'] ?? null)
                || filled($row['description'] ?? null)
                || filled($row['existing_image'] ?? null)
                || $upload instanceof UploadedFile;

            if (! $hasContent) {
                continue;
            }

            foreach (['name', 'role', 'description'] as $stringField) {
                if (isset($row[$stringField]) && is_string($row[$stringField])) {
                    $row[$stringField] = trim($row[$stringField]);
                }
            }

            if (isset($row['existing_image']) && is_string($row['existing_image'])) {
                $row['existing_image'] = trim($row['existing_image']);
            }

            $leaders[] = $row;
        }

        return $leaders;
    }
}
