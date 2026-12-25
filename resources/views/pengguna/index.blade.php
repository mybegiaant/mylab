@extends('layouts.app')

@section('title', 'Data Pengguna')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <span class="my-accent-line mb-2"></span>
            <h1 class="my-page-title mb-0">Data Pengguna</h1>
        </div>
        <a href="{{ route('pengguna.create') }}" class="my-btn my-btn-primary">
            <span class="material-symbols-rounded" aria-hidden="true">person_add</span> Tambah Pengguna
        </a>
    </div>

    <nav class="my-tabs" aria-label="Data master">
        <a class="my-chip active" href="{{ route('pengguna.index') }}">
            <span class="material-symbols-rounded" aria-hidden="true">group</span> Pengguna
        </a>
        <a class="my-chip" href="{{ route('lab.index') }}">
            <span class="material-symbols-rounded" aria-hidden="true">meeting_room</span> Laboratorium
        </a>
    </nav>

    <details class="my-sheet-detail my-filter-card my-card" @if (request()->anyFilled(['q', 'role', 'aktif'])) open @endif>
        <summary class="my-chip">
            <span class="material-symbols-rounded" aria-hidden="true">filter_list</span> Filter
            @if (request()->anyFilled(['q', 'role', 'aktif']))
                <span class="material-symbols-rounded" aria-hidden="true">check_circle</span>
            @endif
        </summary>
        <div class="my-sheet-body">
            <div class="my-sheet-head">
                <h2 class="my-sheet-title">Filter Pengguna</h2>
                <button type="button" class="my-chip my-chip-sm my-sheet-close" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
            </div>
            <form method="GET" action="{{ route('pengguna.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="q" class="my-label">Cari</label>
                    <input type="search" id="q" name="q" value="{{ request('q') }}" class="my-input" placeholder="Nama, email, atau angkatan">
                </div>
                <div class="col-6 col-md-3">
                    <label for="role" class="my-label">Peran</label>
                    <select name="role" id="role" class="my-select">
                        <option value="">Semua peran</option>
                        @foreach ($peranList as $kode => $label)
                            <option value="{{ $kode }}" @selected(request('role') == $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="aktif" class="my-label">Status</label>
                    <select name="aktif" id="aktif" class="my-select">
                        <option value="">Semua</option>
                        <option value="1" @selected(request('aktif') === '1')>Aktif</option>
                        <option value="0" @selected(request('aktif') === '0')>Nonaktif</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="my-btn my-btn-primary flex-fill">Terapkan</button>
                    <a href="{{ route('pengguna.index') }}" class="my-btn my-btn-tonal">Reset</a>
                </div>
            </form>
        </div>
    </details>

    @php
        $bisaKelolaBaris = fn ($p) => auth()->user()->bisaKelolaAdmin() || ! in_array($p->role, \App\Models\User::ADMIN, true);
    @endphp

    @if ($penggunas->isEmpty())
        <div class="my-kosong">
            <p class="mb-3">Data pengguna tidak ditemukan.</p>
            <a href="{{ route('pengguna.create') }}" class="my-btn my-btn-primary">Tambah Pengguna</a>
        </div>
    @else
        <div class="my-card my-table-desktop" style="padding:0;overflow:hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width:56px">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Kelas / Angkatan</th>
                            <th>Status</th>
                            <th class="pe-4" style="width:240px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penggunas as $p)
                            @php $bisaKelola = $bisaKelolaBaris($p); @endphp
                            <tr>
                                <td class="ps-4">{{ $penggunas->firstItem() + $loop->index }}</td>
                                <td>{{ $p->name ?? '-' }}</td>
                                <td>{{ $p->email }}</td>
                                <td><span class="my-chip my-chip-sm">{{ $p->peranLabel() }}</span></td>
                                <td>{{ $p->kelas ? $p->kelas->label : '-' }}{{ $p->angkatan ? ' · ' . $p->angkatan : '' }}</td>
                                <td>
                                    <span class="status-badge {{ $p->aktif ? 'status-Disetujui' : 'status-Ditolak' }}">
                                        <span class="material-symbols-rounded" aria-hidden="true">{{ $p->aktif ? 'check_circle' : 'cancel' }}</span>
                                        {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="pe-4">
                                    <div class="d-flex flex-wrap gap-2">
                                        @if ($bisaKelola)
                                            <a href="{{ route('pengguna.edit', $p) }}" class="my-btn my-btn-outline">Edit</a>
                                            @if ($p->id !== auth()->id())
                                                <form action="{{ route('pengguna.aktif', $p) }}" method="POST"
                                                      onsubmit="return confirm('Yakin {{ $p->aktif ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $p->name ?? $p->email }}?')">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="aktif" value="{{ $p->aktif ? 0 : 1 }}">
                                                    <button type="submit" class="my-btn {{ $p->aktif ? 'my-btn-danger' : 'my-btn-primary' }}">
                                                        {{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="my-muted">Kepala Lab saja</span>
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
            @foreach ($penggunas as $p)
                @php $bisaKelola = $bisaKelolaBaris($p); @endphp
                <div class="my-card" style="margin-bottom:0">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        <span class="my-chip my-chip-sm">{{ $p->peranLabel() }}</span>
                        <span class="status-badge {{ $p->aktif ? 'status-Disetujui' : 'status-Ditolak' }}">
                            <span class="material-symbols-rounded" aria-hidden="true">{{ $p->aktif ? 'check_circle' : 'cancel' }}</span>
                            {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <div class="fw-semibold fs-5">{{ $p->name ?? '-' }}</div>
                    <div class="my-muted">{{ $p->email }}</div>
                    @if ($p->kelas || $p->angkatan)
                        <div class="my-muted">{{ $p->kelas?->label }}{{ $p->angkatan ? ' · ' . $p->angkatan : '' }}</div>
                    @endif
                    @if ($bisaKelola)
                        <div class="my-form-actions mt-3">
                            <a href="{{ route('pengguna.edit', $p) }}" class="my-btn my-btn-tonal">Edit</a>
                            @if ($p->id !== auth()->id())
                                <form action="{{ route('pengguna.aktif', $p) }}" method="POST"
                                      onsubmit="return confirm('Yakin {{ $p->aktif ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $p->name ?? $p->email }}?')">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="aktif" value="{{ $p->aktif ? 0 : 1 }}">
                                    <button type="submit" class="my-btn {{ $p->aktif ? 'my-btn-danger' : 'my-btn-primary' }} w-100">
                                        {{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div>{{ $penggunas->links() }}</div>
    @endif
</div>
@endsection
