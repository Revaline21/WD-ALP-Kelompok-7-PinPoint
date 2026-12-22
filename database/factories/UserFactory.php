<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();
        $kecamatan = fake()->randomElement([
            'Panakkukang, Makassar',
            'Rappocini, Makassar',
            'Tamalate, Makassar',
            'Tamalanrea, Makassar',
            'Ujung Pandang, Makassar',
            'Makassar, Makassar',
            'Biringkanaya, Makassar',
            'Manggala, Makassar',
        ]);

        return [
            'auth_provider' => 'google',
            'google_id' => (string) fake()->unique()->numerify('10###################'),
            'name' => $name,
            'nama_profil' => $name,
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'lokasi_utama' => $kecamatan,
            'avatar_url' => 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=1D4ED8&color=fff',
            'tema' => 'light',
            'bahasa' => 'id',
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}