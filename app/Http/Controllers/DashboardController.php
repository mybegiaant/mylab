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

        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'totalUser'   => User::where('role', 'user')->count(),
                'totalLab'    => Lab::count(),
                'totalJadwal' => Jadwal::count(),
                'menunggu'    => Transaksi::where('status', 'Menunggu Persetujuan')->count(),
                'terbaru'     => Transaksi::with(['user', 'lab'])->latest()->take(5)->get(),
            ]);
        }

        $jadwalKelas = collect();
        if ($user->kelas_id) {
            $jadwalKelas = Jadwal::with('lab')
                ->where('kelas_id', $user->kelas_id)
                ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
                ->orderBy('jam_mulai')
                ->get();
        }

        return view('dashboard.user', [
            'menunggu'    => $user->transaksis()->where('status', 'Menunggu Persetujuan')->count(),
            'disetujui'   => $user->transaksis()->where('status', 'Disetujui')->count(),
            'ditolak'     => $user->transaksis()->where('status', 'Ditolak')->count(),
            'terbaru'     => $user->transaksis()->with('lab')->latest()->take(5)->get(),
            'jadwalKelas' => $jadwalKelas,
        ]);
    }
}