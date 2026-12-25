<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Lab;
use App\Models\PindahJadwal;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanTest extends TestCase
{
    use RefreshDatabase;

    public function test_peminjam_mengajukan_peminjaman_waktu_kosong_status_menunggu(): void
    {
        $user = User::factory()->mahasiswa()->create();
        $lab = Lab::factory()->create();

        $response = $this->actingAs($user)->post('/transaksi', [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'durasi_jam' => 1,
            'durasi_menit' => 0,
            'keperluan' => 'Praktikum',
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $this->assertDatabaseHas('transaksi', [
            'user_id' => $user->id,
            'status' => 'Menunggu',
            'jam_mulai' => '09:00',
            'durasi_menit' => 60,
        ]);
    }

    public function test_pengajuan_pada_jadwal_kuliah_ditolak_dengan_info_bentrok(): void
    {
        $user = User::factory()->mahasiswa()->create();
        $kelas = Kelas::factory()->create();
        $lab = Lab::factory()->create();
        Jadwal::factory()->create([
            'lab_id' => $lab->id,
            'kelas_id' => $kelas->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:00',
            'mata_kuliah' => 'Basis Data',
        ]);
        $tanggal = now()->startOfWeek()->addWeek()->toDateString();

        $this->actingAs($user)->from('/transaksi/create')->post('/transaksi', [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => $tanggal,
            'jam_mulai' => '09:00',
            'durasi_jam' => 1,
            'durasi_menit' => 0,
            'keperluan' => 'Bentrok',
        ])->assertSessionHasErrors('jam_mulai', 'Basis Data');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_pengajuan_yang_bentrok_dengan_peminjaman_disetujui_ditolak(): void
    {
        $user = User::factory()->mahasiswa()->create();
        $lab = Lab::factory()->create();
        $tanggal = now()->addDay()->toDateString();
        Transaksi::factory()->disetujui()->create([
            'lab_id' => $lab->id,
            'tanggal_pinjam' => $tanggal,
            'jam_mulai' => '09:00',
            'durasi_menit' => 60,
        ]);

        $this->actingAs($user)->from('/transaksi/create')->post('/transaksi', [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => $tanggal,
            'jam_mulai' => '09:30',
            'durasi_jam' => 1,
            'durasi_menit' => 0,
            'keperluan' => 'Bentrok',
        ])->assertSessionHasErrors('jam_mulai');

        $this->assertDatabaseCount('transaksi', 1);
    }

    public function test_pengajuan_yang_bentrok_dengan_pindah_jadwal_disetujui_ditolak(): void
    {
        $user = User::factory()->mahasiswa()->create();
        $lab = Lab::factory()->create();
        $tanggal = now()->startOfWeek()->addWeek()->addDays(2)->toDateString();
        PindahJadwal::factory()->disetujui()->create([
            'lab_tujuan_id' => $lab->id,
            'hari_tujuan' => 'Rabu',
            'jam_mulai_tujuan' => '13:00',
            'jam_selesai_tujuan' => '15:00',
        ]);

        $this->actingAs($user)->from('/transaksi/create')->post('/transaksi', [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => $tanggal,
            'jam_mulai' => '14:00',
            'durasi_jam' => 1,
            'durasi_menit' => 0,
            'keperluan' => 'Bentrok',
        ])->assertSessionHasErrors('jam_mulai');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_pengajuan_menunggu_tidak_mengunci_slot(): void
    {
        $user = User::factory()->mahasiswa()->create();
        $lab = Lab::factory()->create();
        $tanggal = now()->addDay()->toDateString();
        Transaksi::factory()->create([
            'lab_id' => $lab->id,
            'tanggal_pinjam' => $tanggal,
            'jam_mulai' => '09:00',
            'durasi_menit' => 60,
            'status' => 'Menunggu',
        ]);

        $this->actingAs($user)->post('/transaksi', [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => $tanggal,
            'jam_mulai' => '09:00',
            'durasi_jam' => 1,
            'durasi_menit' => 0,
            'keperluan' => 'Slot sama',
        ])->assertRedirect(route('transaksi.index'));

        $this->assertDatabaseCount('transaksi', 2);
    }

    public function test_durasi_kurang_dari_15_menit_ditolak(): void
    {
        $user = User::factory()->mahasiswa()->create();
        $lab = Lab::factory()->create();

        $this->actingAs($user)->from('/transaksi/create')->post('/transaksi', [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'durasi_jam' => 0,
            'durasi_menit' => 10,
            'keperluan' => 'Cepat',
        ])->assertSessionHasErrors('durasi_jam');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_admin_menyetujui_pengajuan(): void
    {
        $admin = User::factory()->asistenLab()->create();
        $t = Transaksi::factory()->create();

        $this->actingAs($admin)->patch("/transaksi/{$t->id}/status", ['status' => 'Disetujui'])
            ->assertRedirect();

        $this->assertDatabaseHas('transaksi', [
            'id' => $t->id,
            'status' => 'Disetujui',
            'diproses_oleh' => $admin->id,
            'alasan_penolakan' => null,
        ]);
    }

    public function test_admin_menolak_pengajuan_wajib_alasan(): void
    {
        $admin = User::factory()->asistenLab()->create();
        $t = Transaksi::factory()->create();

        $this->actingAs($admin)->patch("/transaksi/{$t->id}/status", ['status' => 'Ditolak'])
            ->assertSessionHasErrors('alasan_penolakan');

        $this->actingAs($admin)->patch("/transaksi/{$t->id}/status", [
            'status' => 'Ditolak',
            'alasan_penolakan' => 'Lab sedang perawatan',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('transaksi', [
            'id' => $t->id,
            'status' => 'Ditolak',
            'alasan_penolakan' => 'Lab sedang perawatan',
        ]);
    }

    public function test_menyetujui_pengajuan_yang_bentrok_ditolak_otomatis(): void
    {
        $admin = User::factory()->asistenLab()->create();
        $lab = Lab::factory()->create();
        $tanggal = now()->addDay()->toDateString();
        Transaksi::factory()->disetujui()->create([
            'lab_id' => $lab->id,
            'tanggal_pinjam' => $tanggal,
            'jam_mulai' => '09:00',
            'durasi_menit' => 60,
        ]);
        $pending = Transaksi::factory()->create([
            'lab_id' => $lab->id,
            'tanggal_pinjam' => $tanggal,
            'jam_mulai' => '09:30',
            'durasi_menit' => 60,
        ]);

        $response = $this->actingAs($admin)->patch("/transaksi/{$pending->id}/status", ['status' => 'Disetujui']);

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('transaksi', [
            'id' => $pending->id,
            'status' => 'Ditolak',
        ]);
        $this->assertStringContainsString('Ditolak otomatis karena bentrok', $pending->fresh()->alasan_penolakan);
    }

    public function test_peminjam_tidak_bisa_mengubah_peminjaman_yang_sudah_disetujui(): void
    {
        $user = User::factory()->mahasiswa()->create();
        $lab = Lab::factory()->create();
        $t = Transaksi::factory()->disetujui()->create(['user_id' => $user->id, 'lab_id' => $lab->id]);

        $this->actingAs($user)->put("/transaksi/{$t->id}", [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '10:00',
            'durasi_jam' => 2,
            'durasi_menit' => 0,
            'keperluan' => 'Diubah',
        ])->assertForbidden();
    }
}
