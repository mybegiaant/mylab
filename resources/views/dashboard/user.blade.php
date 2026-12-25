@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <h3 class="mb-0">Halo, {{ auth()->user()->name ?? auth()->user()->email }}</h3>
    <a href="{{ route('transaksi.create') }}" class="btn btn-primary">+ Ajukan Pinjam</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card text-bg-stone"><div class="card-body">
        <div class="fs-2 fw-bold">{{ $menunggu }}</div>Menunggu
    </div></div></div>
    <div class="col-md-4"><div class="card text-bg-blue"><div class="card-body">
        <div class="fs-2 fw-bold">{{ $disetujui }}</div>Disetujui
    </div></div></div>
    <div class="col-md-4"><div class="card text-bg-scarlet"><div class="card-body">
        <div class="fs-2 fw-bold">{{ $ditolak }}</div>Ditolak
    </div></div></div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0">Riwayat Pengajuan Saya</h5>
    <a href="{{ route('transaksi.index') }}" class="small">Lihat semua</a>
</div>
@if ($terbaru->isEmpty())
    <div class="kosong mb-4">
        <p class="mb-2">Anda belum memiliki pengajuan peminjaman.</p>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Ajukan Pinjam</a>
    </div>
@else
    <div class="table-responsive mb-4">
        <table class="table table-bordered bg-white mb-0">
            <thead>
                <tr><th>Lab</th><th>Tanggal</th><th>Jam</th><th>Keperluan</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach ($terbaru as $t)
                    <tr>
                        <td><a href="{{ route('transaksi.show', $t) }}">{{ $t->lab->nama_lab }}</a></td>
                        <td>{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $t->jam_label }}</td>
                        <td>{{ $t->keperluan }}</td>
                        <td>@include('transaksi._status', ['status' => $t->status])</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@if (auth()->user()->isMahasiswa())
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Pindah Jadwal Saya</h5>
        <a href="{{ route('pindah-jadwal.index') }}" class="small">Lihat semua</a>
    </div>
    @if ($pindahSaya->isEmpty())
        <div class="kosong mb-4">
            <p class="mb-2">Belum ada permintaan pindah jadwal.</p>
            <a href="{{ route('pindah-jadwal.create') }}" class="btn btn-outline-primary">Ajukan Pindah Jadwal</a>
        </div>
    @else
        <div class="table-responsive mb-4">
            <table class="table table-bordered bg-white mb-0">
                <thead>
                    <tr><th>Jadwal Asal</th><th>Tujuan</th><th>Alasan</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach ($pindahSaya as $p)
                        <tr>
                            <td>{{ $p->jadwalAsal?->mata_kuliah }} ({{ $p->jadwalAsal?->hari }})</td>
                            <td>{{ $p->hari_tujuan }}, {{ $p->jam_tujuan_label }} · {{ $p->labTujuan->nama_lab }}</td>
                            <td>{{ $p->alasan }}</td>
                            <td>@include('transaksi._status', ['status' => $p->status])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endif

@include('dashboard._peminjaman_disetujui')

@php
    $filterJadwal = route('dashboard');
@endphp
<div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0">Jadwal Lab (Salinan Infojadwal)</h5>
    <a href="{{ route('jadwal.index') }}" class="small">Lihat semua</a>
</div>
<form method="GET" action="{{ $filterJadwal }}" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="lab_id" class="form-select">
            <option value="">Semua lab</option>
            @foreach ($labs as $l)
                <option value="{{ $l->id }}" @selected(request('lab_id') == $l->id)>{{ $l->nama_lab }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="hari" class="form-select">
            <option value="">Semua hari</option>
            @foreach ($hariList as $h)
                <option value="{{ $h }}" @selected(request('hari') == $h)>{{ $h }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="kelas_id" class="form-select">
            <option value="">Semua kelas</option>
            @foreach ($kelas as $k)
                <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto d-flex gap-1">
        <button type="submit" class="btn btn-outline-primary">Filter</button>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

@if ($jadwals->isEmpty())
    <div class="kosong">
        <p class="mb-0">Tidak ada jadwal lab yang cocok dengan filter ini.</p>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-bordered bg-white mb-0">
            <thead>
                <tr><th>Hari</th><th>Jam</th><th>Lab</th><th>Kelas / Angkatan</th><th>Mata Kuliah</th><th>Dosen</th><th>Jenis</th></tr>
            </thead>
            <tbody>
                @foreach ($jadwals as $j)
                    <tr>
                        <td>{{ $j->hari }}</td>
                        <td>{{ $j->jam_label }}</td>
                        <td>{{ $j->lab->nama_lab }}</td>
                        <td>{{ $j->kelas->label }} · {{ $j->angkatan }}</td>
                        <td>{{ $j->mata_kuliah }}</td>
                        <td>{{ $j->dosen ?? '-' }}</td>
                        <td>{{ $j->jenis }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
