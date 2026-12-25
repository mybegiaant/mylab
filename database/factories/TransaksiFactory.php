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
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'durasi_menit' => 60,
            'keperluan' => 'Praktikum',
            'status' => 'Menunggu',
        ];
    }

    public function disetujui(): static
    {
        return $this->state(fn () => ['status' => 'Disetujui', 'diproses_pada' => now()]);
    }

    public function ditolak(): static
    {
        return $this->state(fn () => ['status' => 'Ditolak', 'alasan_penolakan' => 'Jadwal tidak tersedia', 'diproses_pada' => now()]);
    }
}
