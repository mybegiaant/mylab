<?php

namespace Database\Factories;

use App\Models\Lab;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransaksiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'lab_id' => Lab::factory(),
            'tanggal_pinjam' => now()->addDay()->setTime(9, 0),
            'durasi_menit' => 60,
            'keperluan' => 'Praktikum',
            'status' => 'Menunggu Persetujuan',
        ];
    }

    public function disetujui(): static
    {
        return $this->state(fn () => ['status' => 'Disetujui', 'diproses_oleh' => null, 'diproses_pada' => now()]);
    }
}
