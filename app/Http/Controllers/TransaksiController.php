<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\Transaksi;
use App\Support\JadwalWaktu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $transaksis = Transaksi::with(['user', 'lab'])
            ->filter($request->only(['q', 'status', 'lab_id', 'kelas_id', 'dari', 'sampai']))
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->urut(null, 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', [
            'transaksis'   => $transaksis,
            'statusList'   => Transaksi::STATUS,
            'labs'         => Lab::orderBy('nama_lab')->get(),
            'pindahBaru'   => \App\Models\PindahJadwal::menunggu()->count(),
        ]);
    }

    public function create()
    {
        return view('transaksi.create', ['labs' => Lab::aktif()->orderBy('nama_lab')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);
        $durasiMenit = $this->durasiMenit($validated);
        $lab = Lab::findOrFail($validated['lab_id']);

        if (! $lab->isAktif()) {
            throw ValidationException::withMessages(['lab_id' => 'Lab ini tidak dapat dipinjam saat ini. Pilih lab lain.']);
        }

        $bentrok = Transaksi::bentrok(
            $lab->id,
            $validated['tanggal_pinjam'],
            $validated['jam_mulai'],
            $durasiMenit
        );

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai' => JadwalWaktu::pesanBentrok($bentrok),
            ]);
        }

        Transaksi::create([
            'user_id'        => $request->user()->id,
            'lab_id'         => $lab->id,
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'jam_mulai'      => $validated['jam_mulai'],
            'durasi_menit'   => $durasiMenit,
            'keperluan'      => $validated['keperluan'],
            'status'         => 'Menunggu',
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function show(Request $request, Transaksi $transaksi)
    {
        $this->authorizeAkses($request, $transaksi);

        return view('transaksi.show', [
            't'    => $transaksi->load(['user.kelas', 'lab', 'pemroses']),
            'labs' => Lab::aktif()->orderBy('nama_lab')->get(),
        ]);
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $this->authorizeAkses($request, $transaksi);
        abort_if($transaksi->status !== 'Menunggu', 403, 'Pengajuan yang sudah diproses tidak dapat diubah.');

        $validated = $this->validateData($request);
        $durasiMenit = $this->durasiMenit($validated);
        $lab = Lab::findOrFail($validated['lab_id']);

        if (! $lab->isAktif()) {
            throw ValidationException::withMessages(['lab_id' => 'Lab ini tidak dapat dipinjam saat ini. Pilih lab lain.']);
        }

        $bentrok = Transaksi::bentrok(
            $lab->id,
            $validated['tanggal_pinjam'],
            $validated['jam_mulai'],
            $durasiMenit,
            $transaksi->id
        );

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai' => JadwalWaktu::pesanBentrok($bentrok),
            ]);
        }

        $transaksi->update([
            'lab_id'         => $lab->id,
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'jam_mulai'      => $validated['jam_mulai'],
            'durasi_menit'   => $durasiMenit,
            'keperluan'      => $validated['keperluan'],
        ]);

        return redirect()->route('transaksi.show', $transaksi)->with('success', 'Peminjaman berhasil diperbarui.');
    }

    public function destroy(Request $request, Transaksi $transaksi)
    {
        $this->authorizeAkses($request, $transaksi);
        abort_if($transaksi->status !== 'Menunggu', 403, 'Pengajuan yang sudah diproses tidak dapat dihapus.');

        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Pengajuan berhasil dihapus.');
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status' => ['required', Rule::in(Transaksi::STATUS)],
        ]);

        if (! in_array($request->status, Transaksi::ALUR[$transaksi->status] ?? [], true)) {
            return back()->with('error', 'Perubahan status tidak valid.');
        }

        if ($request->status === 'Ditolak') {
            $validated = $request->validate([
                'alasan_penolakan' => 'required|string|max:500',
            ]);

            $transaksi->update([
                'status'           => 'Ditolak',
                'alasan_penolakan' => $validated['alasan_penolakan'],
                'diproses_oleh'    => $request->user()->id,
                'diproses_pada'    => now(),
            ]);

            return back()->with('success', 'Pengajuan ditolak.');
        }

        if ($request->status === 'Disetujui') {
            $bentrok = Transaksi::bentrok(
                $transaksi->lab_id,
                $transaksi->tanggal_pinjam,
                $transaksi->jam_mulai_label,
                (int) $transaksi->durasi_menit,
                $transaksi->id
            );

            if ($bentrok) {
                $alasan = 'Ditolak otomatis karena bentrok: ' . JadwalWaktu::pesanBentrok($bentrok);
                $transaksi->update([
                    'status'           => 'Ditolak',
                    'alasan_penolakan' => $alasan,
                    'diproses_oleh'    => $request->user()->id,
                    'diproses_pada'    => now(),
                ]);

                return back()->with('error', $alasan);
            }
        }

        $transaksi->update([
            'status'           => $request->status,
            'alasan_penolakan' => null,
            'diproses_oleh'    => $request->status === 'Selesai' ? $transaksi->diproses_oleh : $request->user()->id,
            'diproses_pada'    => $request->status === 'Selesai' ? $transaksi->diproses_pada : now(),
        ]);

        return back()->with('success', 'Status diubah menjadi ' . $request->status . '.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'lab_id'         => 'required|exists:labs,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'jam_mulai'      => 'required|date_format:H:i',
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
