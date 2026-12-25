<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenggunaTest extends TestCase
{
    use RefreshDatabase;

    public function test_kepala_lab_menambah_mahasiswa_tersimpan(): void
    {
        $admin = User::factory()->kepalaLab()->create();
        $kelas = Kelas::factory()->create();

        $response = $this->actingAs($admin)->post('/pengguna', [
            'name' => 'User Baru',
            'email' => 'baru@mylab.test',
            'password' => 'password123',
            'role' => 'mahasiswa',
            'kelas_id' => $kelas->id,
            'angkatan' => '2024',
        ]);

        $response->assertRedirect(route('pengguna.index'));
        $this->assertDatabaseHas('users', ['email' => 'baru@mylab.test', 'role' => 'mahasiswa', 'kelas_id' => $kelas->id, 'angkatan' => '2024']);
    }

    public function test_dosen_bisa_ditambahkan_tanpa_nama(): void
    {
        $admin = User::factory()->kepalaLab()->create();

        $this->actingAs($admin)->post('/pengguna', [
            'email' => 'dosen@mylab.test',
            'password' => 'password123',
            'role' => 'dosen',
        ])->assertRedirect(route('pengguna.index'));

        $this->assertDatabaseHas('users', ['email' => 'dosen@mylab.test', 'role' => 'dosen', 'name' => 'Dosen']);
    }

    public function test_email_duplikat_ditolak(): void
    {
        $admin = User::factory()->kepalaLab()->create();
        $kelas = Kelas::factory()->create();
        User::factory()->create(['email' => 'sama@mylab.test']);

        $response = $this->actingAs($admin)->from('/pengguna/create')->post('/pengguna', [
            'name' => 'X',
            'email' => 'sama@mylab.test',
            'password' => 'password123',
            'role' => 'mahasiswa',
            'kelas_id' => $kelas->id,
            'angkatan' => '2024',
        ]);

        $response->assertRedirect('/pengguna/create');
        $response->assertSessionHasErrors('email');
    }

    public function test_asisten_tidak_bisa_membuat_akun_admin(): void
    {
        $asisten = User::factory()->asistenLab()->create();

        $this->actingAs($asisten)->from('/pengguna/create')->post('/pengguna', [
            'name' => 'Kepala Baru',
            'email' => 'kepala@mylab.test',
            'password' => 'password123',
            'role' => 'kepala_lab',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'kepala@mylab.test']);
    }

    public function test_asisten_tidak_bisa_menonaktifkan_akun_admin(): void
    {
        $asisten = User::factory()->asistenLab()->create();
        $kepala = User::factory()->kepalaLab()->create();

        $this->actingAs($asisten)->patch("/pengguna/{$kepala->id}/aktif", ['aktif' => 0])->assertForbidden();
        $this->assertTrue($kepala->fresh()->aktif);
    }

    public function test_kepala_lab_bisa_menonaktifkan_dan_mengaktifkan_pengguna(): void
    {
        $kepala = User::factory()->kepalaLab()->create();
        $mhs = User::factory()->mahasiswa()->create();

        $this->actingAs($kepala)->patch("/pengguna/{$mhs->id}/aktif", ['aktif' => 0])->assertRedirect();
        $this->assertFalse($mhs->fresh()->aktif);

        $this->actingAs($kepala)->patch("/pengguna/{$mhs->id}/aktif", ['aktif' => 1])->assertRedirect();
        $this->assertTrue($mhs->fresh()->aktif);
    }
}
