<?php

namespace Database\Factories;

use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Region>
 */
class RegionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $kecamatan = fake()->unique()->randomElement([
            'Biringkanaya',
            'Bontoala',
            'Kepulauan Sangkarrang',
            'Makassar',
            'Mamajang',
            'Manggala',
            'Mariso',
            'Panakkukang',
            'Rappocini',
            'Tallo',
            'Tamalanrea',
            'Tamalate',
            'Ujung Pandang',
            'Ujung Tanah',
            'Wajo',
        ]);

        return [
            'nama' => $kecamatan,
            'kota' => 'Makassar',
        ];
    }
}