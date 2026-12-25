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
            'totalLab'       => Lab::ruanganResmi()->count(),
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
        $filter = $request->only(['q', 'prodi', 'jenis', 'lab_id', 'hari', 'kelas_id', 'tampilan']);
        $tampilan = in_array($filter['tampilan'] ?? '', ['tabel', 'grid', 'kelas'], true)
            ? $filter['tampilan']
            : 'tabel';
        $filter['tampilan'] = $tampilan;
        $jenisKosong = strtolower((string) ($filter['jenis'] ?? '')) === 'kosong';
        $slotKosong = collect();

        if ($jenisKosong) {
            $slotKosong = collect(\App\Support\SlotJadwal::kosong(
                $filter['hari'] ?? null,
                ! empty($filter['lab_id']) ? (int) $filter['lab_id'] : null
            ));
            $jadwals = collect();
        } else {
            $jadwals = Jadwal::with(['kelas', 'lab'])
                ->ruanganResmi()
                ->filter($filter)
                ->urutHari()
                ->take(15)
                ->get();
        }
        $totalTampil = $jenisKosong ? $slotKosong->count() : $jadwals->count();

        return view('dashboard.user', [
            'menunggu'    => $user->transaksis()->where('status', 'Menunggu')->count(),
            'disetujui'   => $user->transaksis()->whereIn('status', ['Disetujui', 'Selesai'])->count(),
            'ditolak'     => $user->transaksis()->where('status', 'Ditolak')->count(),
            'terbaru'     => $user->transaksis()->with('lab')->latest()->take(5)->get(),
            'pindahSaya'  => $user->pindahJadwals()->with(['jadwalAsal.kelas', 'labTujuan'])->latest()->take(5)->get(),
            'disetujuiGlobal' => Transaksi::with(['user', 'lab'])
                ->whereHas('lab', fn ($q) => $q->ruanganResmi())
                ->whereIn('status', ['Disetujui', 'Selesai'])
                ->where('tanggal_pinjam', '>=', now()->startOfDay())
                ->oldest('tanggal_pinjam')->oldest('jam_mulai')->take(8)->get(),
            'jadwals'      => $jadwals,
            'slotKosong'   => $slotKosong,
            'jenisKosong'  => $jenisKosong,
            'tampilan'     => $tampilan,
            'totalTampil'  => $totalTampil,
            'filter'       => $filter,
            'hariList'     => Jadwal::HARI,
            'hariIni'      => \App\Support\JadwalWaktu::hariDariTanggal(now()->toDateString()),
            'labs'         => Lab::daftarRuangan(),
            'kelas'        => Kelas::orderBy('nama')->get(),
        ]);
    }
}
