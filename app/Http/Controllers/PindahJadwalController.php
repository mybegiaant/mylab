<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Lab;
use App\Models\PindahJadwal;
use App\Support\JadwalWaktu;
use App\Support\SlotJadwal;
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

    public function create(Request $request)
    {
        $user = $request->user();
        abort_unless($user->bisaAjukanPindahJadwal(), 403, 'Hanya mahasiswa dengan kelas dan angkatan yang sesuai yang dapat mengajukan pindah jadwal.');

        $jadwals = Jadwal::with(['kelas', 'lab'])
            ->ruanganResmi()
            ->where('kelas_id', $user->kelas_id)
            ->where('angkatan', $user->angkatan)
            ->urutHari()
            ->get();

        $hari = $request->filled('hari') && in_array($request->hari, Jadwal::HARI, true)
            ? $request->hari
            : ($jadwals->first()?->hari ?? 'Senin');
        $labId = $request->filled('lab_id') ? (int) $request->lab_id : null;

        return view('pindah_jadwal.create', [
            'jadwals'  => $jadwals,
            'slots'    => SlotJadwal::kosong($hari, $labId),
            'labs'     => Lab::daftarRuangan(true),
            'hariList' => Jadwal::HARI,
            'filterHari' => $hari,
            'filterLab' => $labId,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user->bisaAjukanPindahJadwal(), 403, 'Hanya mahasiswa dengan kelas dan angkatan yang sesuai yang dapat mengajukan pindah jadwal.');

        $validated = $request->validate([
            'jadwal_asal_id'     => ['required', Rule::exists('jadwal', 'id')->where(fn ($q) => $q->where('kelas_id', $user->kelas_id)->where('angkatan', $user->angkatan))],
            'slot'               => ['nullable', 'string'],
            'lab_tujuan_id'      => ['nullable', 'integer', 'exists:labs,id'],
            'hari_tujuan'        => ['nullable', Rule::in(Jadwal::HARI)],
            'jam_mulai_tujuan'   => ['nullable', 'date_format:H:i'],
            'jam_selesai_tujuan' => ['nullable', 'date_format:H:i'],
            'alasan'             => 'required|string|max:500',
        ]);

        $dariSlot = $request->filled('slot');

        if ($dariSlot) {
            $bagian = explode('|', $validated['slot']);
            abort_unless(count($bagian) === 4, 422, 'Slot tujuan tidak valid.');
            [$labId, $hari, $mulai, $selesai] = $bagian;
        } else {
            $request->validate([
                'lab_tujuan_id'      => 'required|exists:labs,id',
                'hari_tujuan'        => 'required',
                'jam_mulai_tujuan'   => 'required',
                'jam_selesai_tujuan' => 'required|after:jam_mulai_tujuan',
            ]);
            $labId = $validated['lab_tujuan_id'];
            $hari = $validated['hari_tujuan'];
            $mulai = $validated['jam_mulai_tujuan'];
            $selesai = $validated['jam_selesai_tujuan'];
        }

        $lab = Lab::findOrFail($labId);
        if (! $lab->isRuanganResmi()) {
            $kunci = $dariSlot ? 'slot' : 'lab_tujuan_id';
            throw ValidationException::withMessages([$kunci => 'Ruangan tujuan hanya Lab 1 sampai Lab 5. Pilih ruangan lain.']);
        }
        if (! $lab->isAktif()) {
            $kunci = $dariSlot ? 'slot' : 'lab_tujuan_id';
            throw ValidationException::withMessages([$kunci => 'Lab tujuan tidak dapat dipinjam saat ini. Pilih slot lain.']);
        }

        if ($dariSlot && ! SlotJadwal::tersedia($lab->id, $hari, $mulai, $selesai)) {
            throw ValidationException::withMessages([
                'slot' => 'Slot ini tidak kosong berdasarkan salinan jadwal dan peminjaman yang disetujui. Pilih slot lain.',
            ]);
        }

        if (! $dariSlot) {
            $bentrok = PindahJadwal::bentrok($lab->id, $hari, $mulai, $selesai);
            if ($bentrok) {
                throw ValidationException::withMessages([
                    'jam_mulai_tujuan' => JadwalWaktu::pesanBentrok($bentrok),
                ]);
            }
        }

        PindahJadwal::create([
            'user_id'            => $user->id,
            'jadwal_asal_id'     => $validated['jadwal_asal_id'],
            'lab_tujuan_id'      => $lab->id,
            'hari_tujuan'        => $hari,
            'jam_mulai_tujuan'   => $mulai,
            'jam_selesai_tujuan' => $selesai,
            'alasan'             => $validated['alasan'],
            'status'             => 'Menunggu',
        ]);

        return redirect()->route('pindah-jadwal.index')
            ->with('success', 'Permintaan pindah jadwal berhasil dikirim.');
    }

    public function show(Request $request, PindahJadwal $pindahJadwal)
    {
        $this->authorizeAkses($request, $pindahJadwal);

        return view('pindah_jadwal.show', [
            'p'    => $pindahJadwal->load(['user.kelas', 'jadwalAsal.kelas', 'jadwalAsal.lab', 'labTujuan', 'pemroses', 'penyelesai']),
            'labs' => Lab::daftarRuangan(true),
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

        \Illuminate\Support\Facades\DB::transaction(function () use ($pindahJadwal, $request) {
            Jadwal::where('id', $pindahJadwal->jadwal_asal_id)->update([
                'lab_id'      => $pindahJadwal->lab_tujuan_id,
                'hari'        => $pindahJadwal->hari_tujuan,
                'jam_mulai'   => $pindahJadwal->jam_mulai_tujuan_label,
                'jam_selesai' => $pindahJadwal->jam_selesai_tujuan_label,
            ]);

            $pindahJadwal->update([
                'status'       => 'Selesai',
                'selesai_oleh' => $request->user()->id,
                'selesai_pada' => now(),
            ]);
        });

        return back()->with('success', 'Salinan jadwal diperbarui dan permintaan ditandai Selesai.');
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
