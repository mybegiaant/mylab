@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Laboratorium</h3>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('lab.create') }}" class="btn btn-primary">Tambah Lab</a>
    @endif
</div>

<form method="GET" action="{{ route('lab.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama lab...">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('lab.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th style="width: 60px">No</th>
            <th>Nama Lab</th>
            @if (auth()->user()->isAdmin())
                <th style="width: 180px">Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse ($labs as $lab)
            <tr>
                <td>{{ $labs->firstItem() + $loop->index }}</td>
                <td>{{ $lab->nama_lab }}</td>
                @if (auth()->user()->isAdmin())
                    <td class="d-flex gap-1">
                        <a href="{{ route('lab.edit', $lab) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('lab.destroy', $lab) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus lab ini? Jadwal lab ini juga akan terhapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="3" class="text-center">Data tidak ditemukan.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $labs->links() }}
@endsection