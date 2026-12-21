@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Laboratorium</h3>
    <a href="{{ route('lab.create') }}" class="btn btn-primary">Tambah Lab</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th style="width: 60px">No</th>
            <th>Nama Lab</th>
            <th style="width: 180px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($labs as $lab)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $lab->nama_lab }}</td>
                <td class="d-flex gap-1">
                    <a href="{{ route('lab.edit', $lab) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('lab.destroy', $lab) }}" method="POST"
                          onsubmit="return confirm('Yakin hapus lab ini? Jadwal lab ini juga akan terhapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center">Belum ada data lab.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection