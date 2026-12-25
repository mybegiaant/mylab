<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\Lab;
use App\Models\User;
use App\Support\JadwalWaktu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_jadwal_menampilkan_infojadwal_eksternal(): void
    {
        $user = User::factory()->mahasiswa()->create();

        $response = $this->actingAs($user)->get('/jadwal');

        $response->assertOk();
        $response->assertSee('https://infolab-ung.github.io/infojadwal');
        $response->assertDontSee('Tambah Jadwal');
    }

    public function test_rute_crud_jadwal_tidak_tersedia(): void
    {
        $admin = User::factory()->kepalaLab()->create();

        $this->actingAs($admin)->get('/jadwal/create')->assertNotFound();
        $this->actingAs($admin)->post('/jadwal', [])->assertStatus(405);
    }

    public function test_pemetaan_hari_tanggal_sesuai_infojadwal(): void
    {
        $this->assertSame('Senin', JadwalWaktu::hariDariTanggal('2026-12-28'));
        $this->assertSame('Rabu', JadwalWaktu::hariDariTanggal('2026-12-30'));
        $this->assertSame('Minggu', JadwalWaktu::hariDariTanggal('2026-12-27'));
    }

    public function test_cek_bentrok_jadwal_kuliah_berdasarkan_hari_dan_jam(): void
    {
        $lab = Lab::factory()->create();
        Jadwal::factory()->create([
            'lab_id' => $lab->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:00',
            'mata_kuliah' => 'Basis Data',
        ]);

        $bentrok = Jadwal::bentrok($lab->id, 'Senin', '09:00', '10:00');
        $this->assertCount(1, $bentrok);
        $this->assertStringContainsString('Basis Data', $bentrok[0]['keterangan']);
        $this->assertSame([], Jadwal::bentrok($lab->id, 'Selasa', '09:00', '10:00'));
    }
}
