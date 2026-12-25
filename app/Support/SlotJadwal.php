<?php

namespace App\Support;

use App\Models\Jadwal;
use App\Models\Lab;
use App\Models\PindahJadwal;
use App\Models\Transaksi;

class SlotJadwal
{
    public static function kosong(?string $hari = null, ?int $labId = null): array
    {
        $labs = Lab::daftarRuangan(true)
            ->when($labId, fn ($k) => $k->where('id', $labId))
            ->values();
        $labIds = $labs->pluck('id');
        $jam = Jadwal::query()->select('jam_mulai', 'jam_selesai')->distinct()->orderBy('jam_mulai')->get();
        if ($jam->isEmpty()) {
            $jam = collect([['jam_mulai' => '08:15', 'jam_selesai' => '09:45']]);
        }
        $hariList = Jadwal::query()->distinct()->pluck('hari')
            ->sortBy(fn ($h) => array_search($h, Jadwal::HARI, true))
            ->values();
        if ($hari) {
            $hariList = $hariList->filter(fn ($h) => $h === $hari)->values();
        }

        $terpakai = collect();
        foreach (Jadwal::whereIn('lab_id', $labIds)->get() as $j) {
            $terpakai->push(['lab_id' => $j->lab_id, 'hari' => $j->hari, 'mulai' => $j->jam_mulai, 'selesai' => $j->jam_selesai]);
        }
        foreach (Transaksi::whereIn('status', ['Disetujui', 'Selesai'])->whereIn('lab_id', $labIds)->get() as $t) {
            $terpakai->push([
                'lab_id' => $t->lab_id,
                'hari' => JadwalWaktu::hariDariTanggal($t->tanggal_pinjam),
                'mulai' => (string) $t->jam_mulai,
                'selesai' => (string) $t->jam_selesai,
            ]);
        }
        foreach (PindahJadwal::whereIn('status', ['Disetujui', 'Selesai'])->whereIn('lab_tujuan_id', $labIds)->get() as $p) {
            $terpakai->push([
                'lab_id' => $p->lab_tujuan_id,
                'hari' => $p->hari_tujuan,
                'mulai' => $p->jam_mulai_tujuan_label,
                'selesai' => $p->jam_selesai_tujuan_label,
            ]);
        }
        $terpakai = $terpakai->groupBy(fn ($r) => $r['lab_id'] . '|' . $r['hari']);

        $slot = [];
        foreach ($labs as $lab) {
            foreach ($hariList as $h) {
                $kunci = $lab->id . '|' . $h;
                $penduduk = $terpakai->get($kunci, collect());
                foreach ($jam as $j) {
                    $mulai = substr((string) $j->jam_mulai, 0, 5);
                    $selesai = substr((string) $j->jam_selesai, 0, 5);
                    $dipakai = $penduduk->contains(fn ($r) => JadwalWaktu::beririsan($mulai, $selesai, $r['mulai'], $r['selesai']));
                    if (! $dipakai) {
                        $slot[] = [
                            'lab_id' => $lab->id,
                            'lab' => $lab->nama_lab,
                            'hari' => $h,
                            'jam_mulai' => $mulai,
                            'jam_selesai' => $selesai,
                            'label' => "{$lab->nama_lab} · {$h}, {$mulai}-{$selesai}",
                        ];
                    }
                }
            }
        }

        return $slot;
    }

    public static function tersedia(int $labId, string $hari, string $mulai, string $selesai): bool
    {
        foreach (self::kosong($hari, $labId) as $slot) {
            if ($slot['jam_mulai'] === $mulai && $slot['jam_selesai'] === $selesai) {
                return true;
            }
        }

        return false;
    }
}
