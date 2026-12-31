<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'branch_id' => Branch::factory(),
            'author_id' => User::factory(),
            'name' => fake()->unique()->words(2, true),
            'degree' => fake()->randomElement(config('portal.degrees')),
            'accreditation' => fake()->randomElement(['Unggul', 'Baik Sekali', 'Baik', 'A']),
            'description' => fake()->paragraph(),
            'sort_order' => 0,
            'is_published' => true,
            'is_placeholder' => false,
        ];
    }
}
