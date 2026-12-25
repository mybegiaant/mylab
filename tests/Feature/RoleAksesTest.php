<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAksesTest extends TestCase
{
    use RefreshDatabase;

    public function test_peminjam_membuka_halaman_khusus_admin_ditolak(): void
    {
        $user = User::factory()->mahasiswa()->create();

        $this->actingAs($user)->get('/pengguna')->assertForbidden();
        $this->actingAs($user)->get('/lab/create')->assertForbidden();
        $this->actingAs($user)->get('/laporan')->assertForbidden();
        $this->actingAs($user)->get('/pindah-jadwal')->assertOk();
    }

    public function test_tamu_diarahkan_ke_login_saat_akses_halaman_terproteksi(): void
    {
        $this->get('/lab')->assertRedirect(route('login'));
        $this->get('/transaksi')->assertRedirect(route('login'));
    }

    public function test_admin_bisa_mengakses_halaman_admin(): void
    {
        $kepala = User::factory()->kepalaLab()->create();
        $asisten = User::factory()->asistenLab()->create();

        foreach ([$kepala, $asisten] as $admin) {
            $this->actingAs($admin)->get('/pengguna')->assertOk();
            $this->actingAs($admin)->get('/laporan')->assertOk();
            $this->actingAs($admin)->get('/pindah-jadwal')->assertOk();
        }
    }

    public function test_admin_tidak_bisa_mengajukan_peminjaman(): void
    {
        $admin = User::factory()->asistenLab()->create();

        $this->actingAs($admin)->get('/transaksi/create')->assertForbidden();
        $this->actingAs($admin)->get('/pindah-jadwal/create')->assertForbidden();
    }

    public function test_dosen_bisa_pinjam_tapi_tidak_bisa_pindah_jadwal(): void
    {
        $dosen = User::factory()->dosen()->create();

        $this->actingAs($dosen)->get('/transaksi/create')->assertOk();
        $this->actingAs($dosen)->get('/pindah-jadwal/create')->assertForbidden();
    }
}
