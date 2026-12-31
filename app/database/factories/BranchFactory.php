<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Cabang default bukan cabang utama (is_main = null). Gunakan state main()
     * hanya untuk satu record karena database memiliki UNIQUE index is_main.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $city = fake()->city();

        return [
            'name' => fake()->unique()->company().' Kampus '.$city,
            'short_name' => 'Kampus '.$city,
            'portal_name' => 'Portal '.fake()->company(),
            'tagline' => 'Institusi Pendidikan Tinggi',
            'address' => fake()->streetAddress().', '.$city,
            'address_short' => fake()->streetAddress().', '.$city,
            'phone' => fake()->numerify('(0##) ###-####'),
            'email' => fake()->unique()->safeEmail(),
            'hours' => 'Senin–Jumat 08.00–16.00 WIB',
            'founded' => fake()->numberBetween(1990, 2020),
            'accreditation' => fake()->randomElement(['Unggul (BAN-PT)', 'Baik Sekali', 'Baik']),
            'hero_image' => null,
            'summary' => fake()->sentence(12),
            'history' => [
                fake()->paragraph(),
                fake()->paragraph(),
            ],
            'vision_label' => 'Visi Institusi 2030',
            'vision' => fake()->sentence(14),
            'vision_note' => fake()->sentence(10),
            'missions' => [
                [
                    'icon' => 'menu_book',
                    'title' => 'Pendidikan Berkualitas',
                    'description' => fake()->sentence(10),
                ],
            ],
            'leaders' => [
                [
                    'name' => fake()->name(),
                    'role' => 'Direktur Kampus Cabang',
                    'description' => fake()->sentence(10),
                    'image' => null,
                    'featured' => true,
                    'is_placeholder' => false,
                ],
            ],
            'is_main' => null,
        ];
    }

    /**
     * State cabang utama.
     */
    public function main(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_main' => true,
        ]);
    }
}
