<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\GalleryItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryItem>
 */
class GalleryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Galeri tidak memiliki flag placeholder; slug dibuat otomatis oleh trait
     * HasUniqueSlug dari title.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'branch_id' => Branch::factory(),
            'author_id' => User::factory(),
            'title' => fake()->unique()->sentence(4),
            'category' => fake()->randomElement(config('portal.gallery_categories')),
            'event_date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'excerpt' => fake()->sentence(12),
            'description' => fake()->paragraph(),
            'image' => 'images/berita_seminar.jpg',
            'image_alt' => fake()->sentence(5),
            'is_published' => true,
        ];
    }
}
