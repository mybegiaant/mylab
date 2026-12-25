<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Lab;
use App\Models\PindahJadwal;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return $user->isAdmin() ? $this->admin() : $this->user($user, $request);
    }

    private function admin()
    {
        $status = Transaksi::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $disetujuiGlobal = Transaksi::with(['user', 'lab'])
            ->whereIn('status', ['Disetujui', 'Selesai'])
            ->where('tanggal_pinjam', '>=', now()->startOfDay())
            ->oldest('tanggal_pinjam')->oldest('jam_mulai')->take(10)->get();

        return view('dashboard.admin', [
            'totalTransaksi' => $status->sum(),
            'rekapStatus'    => collect(Transaksi::STATUS)->mapWithKeys(fn ($s) => [$s => $status[$s] ?? 0]),
            'pindahMenunggu' => PindahJadwal::menunggu()->count(),
            'totalLab'       => Lab::count(),
            'totalUser'      => User::whereIn('role', ['mahasiswa', 'dosen'])->count(),
            'perluTindakan'  => Transaksi::with(['user', 'lab'])
                ->where('status', 'Menunggu')->oldest('tanggal_pinjam')->take(5)->get(),
            'pindahTindakan' => PindahJadwal::with(['user', 'jadwalAsal.kelas', 'labTujuan'])
                ->menunggu()->oldest()->take(5)->get(),
            'aktivitas'      => Transaksi::with(['user', 'lab', 'pemroses'])
                ->whereNotNull('diproses_pada')->latest('diproses_pada')->take(5)->get(),
            'disetujuiGlobal' => $disetujuiGlobal,
        ]);
    }

    private function user(User $user, Request $request)
    {
        $jadwals = Jadwal::with(['kelas', 'lab'])
            ->filter($request->only(['q', 'lab_id', 'hari', 'kelas_id']))
            ->urutHari()
            ->take(15)
            ->get();

        return view('dashboard.user', [
            'menunggu'    => $user->transaksis()->where('status', 'Menunggu')->count(),
            'disetujui'   => $user->transaksis()->whereIn('status', ['Disetujui', 'Selesai'])->count(),
            'ditolak'     => $user->transaksis()->where('status', 'Ditolak')->count(),
            'terbaru'     => $user->transaksis()->with('lab')->latest()->take(5)->get(),
            'pindahSaya'  => $user->pindahJadwals()->with(['jadwalAsal.kelas', 'labTujuan'])->latest()->take(5)->get(),
            'disetujuiGlobal' => Transaksi::with(['user', 'lab'])
                ->whereIn('status', ['Disetujui', 'Selesai'])
                ->where('tanggal_pinjam', '>=', now()->startOfDay())
                ->oldest('tanggal_pinjam')->oldest('jam_mulai')->take(8)->get(),
            'jadwals'      => $jadwals,
            'hariList'     => Jadwal::HARI,
            'labs'         => Lab::orderBy('nama_lab')->get(),
            'kelas'        => Kelas::orderBy('nama')->get(),
        ]);
    }
}
