<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_membuka_dashboard_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_user_login_dengan_data_benar_masuk_dashboard(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'secret123']);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_dengan_password_salah_ditolak(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        $response = $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'salah']);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        $user = User::factory()->nonaktif()->create(['password' => 'secret123']);

        $response = $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'secret123']);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email' => 'Akun Anda telah dinonaktifkan. Hubungi admin untuk mengaktifkannya kembali.']);
        $this->assertGuest();
    }

    public function test_user_logout_sesi_berakhir(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
