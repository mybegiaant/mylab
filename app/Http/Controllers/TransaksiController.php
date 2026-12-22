<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransaksiController extends Controller
{
    private const STATUS = ['Menunggu Persetujuan', 'Disetujui', 'Ditolak', 'Selesai'];

    public function index(Request $request)
    {
        $user = $request->user();

        $transaksis = Transaksi::with(['user', 'lab'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($query) use ($request) {
                $kw = $request->q;
                $query->where(function ($w) use ($kw) {
                    $w->where('keperluan', 'like', "%{$kw}%")
                      ->orWhereHas('lab', fn ($l) => $l->where('nama_lab', 'like', "%{$kw}%"))
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$kw}%"));
                });
            })
            ->latest('tanggal_pinjam')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', [
            'transaksis' => $transaksis,
            'statusList' => self::STATUS,
        ]);
    }

    public function create()
    {
        return view('transaksi.create', ['labs' => Lab::orderBy('nama_lab')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lab_id'         => 'required|exists:labs,id',
            'tanggal_pinjam' => 'required|date_format:Y-m-d\TH:i|after:now',
            'keperluan'      => 'required|string|max:500',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['status']  = 'Menunggu Persetujuan';

        Transaksi::create($validated);

        return redirect()->route('transaksi.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status' => ['required', Rule::in(['Disetujui', 'Ditolak', 'Selesai'])],
        ]);

        $diizinkan = [
            'Menunggu Persetujuan' => ['Disetujui', 'Ditolak'],
            'Disetujui'            => ['Selesai'],
        ];

        if (! in_array($request->status, $diizinkan[$transaksi->status] ?? [])) {
            return back()->with('error', 'Perubahan status tidak valid.');
        }

        $transaksi->update(['status' => $request->status]);

        return back()->with('success', 'Status diubah menjadi ' . $request->status . '.');
    }
}