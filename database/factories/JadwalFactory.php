<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Lab;
use Illuminate\Database\Eloquent\Factories\Factory;

class JadwalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kelas_id' => Kelas::factory(),
            'angkatan' => '2024',
            'lab_id' => Lab::factory(),
            'hari' => fake()->randomElement(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']),
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:00',
            'mata_kuliah' => fake()->randomElement(['Basis Data', 'Pemrograman Web', 'Jaringan']),
            'dosen' => fake()->name(),
            'jenis' => fake()->randomElement(['Kuliah', 'Praktikum']),
        ];
    }
}
