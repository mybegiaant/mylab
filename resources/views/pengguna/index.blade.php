@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Pengguna</h3>
    <a href="{{ route('pengguna.create') }}" class="btn btn-primary">Tambah Pengguna</a>
</div>

<form method="GET" action="{{ route('pengguna.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email...">
    </div>
    <div class="col-md-3">
        <select name="role" class="form-select">
            <option value="">Semua role</option>
            <option value="admin" @selected(request('role') == 'admin')>Admin</option>
            <option value="user" @selected(request('role') == 'user')>User</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Kelas</th>
            <th style="width: 180px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($penggunas as $p)
            <tr>
                <td>{{ $penggunas->firstItem() + $loop->index }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->email }}</td>
                <td>
                    <span class="badge text-bg-{{ $p->role === 'admin' ? 'primary' : 'secondary' }}">{{ $p->role }}</span>
                </td>
                <td>{{ $p->kelas ? $p->kelas->nama . ' (' . $p->kelas->prodi . ')' : '-' }}</td>
                <td class="d-flex gap-1">
                    <a href="{{ route('pengguna.edit', $p) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('pengguna.destroy', $p) }}" method="POST"
                          onsubmit="return confirm('Yakin hapus pengguna ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">Data tidak ditemukan.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $penggunas->links() }}
@endsection