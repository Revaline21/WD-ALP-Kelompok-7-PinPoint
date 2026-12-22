<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = fake()->unique()->words(2, true);

        return [
            'nama' => Str::title($nama),
            'slug' => Str::slug($nama),
            'warna_marker' => fake()->randomElement(['#DC2626', '#EA580C', '#1D4ED8', '#7C3AED']),
            'icon' => fake()->randomElement(['alert-triangle', 'users', 'zap', 'shield-alert']),
        ];
    }
}