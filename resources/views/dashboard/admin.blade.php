@extends('layouts.app')

@section('content')
<h3 class="mb-3">Dashboard Admin</h3>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card text-bg-primary"><div class="card-body">
        <div class="fs-2">{{ $totalUser }}</div>Pengguna (user)
    </div></div></div>
    <div class="col-md-3"><div class="card text-bg-success"><div class="card-body">
        <div class="fs-2">{{ $totalLab }}</div>Laboratorium
    </div></div></div>
    <div class="col-md-3"><div class="card text-bg-info"><div class="card-body">
        <div class="fs-2">{{ $totalJadwal }}</div>Jadwal
    </div></div></div>
    <div class="col-md-3"><div class="card text-bg-warning"><div class="card-body">
        <div class="fs-2">{{ $menunggu }}</div>Menunggu persetujuan
    </div></div></div>
</div>

<h5>Peminjaman terbaru</h5>
<table class="table table-bordered bg-white">
    <thead>
        <tr><th>Peminjam</th><th>Lab</th><th>Tanggal</th><th>Status</th></tr>
    </thead>
    <tbody>
        @forelse ($terbaru as $t)
            <tr>
                <td>{{ $t->user->name }}</td>
                <td>{{ $t->lab->nama_lab }}</td>
                <td>{{ $t->tanggal_pinjam->format('d/m/Y H:i') }}</td>
                <td>@include('transaksi._status', ['status' => $t->status])</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center">Belum ada peminjaman.</td></tr>
        @endforelse
    </tbody>
</table>
<a href="{{ route('transaksi.index') }}" class="btn btn-outline-primary btn-sm">Lihat semua</a>
@endsection