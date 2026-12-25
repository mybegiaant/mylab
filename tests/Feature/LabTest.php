<?php

namespace Tests\Feature;

use App\Models\Lab;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_menambah_laboratorium_data_tersimpan(): void
    {
        $admin = User::factory()->asistenLab()->create();

        $response = $this->actingAs($admin)->post('/lab', [
            'nama_lab' => 'Lab Baru',
            'lokasi' => 'Gedung A Lt. 2',
            'kapasitas' => 30,
            'status' => 'aktif',
        ]);

        $response->assertRedirect(route('lab.index'));
        $this->assertDatabaseHas('labs', ['nama_lab' => 'Lab Baru', 'lokasi' => 'Gedung A Lt. 2', 'kapasitas' => 30, 'status' => 'aktif']);
    }

    public function test_nama_lab_duplikat_ditolak(): void
    {
        $admin = User::factory()->kepalaLab()->create();
        Lab::factory()->create(['nama_lab' => 'Lab A']);

        $response = $this->actingAs($admin)->from('/lab/create')->post('/lab', ['nama_lab' => 'Lab A']);

        $response->assertRedirect('/lab/create');
        $response->assertSessionHasErrors('nama_lab');
    }

    public function test_hapus_lab_yang_memiliki_riwayat_ditolak(): void
    {
        $admin = User::factory()->kepalaLab()->create();
        $lab = Lab::factory()->create();
        Transaksi::factory()->create(['lab_id' => $lab->id]);

        $response = $this->actingAs($admin)->delete("/lab/{$lab->id}");

        $response->assertRedirect(route('lab.index'));
        $this->assertDatabaseHas('labs', ['id' => $lab->id]);
    }

    public function test_lab_tidak_dapat_dipinjam_memblokir_pengajuan(): void
    {
        $mhs = User::factory()->mahasiswa()->create();
        $lab = Lab::factory()->tidakDapatDipinjam()->create();

        $this->actingAs($mhs)->from('/transaksi/create')->post('/transaksi', [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'durasi_jam' => 1,
            'durasi_menit' => 0,
            'keperluan' => 'Praktikum',
        ])->assertSessionHasErrors('lab_id');

        $this->assertDatabaseCount('transaksi', 0);
    }
}
