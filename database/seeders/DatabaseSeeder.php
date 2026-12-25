<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kelasA = DB::table('kelas')->insertGetId(['nama' => 'Kelas A', 'prodi' => 'Sistem Informasi']);
        $kelasB = DB::table('kelas')->insertGetId(['nama' => 'Kelas B', 'prodi' => 'Sistem Informasi']);
        $kelasC = DB::table('kelas')->insertGetId(['nama' => 'Kelas A', 'prodi' => 'Teknik Informatika']);

        $lab1 = DB::table('labs')->insertGetId([
            'nama_lab' => 'Lab 1 Basis Data', 'lokasi' => 'Gedung A Lt. 1', 'kapasitas' => 30, 'status' => 'aktif',
        ]);
        $lab2 = DB::table('labs')->insertGetId([
            'nama_lab' => 'Lab 2 Pemrograman Dasar', 'lokasi' => 'Gedung A Lt. 1', 'kapasitas' => 35, 'status' => 'aktif',
        ]);
        $lab3 = DB::table('labs')->insertGetId([
            'nama_lab' => 'Lab 3 Pemrograman Lanjutan', 'lokasi' => 'Gedung A Lt. 2', 'kapasitas' => 30, 'status' => 'aktif',
        ]);
        $lab4 = DB::table('labs')->insertGetId([
            'nama_lab' => 'Lab 4 Jaringan Komputer', 'lokasi' => 'Gedung B Lt. 1', 'kapasitas' => 25, 'status' => 'aktif',
        ]);
        $lab5 = DB::table('labs')->insertGetId([
            'nama_lab' => 'Lab 5 Multimedia', 'lokasi' => 'Gedung B Lt. 2', 'kapasitas' => 25, 'status' => 'tidak_dapat_dipinjam',
        ]);

        $kepala = DB::table('users')->insertGetId([
            'name' => 'Kepala Lab', 'email' => 'kepala@mylab.test',
            'password' => Hash::make('kepala12345'), 'role' => 'kepala_lab', 'aktif' => true,
        ]);
        $asisten = DB::table('users')->insertGetId([
            'name' => 'Asisten Lab', 'email' => 'asisten@mylab.test',
            'password' => Hash::make('asisten12345'), 'role' => 'asisten_lab', 'aktif' => true,
        ]);
        $mahasiswa = DB::table('users')->insertGetId([
            'name' => 'Mahasiswa Satu', 'email' => 'user@mylab.test',
            'password' => Hash::make('user12345'), 'role' => 'mahasiswa',
            'kelas_id' => $kelasA, 'angkatan' => '2024', 'aktif' => true,
        ]);
        $dosen = DB::table('users')->insertGetId([
            'name' => 'Dosen Satu', 'email' => 'dosen@mylab.test',
            'password' => Hash::make('dosen12345'), 'role' => 'dosen', 'aktif' => true,
        ]);

        $jadwal1 = DB::table('jadwal')->insertGetId([
            'kelas_id' => $kelasA, 'angkatan' => '2024', 'lab_id' => $lab1,
            'hari' => 'Senin', 'jam_mulai' => '07:30', 'jam_selesai' => '09:00',
            'mata_kuliah' => 'Basis Data', 'dosen' => 'Dosen Satu', 'jenis' => 'Praktikum',
        ]);
        DB::table('jadwal')->insert([
            'kelas_id' => $kelasB, 'angkatan' => '2024', 'lab_id' => $lab3,
            'hari' => 'Rabu', 'jam_mulai' => '07:30', 'jam_selesai' => '09:00',
            'mata_kuliah' => 'Pemrograman Web', 'dosen' => 'Dosen Dua', 'jenis' => 'Kuliah',
        ]);

        $contoh = [
            [$lab1, $mahasiswa, -40, '09:00', 120, 'Praktikum basis data', 'Selesai', $asisten],
            [$lab2, $dosen, -33, '13:00', 120, 'Latihan pemrograman dasar', 'Selesai', $kepala],
            [$lab3, $mahasiswa, -25, '10:00', 120, 'Pengerjaan proyek akhir', 'Disetujui', $asisten],
            [$lab1, $mahasiswa, -18, '13:00', 120, 'Remedial praktikum', 'Ditolak', $kepala],
            [$lab4, $dosen, -12, '14:00', 120, 'Simulasi jaringan', 'Disetujui', $asisten],
            [$lab2, $mahasiswa, 2, '10:00', 120, 'Latihan ujian', 'Menunggu', null],
            [$lab3, $mahasiswa, 5, '15:00', 120, 'Praktikum tambahan', 'Menunggu', null],
        ];

        foreach ($contoh as [$lab, $user, $hari, $jam, $durasi, $keperluan, $status, $pemroses]) {
            $tanggal = now()->addDays($hari)->toDateString();
            DB::table('transaksi')->insert([
                'user_id' => $user,
                'lab_id' => $lab,
                'tanggal_pinjam' => $tanggal,
                'jam_mulai' => $jam,
                'durasi_menit' => $durasi,
                'keperluan' => $keperluan,
                'status' => $status,
                'alasan_penolakan' => $status === 'Ditolak' ? 'Lab digunakan untuk kegiatan lain.' : null,
                'diproses_oleh' => $pemroses,
                'diproses_pada' => $pemroses ? now()->addDays($hari - 1) : null,
                'created_at' => now()->addDays($hari - 2),
                'updated_at' => now()->addDays($hari - 2),
            ]);
        }

        DB::table('pindah_jadwal')->insert([
            'user_id' => $mahasiswa,
            'jadwal_asal_id' => $jadwal1,
            'lab_tujuan_id' => $lab2,
            'hari_tujuan' => 'Selasa',
            'jam_mulai_tujuan' => '07:30',
            'jam_selesai_tujuan' => '09:00',
            'alasan' => 'Kelas A diperpanjang untuk praktikum gabungan.',
            'status' => 'Menunggu',
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);
    }
}
