<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Lab;
use App\Support\JadwalCsvImporter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        (new JadwalCsvImporter)->impor(base_path('data/jadwal.csv'));

        $lokasi = [
            'lab 1 basis data' => ['Gedung A Lt. 1', 30, 'aktif'],
            'lab 2 pemrograman dasar' => ['Gedung A Lt. 1', 35, 'aktif'],
            'lab 3 pemrograman lanjutan' => ['Gedung A Lt. 2', 30, 'aktif'],
            'lab 4 jaringan komputer' => ['Gedung B Lt. 1', 25, 'aktif'],
            'lab 5 multimedia' => ['Gedung B Lt. 2', 25, 'tidak_dapat_dipinjam'],
        ];
        foreach ($lokasi as $nama => [$gedung, $kapasitas, $status]) {
            Lab::whereRaw('LOWER(nama_lab) = ?', [$nama])
                ->update(['lokasi' => $gedung, 'kapasitas' => $kapasitas, 'status' => $status]);
        }

        $kelasMahasiswa = Kelas::where('nama', 'SI-2026-1-A')->firstOrFail();
        $lab1 = Lab::whereRaw('LOWER(nama_lab) = ?', ['lab 1 basis data'])->firstOrFail();
        $lab2 = Lab::whereRaw('LOWER(nama_lab) = ?', ['lab 2 pemrograman dasar'])->firstOrFail();
        $lab3 = Lab::whereRaw('LOWER(nama_lab) = ?', ['lab 3 pemrograman lanjutan'])->firstOrFail();
        $lab4 = Lab::whereRaw('LOWER(nama_lab) = ?', ['lab 4 jaringan komputer'])->firstOrFail();
        $lab7 = Lab::whereRaw('LOWER(nama_lab) = ?', ['lab 7'])->firstOrFail();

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
            'kelas_id' => $kelasMahasiswa->id, 'angkatan' => '2026', 'aktif' => true,
        ]);
        $dosen = DB::table('users')->insertGetId([
            'name' => 'Dosen Satu', 'email' => 'dosen@mylab.test',
            'password' => Hash::make('dosen12345'), 'role' => 'dosen', 'aktif' => true,
        ]);

        $jadwalAsal = DB::table('jadwal')->where('kelas_id', $kelasMahasiswa->id)->orderBy('id')->firstOrFail();

        $contoh = [
            [$lab1->id, $mahasiswa, -40, '09:00', 120, 'Praktikum basis data', 'Selesai', $asisten],
            [$lab2->id, $dosen, -33, '13:00', 120, 'Latihan pemrograman dasar', 'Selesai', $kepala],
            [$lab3->id, $mahasiswa, -25, '10:00', 120, 'Pengerjaan proyek akhir', 'Disetujui', $asisten],
            [$lab1->id, $mahasiswa, -18, '13:00', 120, 'Remedial praktikum', 'Ditolak', $kepala],
            [$lab4->id, $dosen, -12, '14:00', 120, 'Simulasi jaringan', 'Disetujui', $asisten],
            [$lab2->id, $mahasiswa, 2, '10:00', 120, 'Latihan ujian', 'Menunggu', null],
            [$lab3->id, $mahasiswa, 5, '15:00', 120, 'Praktikum tambahan', 'Menunggu', null],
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
            'jadwal_asal_id' => $jadwalAsal->id,
            'lab_tujuan_id' => $lab7->id,
            'hari_tujuan' => 'Sabtu',
            'jam_mulai_tujuan' => '08:15',
            'jam_selesai_tujuan' => '09:45',
            'alasan' => 'Kelas diperpanjang untuk praktikum gabungan.',
            'status' => 'Menunggu',
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);
    }
}
