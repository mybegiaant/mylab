@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>{{ auth()->user()->isAdmin() ? 'Data Peminjaman' : 'Peminjaman Saya' }}</h3>
    @if (! auth()->user()->isAdmin())
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Ajukan Peminjaman</a>
    @endif
</div>

<form method="GET" action="{{ route('transaksi.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
               placeholder="Cari keperluan, lab, atau peminjam...">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach ($statusList as $s)
                <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>No</th>
            @if (auth()->user()->isAdmin()) <th>Peminjam</th> @endif
            <th>Lab</th>
            <th>Tanggal</th>
            <th>Keperluan</th>
            <th>Status</th>
            @if (auth()->user()->isAdmin()) <th style="width: 200px">Aksi</th> @endif
        </tr>
    </thead>
    <tbody>
        @forelse ($transaksis as $t)
            <tr>
                <td>{{ $transaksis->firstItem() + $loop->index }}</td>
                @if (auth()->user()->isAdmin()) <td>{{ $t->user->name }}</td> @endif
                <td>{{ $t->lab->nama_lab }}</td>
                <td>{{ $t->tanggal_pinjam->format('d/m/Y H:i') }}</td>
                <td>{{ $t->keperluan }}</td>
                <td>@include('transaksi._status', ['status' => $t->status])</td>
                @if (auth()->user()->isAdmin())
                    <td>
                        @if ($t->status === 'Menunggu Persetujuan')
                            <div class="d-flex gap-1">
                                <form action="{{ route('transaksi.status', $t) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Disetujui">
                                    <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                </form>
                                <form action="{{ route('transaksi.status', $t) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Ditolak">
                                    <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                            </div>
                        @elseif ($t->status === 'Disetujui')
                            <form action="{{ route('transaksi.status', $t) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="Selesai">
                                <button type="submit" class="btn btn-secondary btn-sm">Tandai Selesai</button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">Data tidak ditemukan.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $transaksis->links() }}
@endsection