@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Jadwal Laboratorium</h3>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
    @endif
</div>

<form method="GET" action="{{ route('jadwal.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
               placeholder="Cari mata kuliah, kelas, atau lab...">
    </div>
    <div class="col-md-3">
        <select name="hari" class="form-select">
            <option value="">Semua hari</option>
            @foreach ($hariList as $h)
                <option value="{{ $h }}" @selected(request('hari') == $h)>{{ $h }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>No</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Kelas</th>
            <th>Lab</th>
            <th>Mata Kuliah</th>
            @if (auth()->user()->isAdmin())
                <th style="width: 180px">Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse ($jadwals as $j)
            <tr>
                <td>{{ $jadwals->firstItem() + $loop->index }}</td>
                <td>{{ $j->hari }}</td>
                <td>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</td>
                <td>{{ $j->kelas->nama }} ({{ $j->kelas->prodi }})</td>
                <td>{{ $j->lab->nama_lab }}</td>
                <td>{{ $j->mata_kuliah }}</td>
                @if (auth()->user()->isAdmin())
                    <td class="d-flex gap-1">
                        <a href="{{ route('jadwal.edit', $j) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('jadwal.destroy', $j) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus jadwal ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">Data tidak ditemukan.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $jadwals->links() }}
@endsection