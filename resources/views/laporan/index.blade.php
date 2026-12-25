@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
        <div>
            <span class="my-accent-line mb-2"></span>
            <h1 class="my-page-title mb-1">Laporan Peminjaman Laboratorium</h1>
            <p class="my-muted mb-0">Periode: <strong>{{ $periode }}</strong> · Dibuat: {{ $dibuat->format('d/m/Y H:i') }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('laporan.pdf', request()->except('page')) }}" class="my-btn my-btn-outline">Ekspor PDF</a>
            <a href="{{ route('laporan.excel', request()->except('page')) }}" class="my-btn my-btn-primary">Ekspor Excel</a>
        </div>
    </div>

    <details class="my-sheet-detail my-filter-card my-card" @if (request()->anyFilled(['q', 'status', 'lab_id', 'kelas_id', 'dari', 'sampai'])) open @endif>
        <summary class="my-chip">
            <span class="material-symbols-rounded" aria-hidden="true">filter_list</span> Filter
            @if (request()->anyFilled(['q', 'status', 'lab_id', 'kelas_id', 'dari', 'sampai']))
                <span class="material-symbols-rounded" aria-hidden="true">check_circle</span>
            @endif
        </summary>
        <div class="my-sheet-body">
            <div class="my-sheet-head">
                <h2 class="my-sheet-title">Filter Laporan</h2>
                <button type="button" class="my-chip my-chip-sm my-sheet-close" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
            </div>
            <form method="GET" action="{{ route('laporan.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="my-label" for="q">Cari</label>
                    <input type="search" id="q" name="q" value="{{ request('q') }}" class="my-input" placeholder="Keperluan, lab, atau peminjam...">
                </div>
                <div class="col-6 col-md-2">
                    <label class="my-label" for="dari">Dari</label>
                    <input type="date" name="dari" id="dari" value="{{ request('dari') }}"
                           class="my-input @error('dari') is-invalid @enderror">
                    @error('dari') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-6 col-md-2">
                    <label class="my-label" for="sampai">Sampai</label>
                    <input type="date" name="sampai" id="sampai" value="{{ request('sampai') }}"
                           class="my-input @error('sampai') is-invalid @enderror">
                    @error('sampai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 col-md-4">
                    <label class="my-label" for="status">Status</label>
                    <select name="status" id="status" class="my-select">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Transaksi::STATUS as $s)
                            <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="my-label" for="lab_id">Laboratorium</label>
                    <select name="lab_id" id="lab_id" class="my-select">
                        <option value="">Semua lab</option>
                        @foreach ($labs as $l)
                            <option value="{{ $l->id }}" @selected(request('lab_id') == $l->id)>{{ $l->nama_lab }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="my-label" for="kelas_id">Kelas peminjam</label>
                    <select name="kelas_id" id="kelas_id" class="my-select">
                        <option value="">Semua kelas</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="submit" class="my-btn my-btn-primary flex-fill">Tampilkan</button>
                    <a href="{{ route('laporan.index') }}" class="my-btn my-btn-tonal">Reset</a>
                </div>
            </form>
        </div>
    </details>

    <div class="row g-3">
        <div class="col-6 col-md-2">
            <div class="my-card text-bg-blue h-100" style="padding:18px">
                <div class="fs-3 fw-bold">{{ $total }}</div><div class="small fw-semibold">Total</div>
            </div>
        </div>
        @foreach (['Menunggu' => 'stone', 'Disetujui' => 'blue', 'Ditolak' => 'scarlet', 'Selesai' => 'selesai'] as $s => $warna)
            <div class="col-6 col-md-2">
                <div class="my-card text-bg-{{ $warna }} h-100" style="padding:18px">
                    <div class="fs-3 fw-bold">{{ $rekapStatus[$s] }}</div><div class="small fw-semibold">{{ $s }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-md-5">
            <div class="my-card h-100">
                <h2 class="mb-2" style="font-size:18px">Rekap status</h2>
                <table class="table table-sm mt-2 mb-0">
                    @foreach ($rekapStatus as $s => $n)
                        <tr><td>{{ $s }}</td><td class="text-end fw-semibold">{{ $n }}</td></tr>
                    @endforeach
                </table>
            </div>
        </div>
        <div class="col-md-7">
            <div class="my-card h-100">
                <h2 class="mb-2" style="font-size:18px">Rekap per laboratorium</h2>
                <table class="table table-sm mt-2 mb-0">
                    @foreach ($rekapLab as $nama => $n)
                        <tr><td>{{ $nama }}</td><td class="text-end fw-semibold">{{ $n }}</td></tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>

    @if ($transaksis->isEmpty())
        <div class="my-kosong">
            <p class="mb-0">Tidak ada data yang cocok dengan filter ini.</p>
        </div>
    @else
        <div class="my-card my-table-desktop" style="padding:0;overflow:hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>@include('laporan._urut', ['kolom' => 'tanggal', 'label' => 'Tanggal'])</th>
                            <th>Jam / Durasi</th>
                            <th>@include('laporan._urut', ['kolom' => 'peminjam', 'label' => 'Peminjam'])</th>
                            <th>Kelas</th>
                            <th>@include('laporan._urut', ['kolom' => 'lab', 'label' => 'Lab'])</th>
                            <th>Keperluan</th>
                            <th>@include('laporan._urut', ['kolom' => 'status', 'label' => 'Status'])</th>
                            <th class="pe-4">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksis as $t)
                            <tr>
                                <td class="ps-4">{{ $transaksis->firstItem() + $loop->index }}</td>
                                <td>{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td>{{ $t->jam_label }} <small class="my-muted">({{ $t->durasi_label }})</small></td>
                                <td>{{ $t->user->name ?? $t->user->email }}</td>
                                <td>{{ $t->user->kelas?->label ?? '-' }}</td>
                                <td>{{ $t->lab->nama_lab }}</td>
                                <td>{{ $t->keperluan }}</td>
                                <td>@include('transaksi._status', ['status' => $t->status])</td>
                                <td class="pe-4"><a href="{{ route('transaksi.show', $t) }}" class="my-btn my-btn-outline">Lihat</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="my-mobile-list">
            @foreach ($transaksis as $t)
                <div class="my-card" style="margin-bottom:0">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        @include('transaksi._status', ['status' => $t->status])
                        <span class="my-muted">{{ $t->tanggal_pinjam->format('d/m/Y') }}</span>
                    </div>
                    <div class="fw-semibold fs-5">{{ $t->lab->nama_lab }}</div>
                    <div class="my-muted">{{ $t->jam_label }} ({{ $t->durasi_label }})</div>
                    <div class="my-muted">{{ $t->user->name ?? $t->user->email }}{{ $t->user->kelas ? ' · ' . $t->user->kelas->label : '' }}</div>
                    <div class="my-muted">{{ $t->keperluan }}</div>
                    <details class="my-sheet-detail mt-3">
                        <summary class="my-btn my-btn-tonal w-100">Lihat Detail</summary>
                        <div class="my-sheet-body my-stack">
                            <div class="my-sheet-head">
                                <h2 class="my-sheet-title">Detail Peminjaman #{{ $t->id }}</h2>
                                <button type="button" class="my-chip my-chip-sm my-sheet-close" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
                            </div>
                            <dl class="my-detail-list">
                                <dt>Lab</dt><dd>{{ $t->lab->nama_lab }}</dd>
                                <dt>Tanggal</dt><dd>{{ $t->tanggal_pinjam->format('d/m/Y') }}</dd>
                                <dt>Jam</dt><dd>{{ $t->jam_label }} ({{ $t->durasi_label }})</dd>
                                <dt>Peminjam</dt><dd>{{ $t->user->name ?? $t->user->email }}</dd>
                                <dt>Kelas</dt><dd>{{ $t->user->kelas?->label ?? '-' }}</dd>
                                <dt>Keperluan</dt><dd>{{ $t->keperluan }}</dd>
                            </dl>
                            <a href="{{ route('transaksi.show', $t) }}" class="my-btn my-btn-outline w-100">Buka Halaman Detail</a>
                        </div>
                    </details>
                </div>
            @endforeach
        </div>

        <div>{{ $transaksis->links() }}</div>
    @endif
</div>
@endsection
