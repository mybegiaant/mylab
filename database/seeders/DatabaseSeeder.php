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

        $contoh = [
            [1, -40, 9,  'Praktikum basis data',      'Disetujui'],
            [2, -33, 13, 'Latihan pemrograman dasar', 'Disetujui'],
            [3, -25, 10, 'Pengerjaan proyek akhir',   'Disetujui'],
            [1, -18, 8,  'Remedial praktikum',        'Ditolak'],
            [4, -12, 14, 'Simulasi jaringan',         'Disetujui'],
            [5, -6,  9,  'Praktik desain multimedia', 'Disetujui'],
            [3, -2,  13, 'Konsultasi tugas web',      'Disetujui'],
            [2, 2,   10, 'Latihan ujian',             'Menunggu Persetujuan'],
            [1, 5,   15, 'Praktikum tambahan',        'Menunggu Persetujuan'],
            [3, 7,   9,  'Rapat tim proyek',          'Menunggu Persetujuan'],
        ];

        DB::table('transaksi')->insert(array_map(function ($c) {
            [$lab, $hari, $jam, $keperluan, $status] = $c;
            $tanggal = now()->addDays($hari)->setTime($jam, 0);
            $menunggu = $status === 'Menunggu Persetujuan';

            return [
                'user_id'        => 2,
                'lab_id'         => $lab,
                'tanggal_pinjam' => $tanggal,
                'keperluan'      => $keperluan,
                'durasi_menit'   => 120,
                'status'         => $status,
                'alasan_pindah'  => null,
                'diproses_oleh'  => $menunggu ? null : 1,
                'diproses_pada'  => $menunggu ? null : $tanggal->copy()->subDay(),
                'created_at'     => $tanggal->copy()->subDays(2),
                'updated_at'     => $tanggal->copy()->subDays(2),
            ];
        }, $contoh));
    }
}

