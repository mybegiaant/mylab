<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Lab;
use App\Support\JadwalCsvImporter;
use App\Support\JadwalWaktu;
use App\Support\SlotJadwal;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    private const INFOJADWAL = 'https://infolab-ung.github.io/infojadwal';

    public function index(Request $request): View
    {
        $filter = $request->only(['q', 'prodi', 'jenis', 'lab_id', 'hari', 'kelas_id', 'tampilan']);
        $tampilan = in_array($filter['tampilan'] ?? '', ['tabel', 'grid', 'kelas'], true)
            ? $filter['tampilan']
            : 'tabel';
        $filter['tampilan'] = $tampilan;

        $jenisKosong = strtolower((string) ($filter['jenis'] ?? '')) === 'kosong';
        $labs = Lab::daftarRuangan();
        $slotKosong = collect();
        $jadwals = null;

        if ($jenisKosong) {
            $slotKosong = collect(SlotJadwal::kosong(
                $filter['hari'] ?? null,
                ! empty($filter['lab_id']) ? (int) $filter['lab_id'] : null
            ));
            $totalTampil = $slotKosong->count();
        } else {
            $jadwals = Jadwal::with(['kelas', 'lab'])
                ->ruanganResmi()
                ->filter($filter)
                ->urutHari()
                ->paginate(20)
                ->withQueryString();
            $totalTampil = $jadwals->total();
        }

        return view('jadwal.index', [
            'urlInfojadwal' => self::INFOJADWAL,
            'jadwals' => $jadwals,
            'slotKosong' => $slotKosong,
            'jenisKosong' => $jenisKosong,
            'tampilan' => $tampilan,
            'labs' => $labs,
            'hariList' => Jadwal::HARI,
            'hariIni' => JadwalWaktu::hariDariTanggal(now()->toDateString()),
            'filter' => $filter,
            'total' => Jadwal::ruanganResmi()->count(),
            'totalTampil' => $totalTampil,
        ]);
    }

    public function imporForm(): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('jadwal.impor', ['urlInfojadwal' => self::INFOJADWAL]);
    }

    public function impor(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        if ($request->input('sumber') === 'bawaan') {
            $path = base_path('data/jadwal.csv');
        } else {
            $request->validate([
                'berkas' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
            ]);
            $path = $request->file('berkas')->getRealPath();
        }

        $hasil = (new JadwalCsvImporter)->impor($path);

        return redirect()->route('jadwal.index')
            ->with('success', "Impor selesai: {$hasil['baris']} baris jadwal dari CSV. Total salinan jadwal: {$hasil['jadwal']}.");
    }
}
