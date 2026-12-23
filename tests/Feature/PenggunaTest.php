<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenggunaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_menambah_pengguna_tersimpan(): void
    {
        $admin = User::factory()->admin()->create();
        $kelas = Kelas::factory()->create();

        $response = $this->actingAs($admin)->post('/pengguna', [
            'name' => 'User Baru',
            'email' => 'baru@mylab.test',
            'password' => 'password123',
            'role' => 'user',
            'kelas_id' => $kelas->id,
        ]);

        $response->assertRedirect(route('pengguna.index'));
        $this->assertDatabaseHas('users', ['email' => 'baru@mylab.test', 'role' => 'user']);
    }

    public function test_email_duplikat_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['email' => 'sama@mylab.test']);

        $response = $this->actingAs($admin)->from('/pengguna/create')->post('/pengguna', [
            'name' => 'X',
            'email' => 'sama@mylab.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $response->assertRedirect('/pengguna/create');
        $response->assertSessionHasErrors('email');
    }
}
