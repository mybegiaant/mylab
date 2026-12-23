<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class KelasFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => 'Kelas ' . fake()->randomLetter(),
            'prodi' => fake()->randomElement(['Sistem Informasi', 'Teknik Informatika', 'Pendidikan Teknologi Informasi']),
        ];
    }
}
