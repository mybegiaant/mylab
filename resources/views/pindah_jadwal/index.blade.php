@extends('layouts.app')

@section('title', 'Pindah Jadwal')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <span class="my-accent-line mb-2"></span>
            <h1 class="my-page-title mb-0">{{ auth()->user()->isAdmin() ? 'Pengajuan Pindah Jadwal' : 'Permintaan Pindah Jadwal Saya' }}</h1>
        </div>
        @if (auth()->user()->bisaAjukanPindahJadwal())
            <a href="{{ route('pindah-jadwal.create') }}" class="my-btn my-btn-primary">
                <span class="material-symbols-rounded" aria-hidden="true">add</span> Ajukan Pindah Jadwal
            </a>
        @endif
    </div>

    <nav class="my-tabs" aria-label="Jenis pengajuan">
        <a class="my-chip" href="{{ route('transaksi.index') }}">
            <span class="material-symbols-rounded" aria-hidden="true">menu_book</span> Peminjaman Lab
        </a>
        <a class="my-chip active" href="{{ route('pindah-jadwal.index') }}">
            <span class="material-symbols-rounded" aria-hidden="true">swap_horiz</span> Pindah Jadwal
        </a>
    </nav>

    <details class="my-sheet-detail my-filter-card my-card" @if (request()->filled('status')) open @endif>
        <summary class="my-chip">
            <span class="material-symbols-rounded" aria-hidden="true">filter_list</span> Filter
            @if (request()->filled('status'))
                <span class="material-symbols-rounded" aria-hidden="true">check_circle</span>
            @endif
        </summary>
        <div class="my-sheet-body">
            <div class="my-sheet-head">
                <h2 class="my-sheet-title">Filter Pindah Jadwal</h2>
                <button type="button" class="my-chip my-chip-sm my-sheet-close" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
            </div>
            <form method="GET" action="{{ route('pindah-jadwal.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="status" class="my-label">Status</label>
                    <select name="status" id="status" class="my-select">
                        <option value="">Semua status</option>
                        @foreach ($statusList as $s)
                            <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="submit" class="my-btn my-btn-primary">Terapkan</button>
                    <a href="{{ route('pindah-jadwal.index') }}" class="my-btn my-btn-tonal">Reset</a>
                </div>
            </form>
        </div>
    </details>

    @if ($pindahs->isEmpty())
        <div class="my-kosong">
            <span class="material-symbols-rounded" style="font-size:40px;color:var(--my-primary)" aria-hidden="true">swap_horiz</span>
            <p class="mb-3">Belum ada permintaan pindah jadwal yang cocok.</p>
            @if (auth()->user()->bisaAjukanPindahJadwal())
                <a href="{{ route('pindah-jadwal.create') }}" class="my-btn my-btn-primary">Ajukan Pindah Jadwal</a>
            @endif
        </div>
    @else
        <div class="my-card my-table-desktop" style="padding:0;overflow:hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width:56px">No</th>
                            @if (auth()->user()->isAdmin()) <th>Mahasiswa</th> @endif
                            <th>Jadwal Asal</th>
                            <th>Tujuan</th>
                            <th>Alasan</th>
                            <th>Status</th>
                            <th class="pe-4" style="width:280px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pindahs as $p)
                            <tr>
                                <td class="ps-4">{{ $pindahs->firstItem() + $loop->index }}</td>
                                @if (auth()->user()->isAdmin())
                                    <td>{{ $p->user->name ?? $p->user->email }}<div class="my-muted">{{ $p->user->kelas?->nama }} · {{ $p->user->angkatan }}</div></td>
                                @endif
                                <td>
                                    {{ $p->jadwalAsal?->mata_kuliah }}<br>
                                    <span class="my-muted">{{ $p->jadwalAsal?->hari }}, {{ $p->jadwalAsal?->jam_label }} · {{ $p->jadwalAsal?->lab?->nama_lab }}</span>
                                </td>
                                <td>
                                    {{ $p->hari_tujuan }}, {{ $p->jam_tujuan_label }}<br>
                                    <span class="my-muted">{{ $p->labTujuan->nama_lab }}</span>
                                </td>
                                <td>{{ $p->alasan }}</td>
                                <td>@include('transaksi._status', ['status' => $p->status])</td>
                                <td class="pe-4">
                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                        <a href="{{ route('pindah-jadwal.show', $p) }}" class="my-btn my-btn-outline">Detail</a>
                                        @if (auth()->user()->isAdmin())
                                            @include('pindah_jadwal._aksi', ['p' => $p])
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
            @foreach ($pindahs as $p)
                <div class="my-card" style="margin-bottom:0">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        @include('transaksi._status', ['status' => $p->status])
                        @if (auth()->user()->isAdmin())
                            <span class="my-muted">{{ $p->user->name ?? $p->user->email }}</span>
                        @endif
                    </div>
                    <div class="fw-semibold fs-5">{{ $p->jadwalAsal?->mata_kuliah }}</div>
                    <div class="my-muted">{{ $p->jadwalAsal?->hari }}, {{ $p->jadwalAsal?->jam_label }} · {{ $p->jadwalAsal?->lab?->nama_lab }}</div>
                    <div class="mt-2 fw-semibold">Tujuan: {{ $p->hari_tujuan }}, {{ $p->jam_tujuan_label }} · {{ $p->labTujuan->nama_lab }}</div>
                    <div class="my-muted">{{ $p->alasan }}</div>
                    <details class="my-sheet-detail mt-3">
                        <summary class="my-btn my-btn-tonal w-100">Lihat Detail</summary>
                        <div class="my-sheet-body my-stack">
                            <div class="my-sheet-head">
                                <h2 class="my-sheet-title">Detail Pindah Jadwal #{{ $p->id }}</h2>
                                <button type="button" class="my-chip my-chip-sm my-sheet-close" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
                            </div>
                            <dl class="my-detail-list">
                                <dt>Status</dt><dd>@include('transaksi._status', ['status' => $p->status])</dd>
                                @if (auth()->user()->isAdmin())
                                    <dt>Mahasiswa</dt><dd>{{ $p->user->name ?? $p->user->email }} ({{ $p->user->kelas?->nama }} · {{ $p->user->angkatan }})</dd>
                                @endif
                                <dt>Jadwal Asal</dt><dd>{{ $p->jadwalAsal?->mata_kuliah }} · {{ $p->jadwalAsal?->hari }}, {{ $p->jadwalAsal?->jam_label }} · {{ $p->jadwalAsal?->lab?->nama_lab }}</dd>
                                <dt>Tujuan</dt><dd>{{ $p->hari_tujuan }}, {{ $p->jam_tujuan_label }} · {{ $p->labTujuan->nama_lab }}</dd>
                                <dt>Alasan</dt><dd>{{ $p->alasan }}</dd>
                                @if ($p->alasan_penolakan)
                                    <dt>Alasan penolakan</dt><dd style="color:var(--my-danger);white-space:pre-line">{{ $p->alasan_penolakan }}</dd>
                                @endif
                            </dl>
                            <div class="d-flex flex-column gap-2">
                                @if (auth()->user()->isAdmin())
                                    @include('pindah_jadwal._aksi', ['p' => $p])
                                @endif
                                <a href="{{ route('pindah-jadwal.show', $p) }}" class="my-btn my-btn-outline w-100">Buka Halaman Detail</a>
                            </div>
                        </div>
                    </details>
                </div>
            @endforeach
        </div>

        <div>{{ $pindahs->links() }}</div>

        @if (auth()->user()->isAdmin())
            @foreach ($pindahs as $p)
                @if (in_array('Ditolak', \App\Models\PindahJadwal::ALUR[$p->status] ?? [], true))
                    @include('transaksi._tolak_modal', ['t' => $p, 'rute' => 'pindah-jadwal.status', 'id' => 'tolak-p-' . $p->id])
                @endif
            @endforeach
        @endif
    @endif
</div>
@endsection
