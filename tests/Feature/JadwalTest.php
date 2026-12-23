<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Lab;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_menambah_jadwal_valid_tersimpan(): void
    {
        $admin = User::factory()->admin()->create();
        $kelas = Kelas::factory()->create();
        $lab = Lab::factory()->create();

        $response = $this->actingAs($admin)->post('/jadwal', [
            'kelas_id' => $kelas->id,
            'lab_id' => $lab->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:00',
            'mata_kuliah' => 'Basis Data',
        ]);

        $response->assertRedirect(route('jadwal.index'));
        $this->assertDatabaseCount('jadwal', 1);
    }

    public function test_jadwal_bentrok_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        $kelas = Kelas::factory()->create();
        $lab = Lab::factory()->create();
        Jadwal::factory()->create(['lab_id' => $lab->id, 'kelas_id' => $kelas->id, 'hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '10:00']);

        $response = $this->actingAs($admin)->from('/jadwal/create')->post('/jadwal', [
            'kelas_id' => $kelas->id,
            'lab_id' => $lab->id,
            'hari' => 'Senin',
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'mata_kuliah' => 'Lainnya',
        ]);

        $response->assertRedirect('/jadwal/create');
        $response->assertSessionHasErrors('jam_mulai');
        $this->assertDatabaseCount('jadwal', 1);
    }
}
