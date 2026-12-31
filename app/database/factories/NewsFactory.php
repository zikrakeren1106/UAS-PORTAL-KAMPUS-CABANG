<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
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
            'category' => fake()->randomElement(config('portal.news_categories')),
            'excerpt' => fake()->sentence(14),
            'body' => [
                fake()->paragraph(),
                fake()->paragraph(),
                fake()->paragraph(),
            ],
            'image' => 'images/berita_seminar.jpg',
            'image_alt' => fake()->sentence(6),
            'published_at' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'is_published' => true,
            'is_sample' => false,
        ];
    }
}
