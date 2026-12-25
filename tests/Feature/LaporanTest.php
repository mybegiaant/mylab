<?php

namespace Tests\Feature;

use App\Models\Lab;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_membuka_halaman_laporan_rekap_tampil(): void
    {
        $admin = User::factory()->kepalaLab()->create();
        Transaksi::factory()->create();

        $response = $this->actingAs($admin)->get('/laporan');

        $response->assertOk();
        $response->assertSee('Laporan Peminjaman Laboratorium');
    }

    public function test_admin_mengekspor_pdf_dan_excel(): void
    {
        $admin = User::factory()->asistenLab()->create();
        Transaksi::factory()->create();

        $this->actingAs($admin)->get('/laporan/pdf')->assertOk();
        $this->actingAs($admin)->get('/laporan/excel')->assertOk();
    }
}
