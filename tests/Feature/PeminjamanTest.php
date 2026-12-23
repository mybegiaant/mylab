<?php

namespace Tests\Feature;

use App\Models\Lab;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanTest extends TestCase
{
    use RefreshDatabase;

    public function test_peminjam_mengajukan_peminjaman_waktu_kosong_status_menunggu(): void
    {
        $user = User::factory()->create();
        $lab = Lab::factory()->create();

        $response = $this->actingAs($user)->post('/transaksi', [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => now()->addDay()->setTime(9, 0)->format('Y-m-d\TH:i'),
            'durasi_jam' => 1,
            'durasi_menit' => 0,
            'keperluan' => 'Praktikum',
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $this->assertDatabaseHas('transaksi', ['user_id' => $user->id, 'status' => 'Menunggu Persetujuan', 'durasi_menit' => 60]);
    }

    public function test_pengajuan_pada_waktu_yang_sudah_disetujui_ditolak(): void
    {
        $user = User::factory()->create();
        $lab = Lab::factory()->create();
        Transaksi::factory()->disetujui()->create([
            'lab_id' => $lab->id,
            'tanggal_pinjam' => now()->addDay()->setTime(9, 0),
            'durasi_menit' => 60,
        ]);

        $response = $this->actingAs($user)->from('/transaksi/create')->post('/transaksi', [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => now()->addDay()->setTime(9, 30)->format('Y-m-d\TH:i'),
            'durasi_jam' => 1,
            'durasi_menit' => 0,
            'keperluan' => 'Bentrok',
        ]);

        $response->assertRedirect('/transaksi/create');
        $response->assertSessionHasErrors('tanggal_pinjam');
        $this->assertDatabaseCount('transaksi', 1);
    }

    public function test_durasi_kurang_dari_15_menit_ditolak(): void
    {
        $user = User::factory()->create();
        $lab = Lab::factory()->create();

        $response = $this->actingAs($user)->from('/transaksi/create')->post('/transaksi', [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => now()->addDay()->setTime(9, 0)->format('Y-m-d\TH:i'),
            'durasi_jam' => 0,
            'durasi_menit' => 10,
            'keperluan' => 'Cepat',
        ]);

        $response->assertRedirect('/transaksi/create');
        $response->assertSessionHasErrors('durasi_jam');
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_admin_menyetujui_pengajuan(): void
    {
        $admin = User::factory()->admin()->create();
        $t = Transaksi::factory()->create();

        $response = $this->actingAs($admin)->patch("/transaksi/{$t->id}/status", ['status' => 'Disetujui']);

        $response->assertRedirect();
        $this->assertDatabaseHas('transaksi', ['id' => $t->id, 'status' => 'Disetujui', 'diproses_oleh' => $admin->id]);
    }

    public function test_admin_menolak_pengajuan(): void
    {
        $admin = User::factory()->admin()->create();
        $t = Transaksi::factory()->create();

        $this->actingAs($admin)->patch("/transaksi/{$t->id}/status", ['status' => 'Ditolak']);

        $this->assertDatabaseHas('transaksi', ['id' => $t->id, 'status' => 'Ditolak']);
    }

    public function test_menyetujui_pengajuan_yang_bentrok_ditolak_otomatis(): void
    {
        $admin = User::factory()->admin()->create();
        $lab = Lab::factory()->create();
        Transaksi::factory()->disetujui()->create(['lab_id' => $lab->id, 'tanggal_pinjam' => now()->addDay()->setTime(9, 0), 'durasi_menit' => 60]);
        $pending = Transaksi::factory()->create(['lab_id' => $lab->id, 'tanggal_pinjam' => now()->addDay()->setTime(9, 30), 'durasi_menit' => 60]);

        $response = $this->actingAs($admin)->patch("/transaksi/{$pending->id}/status", ['status' => 'Disetujui']);

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('transaksi', ['id' => $pending->id, 'status' => 'Ditolak']);
    }

    public function test_peminjam_mengubah_peminjaman_yang_disetujui_status_kembali_menunggu(): void
    {
        $user = User::factory()->create();
        $lab = Lab::factory()->create();
        $t = Transaksi::factory()->disetujui()->create(['user_id' => $user->id, 'lab_id' => $lab->id, 'tanggal_pinjam' => now()->addDay()->setTime(9, 0)]);

        $response = $this->actingAs($user)->put("/transaksi/{$t->id}", [
            'lab_id' => $lab->id,
            'tanggal_pinjam' => now()->addDays(2)->setTime(10, 0)->format('Y-m-d\TH:i'),
            'durasi_jam' => 2,
            'durasi_menit' => 0,
            'keperluan' => 'Diubah',
        ]);

        $response->assertRedirect(route('transaksi.show', $t));
        $this->assertDatabaseHas('transaksi', ['id' => $t->id, 'status' => 'Menunggu Persetujuan', 'keperluan' => 'Diubah', 'durasi_menit' => 120]);
    }
}
