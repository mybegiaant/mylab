<?php

namespace App\Support;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Lab;
use Illuminate\Support\Facades\DB;

class JadwalCsvImporter
{
    public const KOLOM = [
        'Activity Id', 'Day', 'Hour', 'Students Sets', 'PRODI',
        'Subject', 'Teachers', 'Activity Tags', 'Room',
    ];

    public function impor(string $path): array
    {
        $handle = fopen($path, 'r');
        abort_unless($handle !== false, 500, 'File jadwal CSV tidak dapat dibuka.');

        try {
            $header = fgetcsv($handle);
            if ($header === false) {
                abort(422, 'File jadwal CSV kosong.');
            }
            $header = array_map(fn ($h) => trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h)), $header);
            foreach (self::KOLOM as $kolom) {
                abort_unless(in_array($kolom, $header, true), 422, "Kolom \"{$kolom}\" tidak ditemukan pada file CSV.");
            }
            $idx = array_flip($header);

            $labs = Lab::all()->keyBy(fn ($l) => strtolower(trim($l->nama_lab)));
            $kelas = Kelas::all()->keyBy(fn ($k) => strtolower(trim($k->nama)) . '|' . strtolower(trim($k->prodi)));
            $jumlah = 0;

            DB::transaction(function () use ($handle, $idx, &$labs, &$kelas, &$jumlah) {
                while (($baris = fgetcsv($handle)) !== false) {
                    if (count(array_filter($baris, fn ($v) => trim((string) $v) !== '')) === 0) {
                        continue;
                    }
                    $val = fn (string $k) => trim((string) ($baris[$idx[$k]] ?? ''));
                    $hour = explode('-', $val('Hour'));
                    if (count($hour) !== 2) {
                        continue;
                    }
                    [$jamMulai, $jamSelesai] = array_map('trim', $hour);
                    $hari = ucfirst(strtolower($val('Day')));
                    $prodi = $val('PRODI');
                    $studentsSets = $val('Students Sets');
                    $bagian = explode('-', $studentsSets);
                    $angkatan = $bagian[1] ?? null;
                    $ruang = $val('Room');
                    $kunciLab = strtolower($ruang);

                    if (! $labs->has($kunciLab)) {
                        $lab = Lab::create([
                            'nama_lab' => $ruang,
                            'lokasi' => null,
                            'kapasitas' => null,
                            'status' => 'aktif',
                        ]);
                        $labs->put($kunciLab, $lab);
                    }

                    $kunciKelas = strtolower($studentsSets) . '|' . strtolower($prodi);
                    if (! $kelas->has($kunciKelas)) {
                        $k = Kelas::create(['nama' => $studentsSets, 'prodi' => $prodi]);
                        $kelas->put($kunciKelas, $k);
                    }

                    $jenis = strtoupper($val('Activity Tags')) === 'PRAKTIK' ? 'Praktikum' : 'Kuliah';
                    $activityId = ctype_digit($val('Activity Id')) ? (int) $val('Activity Id') : null;

                    Jadwal::updateOrCreate(
                        ['activity_id' => $activityId],
                        [
                            'kelas_id' => $kelas[$kunciKelas]->id,
                            'angkatan' => $angkatan,
                            'lab_id' => $labs[$kunciLab]->id,
                            'hari' => $hari,
                            'jam_mulai' => $jamMulai,
                            'jam_selesai' => $jamSelesai,
                            'mata_kuliah' => $val('Subject'),
                            'dosen' => $val('Teachers'),
                            'jenis' => $jenis,
                        ]
                    );
                    $jumlah++;
                }
            });
        } finally {
            fclose($handle);
        }

        return [
            'baris' => $jumlah,
            'jadwal' => Jadwal::whereNotNull('activity_id')->count(),
            'lab' => $labs->count(),
            'kelas' => $kelas->count(),
        ];
    }
}
