<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class JadwalWaktu
{
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public static function hariDariTanggal($tanggal): string
    {
        $carbon = Carbon::parse($tanggal);

        return self::HARI[($carbon->dayOfWeek + 6) % 7];
    }

    public static function menit(string $jam): int
    {
        [$jam, $menit] = array_map('intval', explode(':', substr($jam, 0, 5)));

        return ($jam * 60) + $menit;
    }

    public static function beririsan(string $mulaiA, string $selesaiA, string $mulaiB, string $selesaiB): bool
    {
        return self::menit($mulaiA) < self::menit($selesaiB)
            && self::menit($selesaiA) > self::menit($mulaiB);
    }

    public static function jamSelesai(string $jamMulai, int $durasiMenit): string
    {
        return Carbon::parse($jamMulai)->addMinutes($durasiMenit)->format('H:i');
    }

    public static function rentang(string $mulai, string $selesai): string
    {
        return substr($mulai, 0, 5) . ' - ' . substr($selesai, 0, 5);
    }

    public static function pesanBentrok(array $bentrok): string
    {
        $daftar = collect($bentrok)
            ->map(fn ($b) => "• {$b['jenis']}: {$b['keterangan']}")
            ->implode("\n");

        return "Jadwal bertabrakan dengan:\n{$daftar}\nSilakan pilih jam atau lab lain.";
    }
}
