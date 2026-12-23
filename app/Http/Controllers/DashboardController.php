<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Lab;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return $user->isAdmin() ? $this->admin() : $this->user($user);
    }

    private function admin()
    {
        $status = Transaksi::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $driver = Transaksi::query()->getConnection()->getDriverName();
        $expr = match ($driver) {
            'sqlite' => "strftime('%Y-%m', tanggal_pinjam)",
            'pgsql' => "to_char(tanggal_pinjam, 'YYYY-MM')",
            default => "DATE_FORMAT(tanggal_pinjam, '%Y-%m')",
        };

        $bulanan = Transaksi::selectRaw("{$expr} as bulan, count(*) as total")
            ->where('tanggal_pinjam', '>=', now()->startOfMonth()->subMonths(5))
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $tren = collect(range(5, 0))->mapWithKeys(function ($i) use ($bulanan) {
            $bulan = now()->startOfMonth()->subMonths($i);

            return [$bulan->format('M Y') => $bulanan[$bulan->format('Y-m')] ?? 0];
        });

        return view('dashboard.admin', [
            'totalTransaksi' => $status->sum(),
            'rekapStatus'    => collect(Transaksi::STATUS)->mapWithKeys(fn ($s) => [$s => $status[$s] ?? 0]),
            'tren'           => $tren,
            'totalLab'       => Lab::count(),
            'totalUser'      => User::where('role', 'user')->count(),
            'perluTindakan'  => Transaksi::with(['user', 'lab'])
                ->where('status', 'Menunggu Persetujuan')->oldest('tanggal_pinjam')->take(5)->get(),
            'aktivitas'      => Transaksi::with(['user', 'lab', 'pemroses'])
                ->whereNotNull('diproses_pada')->latest('diproses_pada')->take(5)->get(),
            'disetujuiGlobal' => Transaksi::with(['user', 'lab'])
                ->disetujui()->where('tanggal_pinjam', '>=', now()->startOfDay())
                ->oldest('tanggal_pinjam')->take(8)->get(),
        ]);
    }

    private function user(User $user)
    {
        return view('dashboard.user', [
            'menunggu'    => $user->transaksis()->where('status', 'Menunggu Persetujuan')->count(),
            'disetujui'   => $user->transaksis()->where('status', 'Disetujui')->count(),
            'ditolak'     => $user->transaksis()->where('status', 'Ditolak')->count(),
            'terbaru'     => $user->transaksis()->with('lab')->latest()->take(5)->get(),
            'jadwalKelas' => $user->kelas_id
                ? Jadwal::with('lab')->where('kelas_id', $user->kelas_id)->urutHari()->get()
                : collect(),
            'disetujuiGlobal' => Transaksi::with(['user', 'lab'])
                ->disetujui()->where('tanggal_pinjam', '>=', now()->startOfDay())
                ->oldest('tanggal_pinjam')->take(8)->get(),
        ]);
    }
}