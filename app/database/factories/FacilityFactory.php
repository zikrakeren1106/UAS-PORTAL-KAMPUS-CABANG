<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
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
            'icon' => fake()->randomElement([
                'computer',
                'local_library',
                'stadium',
                'medical_services',
                'groups',
                'sports_soccer',
            ]),
            'description' => fake()->sentence(10),
            'image' => null,
            'image_alt' => null,
            'sort_order' => 0,
            'is_published' => true,
            'is_placeholder' => false,
        ];
    }
}
