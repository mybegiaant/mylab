<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

    DB::table('kelas')->insert([
        ['nama' => 'Kelas A', 'prodi' => 'Sistem Informasi'],
        ['nama' => 'Kelas B', 'prodi' => 'Sistem Informasi'],
        ['nama' => 'Kelas C', 'prodi' => 'Sistem Informasi'],
        ['nama' => 'Kelas D', 'prodi' => 'Sistem Informasi'],
        ['nama' => 'Kelas A', 'prodi' => 'Pendidikan Teknologi Informasi'],
        ['nama' => 'Kelas B', 'prodi' => 'Pendidikan Teknologi Informasi'],
        ['nama' => 'Kelas A', 'prodi' => 'Teknik Informatika'],
    ]);

    DB::table('labs')->insert([
        ['nama_lab' => 'Lab 1 Basis Data'],
        ['nama_lab' => 'Lab 2 Pemrograman Dasar'],
        ['nama_lab' => 'Lab 3 Pemrograman Lanjutan'],
        ['nama_lab' => 'Lab 4 Jaringan Komputer'],
        ['nama_lab' => 'Lab 5 Multimedia'],
    ]);

    DB::table('users')->insert([
        [
            'name' => 'Admin MyLab',
            'email' => 'admin@mylab.test',
            'password' => Hash::make('admin12345'),
            'role' => 'admin',
            'kelas_id' => null,
        ],
        [
            'name' => 'Mahasiswa Satu',
            'email' => 'user@mylab.test',
            'password' => Hash::make('user12345'),
            'role' => 'user',
            'kelas_id' => 4,
        ],
    ]);

    DB::table('jadwal')->insert([
        ['kelas_id' => 4, 'lab_id' => 1, 'hari' => 'Senin', 'jam_mulai' => '07:30', 'jam_selesai' => '09:00', 'mata_kuliah' => 'Basis Data'],
        ['kelas_id' => 1, 'lab_id' => 3, 'hari' => 'Rabu', 'jam_mulai' => '07:30', 'jam_selesai' => '09:00', 'mata_kuliah' => 'Pemrograman Web'],
    ]);
    }
}
