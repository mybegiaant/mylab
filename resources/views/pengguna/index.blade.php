@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Pengguna</h3>
    <a href="{{ route('pengguna.create') }}" class="btn btn-primary">Tambah Pengguna</a>
</div>

<form method="GET" action="{{ route('pengguna.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, email, atau angkatan...">
    </div>
    <div class="col-md-3">
        <select name="role" class="form-select">
            <option value="">Semua peran</option>
            @foreach ($peranList as $kode => $label)
                <option value="{{ $kode }}" @selected(request('role') == $kode)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="aktif" class="form-select">
            <option value="">Semua status</option>
            <option value="1" @selected(request('aktif') === '1')>Aktif</option>
            <option value="0" @selected(request('aktif') === '0')>Nonaktif</option>
        </select>
    </div>
    <div class="col-auto d-flex gap-1">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

@forelse ($penggunas as $p)
    @if ($loop->first)
        <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Kelas / Angkatan</th>
                    <th>Status</th>
                    <th style="width:220px">Aksi</th>
                </tr>
            </thead>
            <tbody>
    @endif
                @php $bisaKelola = auth()->user()->bisaKelolaAdmin() || ! in_array($p->role, \App\Models\User::ADMIN, true); @endphp
                <tr>
                    <td>{{ $penggunas->firstItem() + $loop->index }}</td>
                    <td>{{ $p->name ?? '-' }}</td>
                    <td>{{ $p->email }}</td>
                    <td><span class="status-badge status-Menunggu">{{ $p->peranLabel() }}</span></td>
                    <td>{{ $p->kelas ? $p->kelas->label : '-' }}{{ $p->angkatan ? ' · ' . $p->angkatan : '' }}</td>
                    <td>
                        <span class="status-badge {{ $p->aktif ? 'status-Disetujui' : 'status-Ditolak' }}">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @if ($bisaKelola)
                                <a href="{{ route('pengguna.edit', $p) }}" class="btn btn-warning btn-sm">Edit</a>
                                @if ($p->id !== auth()->id())
                                    <form action="{{ route('pengguna.aktif', $p) }}" method="POST"
                                          onsubmit="return confirm('Yakin {{ $p->aktif ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $p->name ?? $p->email }}?')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="aktif" value="{{ $p->aktif ? 0 : 1 }}">
                                        <button type="submit" class="btn {{ $p->aktif ? 'btn-tolak' : 'btn-primary' }} btn-sm">
                                            {{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif
                            @else
                                <small class="text-muted">Kepala Lab saja</small>
                            @endif
                        </div>
                    </td>
                </tr>
    @if ($loop->last)
            </tbody>
        </table>
        </div>
        {{ $penggunas->links() }}
    @endif
@empty
    <div class="kosong">
        <p class="mb-2">Data pengguna tidak ditemukan.</p>
        <a href="{{ route('pengguna.create') }}" class="btn btn-primary">Tambah Pengguna</a>
    </div>
@endforelse
@endsection
