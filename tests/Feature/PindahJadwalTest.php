<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Lab;
use App\Models\PindahJadwal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PindahJadwalTest extends TestCase
{
    use RefreshDatabase;

    private function dataPindah(Jadwal $asal, Lab $tujuan, array $lebih = []): array
    {
        return array_merge([
            'jadwal_asal_id' => $asal->id,
            'lab_tujuan_id' => $tujuan->id,
            'hari_tujuan' => 'Rabu',
            'jam_mulai_tujuan' => '13:00',
            'jam_selesai_tujuan' => '15:00',
            'alasan' => 'Bentrok dengan kegiatan kampus',
        ], $lebih);
    }

    public function test_mahasiswa_dengan_kelas_dan_angkatan_mengajukan_pindah_jadwal(): void
    {
        $kelas = Kelas::factory()->create();
        $mhs = User::factory()->mahasiswa()->create(['kelas_id' => $kelas->id, 'angkatan' => '2024']);
        $asal = Jadwal::factory()->create(['kelas_id' => $kelas->id, 'angkatan' => '2024']);
        $tujuan = Lab::factory()->create();

        $this->actingAs($mhs)->get('/pindah-jadwal/create')->assertOk();
        $this->actingAs($mhs)->post('/pindah-jadwal', $this->dataPindah($asal, $tujuan))
            ->assertRedirect(route('pindah-jadwal.index'));

        $this->assertDatabaseHas('pindah_jadwal', [
            'user_id' => $mhs->id,
            'jadwal_asal_id' => $asal->id,
            'lab_tujuan_id' => $tujuan->id,
            'status' => 'Menunggu',
        ]);
    }

    public function test_jadwal_asal_harus_milik_kelas_dan_angkatan_sendiri(): void
    {
        $kelas = Kelas::factory()->create();
        $mhs = User::factory()->mahasiswa()->create(['kelas_id' => $kelas->id, 'angkatan' => '2024']);
        $asal = Jadwal::factory()->create(['kelas_id' => $kelas->id, 'angkatan' => '2023']);
        $tujuan = Lab::factory()->create();

        $this->actingAs($mhs)->from('/pindah-jadwal/create')->post('/pindah-jadwal', $this->dataPindah($asal, $tujuan))
            ->assertSessionHasErrors('jadwal_asal_id');

        $this->assertDatabaseCount('pindah_jadwal', 0);
    }

    public function test_pindah_jadwal_yang_bentrok_dengan_jadwal_ditolak(): void
    {
        $kelas = Kelas::factory()->create();
        $mhs = User::factory()->mahasiswa()->create(['kelas_id' => $kelas->id, 'angkatan' => '2024']);
        $asal = Jadwal::factory()->create(['kelas_id' => $kelas->id, 'angkatan' => '2024']);
        $tujuan = Lab::factory()->create();
        Jadwal::factory()->create([
            'lab_id' => $tujuan->id,
            'hari' => 'Rabu',
            'jam_mulai' => '13:30',
            'jam_selesai' => '15:30',
        ]);

        $this->actingAs($mhs)->from('/pindah-jadwal/create')->post('/pindah-jadwal', $this->dataPindah($asal, $tujuan))
            ->assertSessionHasErrors('jam_mulai_tujuan');

        $this->assertDatabaseCount('pindah_jadwal', 0);
    }

    public function test_admin_menyetujui_menolak_dan_menandai_selesai(): void
    {
        $admin = User::factory()->asistenLab()->create();
        $p = PindahJadwal::factory()->create();

        $this->actingAs($admin)->patch("/pindah-jadwal/{$p->id}/status", ['status' => 'Ditolak'])
            ->assertSessionHasErrors('alasan_penolakan');

        $this->actingAs($admin)->patch("/pindah-jadwal/{$p->id}/status", ['status' => 'Disetujui'])->assertRedirect();
        $this->assertDatabaseHas('pindah_jadwal', ['id' => $p->id, 'status' => 'Disetujui', 'diproses_oleh' => $admin->id]);

        $this->actingAs($admin)->patch("/pindah-jadwal/{$p->id}/selesai")->assertRedirect();
        $this->assertDatabaseHas('pindah_jadwal', ['id' => $p->id, 'status' => 'Selesai', 'selesai_oleh' => $admin->id]);
    }

    public function test_admin_menolak_pindah_jadwal_wajib_alasan(): void
    {
        $admin = User::factory()->kepalaLab()->create();
        $p = PindahJadwal::factory()->create();

        $this->actingAs($admin)->patch("/pindah-jadwal/{$p->id}/status", [
            'status' => 'Ditolak',
            'alasan_penolakan' => 'Jadwal tujuan tidak tersedia',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('pindah_jadwal', [
            'id' => $p->id,
            'status' => 'Ditolak',
            'alasan_penolakan' => 'Jadwal tujuan tidak tersedia',
        ]);
    }
}
