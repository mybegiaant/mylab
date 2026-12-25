@extends('layouts.app')

@section('title', auth()->user()->isAdmin() ? 'Pengajuan' : 'Riwayat Peminjaman')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <span class="my-accent-line mb-2"></span>
            <h1 class="my-page-title mb-0">{{ auth()->user()->isAdmin() ? 'Pengajuan Peminjaman' : 'Riwayat Peminjaman Saya' }}</h1>
        </div>
        @if (auth()->user()->isPeminjam())
            <a href="{{ route('transaksi.create') }}" class="my-btn my-btn-primary">
                <span class="material-symbols-rounded" aria-hidden="true">add</span> Ajukan Pinjam
            </a>
        @endif
    </div>

    <nav class="my-tabs" aria-label="Jenis pengajuan">
        <a class="my-chip active" href="{{ route('transaksi.index') }}">
            <span class="material-symbols-rounded" aria-hidden="true">menu_book</span> Peminjaman Lab
        </a>
        <a class="my-chip" href="{{ route('pindah-jadwal.index') }}">
            <span class="material-symbols-rounded" aria-hidden="true">swap_horiz</span> Pindah Jadwal
            @if ($pindahBaru > 0 && auth()->user()->isAdmin())
                <span class="badge notif-badge">{{ $pindahBaru }}</span>
            @endif
        </a>
    </nav>

    <details class="my-sheet-detail my-filter-card my-card" @if (request()->anyFilled(['q', 'status', 'lab_id', 'dari', 'sampai'])) open @endif>
        <summary class="my-chip">
            <span class="material-symbols-rounded" aria-hidden="true">filter_list</span> Filter
            @if (request()->anyFilled(['q', 'status', 'lab_id', 'dari', 'sampai']))
                <span class="material-symbols-rounded" aria-hidden="true">check_circle</span>
            @endif
        </summary>
        <div class="my-sheet-body">
            <div class="my-sheet-head">
                <h2 class="my-sheet-title">Filter Pengajuan</h2>
                <button type="button" class="my-chip my-chip-sm my-sheet-close" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
            </div>
            <form method="GET" action="{{ route('transaksi.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="q" class="my-label">Cari</label>
                    <input type="search" id="q" name="q" value="{{ request('q') }}" class="my-input"
                           placeholder="Keperluan, lab, atau peminjam...">
                </div>
                <div class="col-6 col-md-2">
                    <label for="status" class="my-label">Status</label>
                    <select name="status" id="status" class="my-select">
                        <option value="">Semua</option>
                        @foreach ($statusList as $s)
                            <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="lab_id" class="my-label">Lab</label>
                    <select name="lab_id" id="lab_id" class="my-select">
                        <option value="">Semua</option>
                        @foreach ($labs as $l)
                            <option value="{{ $l->id }}" @selected(request('lab_id') == $l->id)>{{ $l->nama_lab }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="dari" class="my-label">Dari tanggal</label>
                    <input type="date" name="dari" id="dari" value="{{ request('dari') }}" class="my-input">
                </div>
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button type="submit" class="my-btn my-btn-primary flex-fill">Terapkan</button>
                    <a href="{{ route('transaksi.index') }}" class="my-btn my-btn-tonal">Reset</a>
                </div>
            </form>
        </div>
    </details>

    @if ($transaksis->isEmpty())
        <div class="my-kosong">
            <span class="material-symbols-rounded" style="font-size:40px;color:var(--my-primary)" aria-hidden="true">event_note</span>
            <p class="mb-3">Belum ada data peminjaman yang cocok dengan filter ini.</p>
            @if (auth()->user()->isPeminjam())
                <a href="{{ route('transaksi.create') }}" class="my-btn my-btn-primary">Ajukan Pinjam</a>
            @endif
        </div>
    @else
        <div class="my-card my-table-desktop" style="padding:0;overflow:hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width:56px">No</th>
                            @if (auth()->user()->isAdmin()) <th>Peminjam</th> @endif
                            <th>Lab</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                            <th class="pe-4" style="width:240px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksis as $t)
                            <tr>
                                <td class="ps-4">{{ $transaksis->firstItem() + $loop->index }}</td>
                                @if (auth()->user()->isAdmin()) <td>{{ $t->user->name ?? $t->user->email }}</td> @endif
                                <td>
                                    <a class="my-link" style="padding:0 4px" href="{{ route('jadwal.index', ['lab_id' => $t->lab_id]) }}">
                                        {{ $t->lab->nama_lab }} <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </td>
                                <td>{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td>{{ $t->jam_label }} <small class="my-muted">({{ $t->durasi_label }})</small></td>
                                <td>{{ $t->keperluan }}</td>
                                <td>@include('transaksi._status', ['status' => $t->status])</td>
                                <td class="pe-4">
                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                        <a href="{{ route('transaksi.show', $t) }}" class="my-btn my-btn-outline">Detail</a>
                                        @if (auth()->user()->isAdmin() && $t->status === 'Menunggu')
                                            <form action="{{ route('transaksi.status', $t) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="Disetujui">
                                                <button type="submit" class="my-btn my-btn-primary">Setujui</button>
                                            </form>
                                            <button type="button" class="my-btn my-btn-danger" data-bs-toggle="modal" data-bs-target="#tolak-{{ $t->id }}">Tolak</button>
                                        @endif
                                    </div>
                                </td>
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
                    @if (auth()->user()->isAdmin())
                        <div class="my-muted">{{ $t->user->name ?? $t->user->email }}</div>
                    @endif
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
                                @if (auth()->user()->isAdmin())
                                    <dt>Peminjam</dt><dd>{{ $t->user->name ?? $t->user->email }}</dd>
                                @endif
                                <dt>Keperluan</dt><dd>{{ $t->keperluan }}</dd>
                                @if ($t->alasan_penolakan)
                                    <dt>Alasan penolakan</dt><dd style="color:var(--my-danger);white-space:pre-line">{{ $t->alasan_penolakan }}</dd>
                                @endif
                            </dl>
                            <div class="d-flex flex-column gap-2">
                                @if (auth()->user()->isAdmin() && $t->status === 'Menunggu')
                                    <form action="{{ route('transaksi.status', $t) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="Disetujui">
                                        <button type="submit" class="my-btn my-btn-primary w-100">Setujui</button>
                                    </form>
                                    <button type="button" class="my-btn my-btn-danger w-100" data-bs-toggle="modal" data-bs-target="#tolak-{{ $t->id }}">Tolak</button>
                                @endif
                                <a href="{{ route('transaksi.show', $t) }}" class="my-btn my-btn-outline w-100">Buka Halaman Detail</a>
                            </div>
                        </div>
                    </details>
                </div>
            @endforeach
        </div>

        <div>{{ $transaksis->links() }}</div>

        @if (auth()->user()->isAdmin())
            @foreach ($transaksis as $t)
                @if ($t->status === 'Menunggu')
                    @include('transaksi._tolak_modal', ['t' => $t, 'id' => 'tolak-' . $t->id])
                @endif
            @endforeach
        @endif
    @endif
</div>
@endsection
