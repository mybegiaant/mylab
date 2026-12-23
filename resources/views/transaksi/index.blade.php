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
            <th>Waktu</th>
            <th>Durasi</th>
            <th>Keperluan</th>
            <th>Status</th>
            <th style="width: 180px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($transaksis as $t)
            <tr>
                <td>{{ $transaksis->firstItem() + $loop->index }}</td>
                @if (auth()->user()->isAdmin()) <td>{{ $t->user->name }}</td> @endif
                <td><a href="{{ route('transaksi.show', $t) }}">{{ $t->lab->nama_lab }}</a></td>
                <td>{{ $t->tanggal_pinjam->format('d/m/Y H:i') }}</td>
                <td>{{ $t->durasi_label }}</td>
                <td>{{ $t->keperluan }}</td>
                <td>@include('transaksi._status', ['status' => $t->status])</td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('transaksi.show', $t) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                        @if (auth()->user()->isAdmin() && $t->status === 'Menunggu Persetujuan')
                            <form action="{{ route('transaksi.status', $t) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="Disetujui">
                                <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                            </form>
                            <form action="{{ route('transaksi.status', $t) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="Ditolak">
                                <button type="submit" class="btn btn-outline-dark btn-sm">Tolak</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center">Data tidak ditemukan.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $transaksis->links() }}
@endsection