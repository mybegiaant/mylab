<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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
        $this->authorizeAkses($request, $transaksi);

        return view('transaksi.show', [
            't'    => $transaksi->load(['user.kelas', 'lab', 'pemroses']),
            'labs' => Lab::orderBy('nama_lab')->get(),
        ]);
    }

    public function create()
    {
        return view('transaksi.create', ['labs' => Lab::orderBy('nama_lab')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);
        $durasiMenit = $this->durasiMenit($validated);

        if (Transaksi::adaBentrok($validated['lab_id'], $validated['tanggal_pinjam'], $durasiMenit)) {
            throw ValidationException::withMessages(['tanggal_pinjam' => 'Lab sudah dipinjam pada waktu tersebut. Pilih waktu lain.']);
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

    public function update(Request $request, Transaksi $transaksi)
    {
        $this->authorizeAkses($request, $transaksi);

        $validated = $this->validateData($request);
        $durasiMenit = $this->durasiMenit($validated);

        if (Transaksi::adaBentrok($validated['lab_id'], $validated['tanggal_pinjam'], $durasiMenit, $transaksi->id)) {
            throw ValidationException::withMessages(['tanggal_pinjam' => 'Lab sudah dipinjam pada waktu tersebut. Pilih waktu lain.']);
        }

        $data = [
            'lab_id'         => $validated['lab_id'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'durasi_menit'   => $durasiMenit,
            'keperluan'      => $validated['keperluan'],
        ];

        // Pengajuan yang sudah diproses kembali menunggu jika diedit pemilik.
        if ($transaksi->status !== 'Menunggu Persetujuan' && $request->user()->id === $transaksi->user_id) {
            $data['status'] = 'Menunggu Persetujuan';
            $data['diproses_oleh'] = null;
            $data['diproses_pada'] = null;
        }

        $transaksi->update($data);

        return redirect()->route('transaksi.show', $transaksi)->with('success', 'Peminjaman berhasil diperbarui.');
    }

    public function destroy(Request $request, Transaksi $transaksi)
    {
        $this->authorizeAkses($request, $transaksi);
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Peminjaman berhasil dihapus.');
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate(['status' => ['required', Rule::in(Transaksi::STATUS)]]);

        if (! in_array($request->status, Transaksi::ALUR[$transaksi->status] ?? [])) {
            return back()->with('error', 'Perubahan status tidak valid.');
        }

        if ($request->status === 'Disetujui' && Transaksi::adaBentrok($transaksi->lab_id, $transaksi->tanggal_pinjam, (int) $transaksi->durasi_menit, $transaksi->id)) {
            $transaksi->update([
                'status'        => 'Ditolak',
                'diproses_oleh' => $request->user()->id,
                'diproses_pada' => now(),
            ]);

            return back()->with('error', 'Pengajuan ditolak otomatis karena bentrok dengan peminjaman yang sudah disetujui.');
        }

        $transaksi->update([
            'status'        => $request->status,
            'diproses_oleh' => $request->user()->id,
            'diproses_pada' => now(),
        ]);

        return back()->with('success', 'Status diubah menjadi ' . $request->status . '.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'lab_id'         => 'required|exists:labs,id',
            'tanggal_pinjam' => 'required|date_format:Y-m-d\TH:i|after:now',
            'durasi_jam'     => 'required|integer|min:0|max:12',
            'durasi_menit'   => 'required|integer|min:0|max:59',
            'keperluan'      => 'required|string|max:500',
        ]);
    }

    private function durasiMenit(array $validated): int
    {
        $durasiMenit = ((int) $validated['durasi_jam'] * 60) + (int) $validated['durasi_menit'];
        if ($durasiMenit < 15) {
            throw ValidationException::withMessages(['durasi_jam' => 'Durasi peminjaman minimal 15 menit.']);
        }

        return $durasiMenit;
    }

    private function authorizeAkses(Request $request, Transaksi $transaksi): void
    {
        abort_if(! $request->user()->isAdmin() && $transaksi->user_id !== $request->user()->id, 403);
    }
}