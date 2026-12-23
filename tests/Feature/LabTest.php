<?php

namespace Tests\Feature;

use App\Models\Lab;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_menambah_laboratorium_data_tersimpan(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post('/lab', ['nama_lab' => 'Lab Baru']);

        $response->assertRedirect(route('lab.index'));
        $this->assertDatabaseHas('labs', ['nama_lab' => 'Lab Baru']);
    }

    public function test_nama_lab_duplikat_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        Lab::factory()->create(['nama_lab' => 'Lab A']);

        $response = $this->actingAs($admin)->from('/lab/create')->post('/lab', ['nama_lab' => 'Lab A']);

        $response->assertRedirect('/lab/create');
        $response->assertSessionHasErrors('nama_lab');
    }

    public function test_hapus_lab_yang_memiliki_riwayat_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        $lab = Lab::factory()->create();
        \App\Models\Transaksi::factory()->create(['lab_id' => $lab->id]);

        $response = $this->actingAs($admin)->delete("/lab/{$lab->id}");

        $response->assertRedirect(route('lab.index'));
        $this->assertDatabaseHas('labs', ['id' => $lab->id]);
    }
}
