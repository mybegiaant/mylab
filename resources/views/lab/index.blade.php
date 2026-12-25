@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Laboratorium</h3>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('lab.create') }}" class="btn btn-primary">Tambah Lab</a>
    @endif
</div>

<form method="GET" action="{{ route('lab.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama lab atau lokasi...">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach ($statusList as $kode => $label)
                <option value="{{ $kode }}" @selected(request('status') == $kode)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto d-flex gap-1">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('lab.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

@forelse ($labs as $lab)
    @if ($loop->first)
        <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead>
                <tr>
                    <th style="width:60px">No</th>
                    <th>Nama Lab</th>
                    <th>Lokasi</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    @if (auth()->user()->isAdmin()) <th style="width:160px">Aksi</th> @endif
                </tr>
            </thead>
            <tbody>
    @endif
                <tr>
                    <td>{{ $labs->firstItem() + $loop->index }}</td>
                    <td>{{ $lab->nama_lab }}</td>
                    <td>{{ $lab->lokasi ?? '-' }}</td>
                    <td>{{ $lab->kapasitas ?? '-' }}</td>
                    <td>
                        <span class="status-badge {{ $lab->isAktif() ? 'status-Disetujui' : 'status-Ditolak' }}">{{ $lab->statusLabel() }}</span>
                    </td>
                    @if (auth()->user()->isAdmin())
                        <td class="d-flex gap-1">
                            <a href="{{ route('lab.edit', $lab) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('lab.destroy', $lab) }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus lab ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
    @if ($loop->last)
            </tbody>
        </table>
        </div>
        {{ $labs->links() }}
    @endif
@empty
    <div class="kosong">
        <p class="mb-2">Data laboratorium tidak ditemukan.</p>
        @if (auth()->user()->isAdmin()) <a href="{{ route('lab.create') }}" class="btn btn-primary">Tambah Lab</a> @endif
    </div>
@endforelse
@endsection
