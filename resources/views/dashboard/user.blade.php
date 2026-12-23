@extends('layouts.app')

@section('content')
<h3 class="mb-3">Halo, {{ auth()->user()->name }}</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card text-bg-secondary"><div class="card-body">
        <div class="fs-2">{{ $menunggu }}</div>Menunggu persetujuan
    </div></div></div>
    <div class="col-md-4"><div class="card text-bg-primary"><div class="card-body">
        <div class="fs-2">{{ $disetujui }}</div>Disetujui
    </div></div></div>
    <div class="col-md-4"><div class="card text-bg-dark"><div class="card-body">
        <div class="fs-2">{{ $ditolak }}</div>Ditolak
    </div></div></div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0">Peminjaman terbaru saya</h5>
    <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">Ajukan Peminjaman</a>
</div>
<table class="table table-bordered bg-white mb-4">
    <thead>
        <tr><th>Lab</th><th>Waktu</th><th>Durasi</th><th>Keperluan</th><th>Status</th></tr>
    </thead>
    <tbody>
        @forelse ($terbaru as $t)
            <tr>
                <td>{{ $t->lab->nama_lab }}</td>
                <td>{{ $t->tanggal_pinjam->format('d/m/Y H:i') }}</td>
                <td>{{ $t->durasi_label }}</td>
                <td>{{ $t->keperluan }}</td>
                <td>@include('transaksi._status', ['status' => $t->status])</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Belum ada peminjaman.</td></tr>
        @endforelse
    </tbody>
</table>

@include('dashboard._peminjaman_disetujui')

<h5>Jadwal kelas saya</h5>
@if (! auth()->user()->kelas_id)
    <div class="alert alert-secondary">Akunmu belum terhubung ke kelas.</div>
@else
    <table class="table table-bordered bg-white">
        <thead>
            <tr><th>Hari</th><th>Jam</th><th>Lab</th><th>Mata Kuliah</th></tr>
        </thead>
        <tbody>
            @forelse ($jadwalKelas as $j)
                <tr>
                    <td>{{ $j->hari }}</td>
                    <td>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</td>
                    <td>{{ $j->lab->nama_lab }}</td>
                    <td>{{ $j->mata_kuliah }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Belum ada jadwal.</td></tr>
            @endforelse
        </tbody>
    </table>
@endif
@endsection

