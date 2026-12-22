@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Jadwal Laboratorium</h3>
    <a href="{{ route('jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
</div>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>No</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Kelas</th>
            <th>Lab</th>
            <th>Mata Kuliah</th>
            <th style="width: 180px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($jadwals as $j)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $j->hari }}</td>
                <td>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</td>
                <td>{{ $j->kelas->nama }} ({{ $j->kelas->prodi }})</td>
                <td>{{ $j->lab->nama_lab }}</td>
                <td>{{ $j->mata_kuliah }}</td>
                <td class="d-flex gap-1">
                    <a href="{{ route('jadwal.edit', $j) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('jadwal.destroy', $j) }}" method="POST"
                          onsubmit="return confirm('Yakin hapus jadwal ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">Belum ada jadwal.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection