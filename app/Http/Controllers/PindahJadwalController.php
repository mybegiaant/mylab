<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Lab;
use App\Models\PindahJadwal;
use App\Support\JadwalWaktu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PindahJadwalController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $pindahs = PindahJadwal::with(['user.kelas', 'jadwalAsal.kelas', 'labTujuan'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pindah_jadwal.index', [
            'pindahs'   => $pindahs,
            'statusList' => PindahJadwal::STATUS,
        ]);
    }

    public function create()
    {
        $user = auth()->user();
        abort_unless($user->bisaAjukanPindahJadwal(), 403, 'Hanya mahasiswa dengan kelas dan angkatan yang sesuai yang dapat mengajukan pindah jadwal.');

        $jadwals = Jadwal::with(['kelas', 'lab'])
            ->where('kelas_id', $user->kelas_id)
            ->where('angkatan', $user->angkatan)
            ->urutHari()
            ->get();

        if ($jadwals->isEmpty()) {
            return view('pindah_jadwal.create', [
                'jadwals'  => $jadwals,
                'labs'     => Lab::aktif()->orderBy('nama_lab')->get(),
                'hariList' => Jadwal::HARI,
            ])->with('error', 'Belum ada jadwal kelas Anda di salinan infojadwal.');
        }

        return view('pindah_jadwal.create', [
            'jadwals'  => $jadwals,
            'labs'     => Lab::aktif()->orderBy('nama_lab')->get(),
            'hariList' => Jadwal::HARI,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user->bisaAjukanPindahJadwal(), 403, 'Hanya mahasiswa dengan kelas dan angkatan yang sesuai yang dapat mengajukan pindah jadwal.');

        $validated = $request->validate([
            'jadwal_asal_id'      => ['required', Rule::exists('jadwal', 'id')->where(fn ($q) => $q->where('kelas_id', $user->kelas_id)->where('angkatan', $user->angkatan))],
            'lab_tujuan_id'       => 'required|exists:labs,id',
            'hari_tujuan'         => ['required', Rule::in(Jadwal::HARI)],
            'jam_mulai_tujuan'    => 'required|date_format:H:i',
            'jam_selesai_tujuan'  => 'required|date_format:H:i|after:jam_mulai_tujuan',
            'alasan'              => 'required|string|max:500',
        ]);

        $lab = Lab::findOrFail($validated['lab_tujuan_id']);
        if (! $lab->isAktif()) {
            throw ValidationException::withMessages(['lab_tujuan_id' => 'Lab tujuan tidak dapat dipinjam saat ini. Pilih lab lain.']);
        }

        $bentrok = PindahJadwal::bentrok(
            $lab->id,
            $validated['hari_tujuan'],
            $validated['jam_mulai_tujuan'],
            $validated['jam_selesai_tujuan']
        );

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai_tujuan' => JadwalWaktu::pesanBentrok($bentrok),
            ]);
        }

        PindahJadwal::create($validated + [
            'user_id' => $user->id,
            'status'  => 'Menunggu',
        ]);

        return redirect()->route('pindah-jadwal.index')
            ->with('success', 'Permintaan pindah jadwal berhasil dikirim.');
    }

    public function show(Request $request, PindahJadwal $pindahJadwal)
    {
        $this->authorizeAkses($request, $pindahJadwal);

        return view('pindah_jadwal.show', [
            'p'    => $pindahJadwal->load(['user.kelas', 'jadwalAsal.kelas', 'jadwalAsal.lab', 'labTujuan', 'pemroses', 'penyelesai']),
            'labs' => Lab::aktif()->orderBy('nama_lab')->get(),
            'hariList' => Jadwal::HARI,
        ]);
    }

    public function updateStatus(Request $request, PindahJadwal $pindahJadwal)
    {
        $request->validate(['status' => ['required', Rule::in(PindahJadwal::STATUS)]]);

        if (! in_array($request->status, PindahJadwal::ALUR[$pindahJadwal->status] ?? [], true)) {
            return back()->with('error', 'Perubahan status tidak valid.');
        }

        if ($request->status === 'Ditolak') {
            $validated = $request->validate(['alasan_penolakan' => 'required|string|max:500']);

            $pindahJadwal->update([
                'status'           => 'Ditolak',
                'alasan_penolakan' => $validated['alasan_penolakan'],
                'diproses_oleh'    => $request->user()->id,
                'diproses_pada'    => now(),
            ]);

            return back()->with('success', 'Permintaan pindah jadwal ditolak.');
        }

        if ($request->status === 'Disetujui') {
            $bentrok = PindahJadwal::bentrok(
                $pindahJadwal->lab_tujuan_id,
                $pindahJadwal->hari_tujuan,
                $pindahJadwal->jam_mulai_tujuan_label,
                $pindahJadwal->jam_selesai_tujuan_label,
                $pindahJadwal->id
            );

            if ($bentrok) {
                $alasan = 'Ditolak otomatis karena bentrok: ' . JadwalWaktu::pesanBentrok($bentrok);
                $pindahJadwal->update([
                    'status'           => 'Ditolak',
                    'alasan_penolakan' => $alasan,
                    'diproses_oleh'    => $request->user()->id,
                    'diproses_pada'    => now(),
                ]);

                return back()->with('error', $alasan);
            }
        }

        $pindahJadwal->update([
            'status'           => $request->status,
            'alasan_penolakan' => null,
            'diproses_oleh'    => $request->user()->id,
            'diproses_pada'    => now(),
        ]);

        return back()->with('success', 'Permintaan disetujui. Ubah jadwal di infojadwal dan perbarui salinan jadwal, lalu tandai Selesai.');
    }

    public function selesai(Request $request, PindahJadwal $pindahJadwal)
    {
        abort_if($pindahJadwal->status !== 'Disetujui', 403, 'Hanya permintaan yang disetujui yang dapat ditandai selesai.');

        $pindahJadwal->update([
            'status'       => 'Selesai',
            'selesai_oleh' => $request->user()->id,
            'selesai_pada' => now(),
        ]);

        return back()->with('success', 'Permintaan pindah jadwal ditandai Selesai.');
    }

    public function destroy(Request $request, PindahJadwal $pindahJadwal)
    {
        $this->authorizeAkses($request, $pindahJadwal);
        abort_if($pindahJadwal->status !== 'Menunggu', 403, 'Permintaan yang sudah diproses tidak dapat dihapus.');

        $pindahJadwal->delete();

        return redirect()->route('pindah-jadwal.index')->with('success', 'Permintaan berhasil dihapus.');
    }

    private function authorizeAkses(Request $request, PindahJadwal $pindahJadwal): void
    {
        abort_if(! $request->user()->isAdmin() && $pindahJadwal->user_id !== $request->user()->id, 403);
    }
}
