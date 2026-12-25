<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'mahasiswa',
            'kelas_id' => null,
            'angkatan' => '2024',
            'aktif' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function kepalaLab(): static
    {
        return $this->state(fn () => ['role' => 'kepala_lab', 'kelas_id' => null, 'angkatan' => null]);
    }

    public function asistenLab(): static
    {
        return $this->state(fn () => ['role' => 'asisten_lab', 'kelas_id' => null, 'angkatan' => null]);
    }

    public function admin(): static
    {
        return $this->kepalaLab();
    }

    public function mahasiswa(): static
    {
        return $this->state(fn () => ['role' => 'mahasiswa']);
    }

    public function dosen(): static
    {
        return $this->state(fn () => ['role' => 'dosen', 'kelas_id' => null, 'angkatan' => null]);
    }

    public function nonaktif(): static
    {
        return $this->state(fn () => ['aktif' => false]);
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }
}
