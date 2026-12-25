@extends('layouts.app')

@section('title', 'Data Laboratorium')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <span class="my-accent-line mb-2"></span>
            <h1 class="my-page-title mb-0">Data Laboratorium</h1>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('lab.create') }}" class="my-btn my-btn-primary">
                <span class="material-symbols-rounded" aria-hidden="true">add</span> Tambah Lab
            </a>
        @endif
    </div>

    <nav class="my-tabs" aria-label="Data master">
        <a class="my-chip" href="{{ route('pengguna.index') }}">
            <span class="material-symbols-rounded" aria-hidden="true">group</span> Pengguna
        </a>
        <a class="my-chip active" href="{{ route('lab.index') }}">
            <span class="material-symbols-rounded" aria-hidden="true">meeting_room</span> Laboratorium
        </a>
    </nav>

    <details class="my-sheet-detail my-filter-card my-card" @if (request()->anyFilled(['q', 'status'])) open @endif>
        <summary class="my-chip">
            <span class="material-symbols-rounded" aria-hidden="true">filter_list</span> Filter
            @if (request()->anyFilled(['q', 'status']))
                <span class="material-symbols-rounded" aria-hidden="true">check_circle</span>
            @endif
        </summary>
        <div class="my-sheet-body">
            <div class="my-sheet-head">
                <h2 class="my-sheet-title">Filter Laboratorium</h2>
                <button type="button" class="my-chip my-chip-sm my-sheet-close" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
            </div>
            <form method="GET" action="{{ route('lab.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="q" class="my-label">Cari</label>
                    <input type="search" id="q" name="q" value="{{ request('q') }}" class="my-input" placeholder="Nama lab atau lokasi">
                </div>
                <div class="col-12 col-md-3">
                    <label for="status" class="my-label">Status</label>
                    <select name="status" id="status" class="my-select">
                        <option value="">Semua status</option>
                        @foreach ($statusList as $kode => $label)
                            <option value="{{ $kode }}" @selected(request('status') == $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="my-btn my-btn-primary flex-fill">Terapkan</button>
                    <a href="{{ route('lab.index') }}" class="my-btn my-btn-tonal">Reset</a>
                </div>
            </form>
        </div>
    </details>

    @if ($labs->isEmpty())
        <div class="my-kosong">
            <p class="mb-3">Data laboratorium tidak ditemukan.</p>
            @if (auth()->user()->isAdmin()) <a href="{{ route('lab.create') }}" class="my-btn my-btn-primary">Tambah Lab</a> @endif
        </div>
    @else
        <div class="my-card my-table-desktop" style="padding:0;overflow:hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width:56px">No</th>
                            <th>Nama Lab</th>
                            <th>Lokasi</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                            @if (auth()->user()->isAdmin()) <th class="pe-4" style="width:180px">Aksi</th> @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($labs as $lab)
                            <tr>
                                <td class="ps-4">{{ $labs->firstItem() + $loop->index }}</td>
                                <td>{{ $lab->nama_lab }}</td>
                                <td>{{ $lab->lokasi ?? '-' }}</td>
                                <td>{{ $lab->kapasitas ?? '-' }}</td>
                                <td>
                                    <span class="status-badge {{ $lab->isAktif() ? 'status-Disetujui' : 'status-Ditolak' }}">
                                        <span class="material-symbols-rounded" aria-hidden="true">{{ $lab->isAktif() ? 'check_circle' : 'cancel' }}</span>
                                        {{ $lab->statusLabel() }}
                                    </span>
                                </td>
                                @if (auth()->user()->isAdmin())
                                    <td class="pe-4">
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="{{ route('lab.edit', $lab) }}" class="my-btn my-btn-outline">Edit</a>
                                            <form action="{{ route('lab.destroy', $lab) }}" method="POST"
                                                  onsubmit="return confirm('Yakin hapus lab ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="my-btn my-btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="my-mobile-list">
            @foreach ($labs as $lab)
                <div class="my-card" style="margin-bottom:0">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        <span class="my-chip my-chip-sm">{{ $lab->kapasitas ? $lab->kapasitas . ' orang' : 'Kapasitas -' }}</span>
                        <span class="status-badge {{ $lab->isAktif() ? 'status-Disetujui' : 'status-Ditolak' }}">
                            <span class="material-symbols-rounded" aria-hidden="true">{{ $lab->isAktif() ? 'check_circle' : 'cancel' }}</span>
                            {{ $lab->statusLabel() }}
                        </span>
                    </div>
                    <div class="fw-semibold fs-5">{{ $lab->nama_lab }}</div>
                    <div class="my-muted">{{ $lab->lokasi ?? 'Lokasi belum diisi' }}</div>
                    @if (auth()->user()->isAdmin())
                        <div class="my-form-actions mt-3">
                            <a href="{{ route('lab.edit', $lab) }}" class="my-btn my-btn-tonal">Edit</a>
                            <form action="{{ route('lab.destroy', $lab) }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus lab ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="my-btn my-btn-danger w-100">Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div>{{ $labs->links() }}</div>
    @endif
</div>
@endsection
