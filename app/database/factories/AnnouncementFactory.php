<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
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
            'title' => fake()->unique()->sentence(6),
            'category' => fake()->randomElement(config('portal.announcement_categories')),
            'excerpt' => fake()->sentence(14),
            'body' => [
                fake()->paragraph(),
                fake()->paragraph(),
            ],
            'published_at' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'is_published' => true,
            'is_placeholder' => false,
        ];
    }
}
