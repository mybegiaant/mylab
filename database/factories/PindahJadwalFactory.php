<?php

namespace Database\Factories;

use App\Models\Jadwal;
use App\Models\Lab;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PindahJadwalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->mahasiswa(),
            'jadwal_asal_id' => Jadwal::factory(),
            'lab_tujuan_id' => Lab::factory(),
            'hari_tujuan' => 'Rabu',
            'jam_mulai_tujuan' => '13:00',
            'jam_selesai_tujuan' => '15:00',
            'alasan' => 'Bentrok dengan kegiatan kampus',
            'status' => 'Menunggu',
        ];
    }

    public function disetujui(): static
    {
        return $this->state(fn () => ['status' => 'Disetujui', 'diproses_pada' => now()]);
    }

    public function selesai(): static
    {
        return $this->state(fn () => ['status' => 'Selesai', 'diproses_pada' => now(), 'selesai_pada' => now()]);
    }
}
