<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari'   => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
            'status' => 'nullable|in:Menunggu Persetujuan,Disetujui,Ditolak,Selesai',
        ]);

        $transaksis = Transaksi::with(['user.kelas', 'lab'])
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal_pinjam', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal_pinjam', '<=', $request->sampai))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderBy('tanggal_pinjam')
            ->get();

        $rekap = $transaksis->groupBy('status')->map->count();

        return view('laporan.index', compact('transaksis', 'rekap'));
    }
}