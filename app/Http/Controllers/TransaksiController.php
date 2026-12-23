<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $transaksis = Transaksi::with(['user', 'lab'])
            ->filter($request->only(['q', 'status']))
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->urut(null, 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', [
            'transaksis' => $transaksis,
            'statusList' => Transaksi::STATUS,
        ]);
    }

    public function show(Request $request, Transaksi $transaksi)
    {
        abort_if(
            ! $request->user()->isAdmin() && $transaksi->user_id !== $request->user()->id,
            403
        );

        return view('transaksi.show', [
            't' => $transaksi->load(['user.kelas', 'lab', 'pemroses']),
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
            'durasi_jam'     => 'required|integer|min:0|max:12',
            'durasi_menit'   => 'required|integer|min:0|max:59',
            'keperluan'      => 'required|string|max:500',
        ]);

        $durasiMenit = ((int) $validated['durasi_jam'] * 60) + (int) $validated['durasi_menit'];
        if ($durasiMenit < 15) {
            return back()->withInput()->withErrors(['durasi_jam' => 'Durasi peminjaman minimal 15 menit.']);
        }

        Transaksi::create([
            'user_id'        => $request->user()->id,
            'lab_id'         => $validated['lab_id'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'durasi_menit'   => $durasiMenit,
            'keperluan'      => $validated['keperluan'],
            'status'         => 'Menunggu Persetujuan',
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate(['status' => ['required', Rule::in(Transaksi::STATUS)]]);

        if (! in_array($request->status, Transaksi::ALUR[$transaksi->status] ?? [])) {
            return back()->with('error', 'Perubahan status tidak valid.');
        }

        $transaksi->update([
            'status'        => $request->status,
            'diproses_oleh' => $request->user()->id,
            'diproses_pada' => now(),
        ]);

        return back()->with('success', 'Status diubah menjadi ' . $request->status . '.');
    }
}