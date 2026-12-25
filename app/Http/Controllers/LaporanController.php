<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Lab;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends Controller
{
    private const FILTER = ['q', 'status', 'lab_id', 'kelas_id', 'dari', 'sampai'];

    public function index(Request $request)
    {
        $dasar = $this->dasar($request);

        return view('laporan.index', $this->ringkasan($dasar) + [
            'transaksis' => (clone $dasar)->with(['user.kelas', 'lab'])
                ->urut($request->sort, $request->arah)
                ->paginate(10)
                ->withQueryString(),
            'labs'       => Lab::orderBy('nama_lab')->get(),
            'kelas'      => Kelas::orderBy('nama')->get(),
            'periode'    => $this->periode($request),
            'dibuat'     => now(),
        ]);
    }

    public function pdf(Request $request)
    {
        $dasar = $this->dasar($request);

        return Pdf::loadView('laporan.pdf', $this->ringkasan($dasar) + [
            'transaksis' => $this->semuaBaris($dasar, $request),
            'periode'    => $this->periode($request),
            'dibuat'     => now(),
        ])->setPaper('a4', 'landscape')->download($this->namaFile('pdf'));
    }

    public function excel(Request $request)
    {
        $rows = $this->semuaBaris($this->dasar($request), $request);

        $book = new Spreadsheet();
        $ws = $book->getActiveSheet();
        $ws->setTitle('Laporan');
        $ws->setCellValue('A1', 'Laporan Peminjaman Laboratorium');
        $ws->setCellValue('A2', 'Periode: ' . $this->periode($request));
        $ws->setCellValue('A3', 'Dibuat: ' . now()->format('d/m/Y H:i'));
        $ws->fromArray(['No', 'Tanggal', 'Jam', 'Durasi', 'Peminjam', 'Kelas', 'Lab', 'Keperluan', 'Status', 'Diproses oleh'], null, 'A5');
        $ws->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $ws->getStyle('A5:J5')->getFont()->setBold(true);

        $baris = $rows->map(fn ($t, $i) => [
            $i + 1,
            $t->tanggal_pinjam->format('d/m/Y'),
            $t->jam_label,
            $t->durasi_label,
            $t->user->name ?? $t->user->email,
            $t->user->kelas?->label ?? '-',
            $t->lab->nama_lab,
            $t->keperluan,
            $t->status,
            $t->pemroses?->name ?? '-',
        ])->all();

        if ($baris) {
            $ws->fromArray($baris, null, 'A6');
        }

        foreach (range('A', 'J') as $kolom) {
            $ws->getColumnDimension($kolom)->setAutoSize(true);
        }

        return response()->streamDownload(
            fn () => (new Xlsx($book))->save('php://output'),
            $this->namaFile('xlsx'),
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    private function dasar(Request $request): Builder
    {
        $request->validate([
            'dari'     => 'nullable|date',
            'sampai'   => 'nullable|date|after_or_equal:dari',
            'status'   => ['nullable', Rule::in(Transaksi::STATUS)],
            'lab_id'   => 'nullable|exists:labs,id',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        return Transaksi::filter($request->only(self::FILTER));
    }

    private function semuaBaris(Builder $dasar, Request $request)
    {
        return (clone $dasar)->with(['user.kelas', 'lab', 'pemroses'])
            ->urut($request->sort, $request->arah)
            ->get();
    }

    private function ringkasan(Builder $dasar): array
    {
        $status = (clone $dasar)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $perLab = (clone $dasar)->selectRaw('lab_id, count(*) as total')->groupBy('lab_id')->pluck('total', 'lab_id');

        return [
            'total'       => $status->sum(),
            'rekapStatus' => collect(Transaksi::STATUS)->mapWithKeys(fn ($s) => [$s => $status[$s] ?? 0]),
            'rekapLab'    => Lab::orderBy('nama_lab')->get()->mapWithKeys(fn ($l) => [$l->nama_lab => $perLab[$l->id] ?? 0]),
        ];
    }

    private function periode(Request $request): string
    {
        $dari = $request->filled('dari') ? Carbon::parse($request->dari)->format('d/m/Y') : null;
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->format('d/m/Y') : null;

        return match (true) {
            $dari && $sampai => "{$dari} - {$sampai}",
            (bool) $dari     => "Sejak {$dari}",
            (bool) $sampai   => "Sampai {$sampai}",
            default          => 'Semua periode',
        };
    }

    private function namaFile(string $ekstensi): string
    {
        return 'laporan-peminjaman-' . now()->format('Ymd-His') . '.' . $ekstensi;
    }
}
