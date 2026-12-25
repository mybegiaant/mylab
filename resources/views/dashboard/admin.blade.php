@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <h3 class="mb-0">Dashboard Admin</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('pindah-jadwal.index') }}" class="btn btn-outline-primary btn-sm">Pindah Jadwal @if ($pindahMenunggu > 0) <span class="badge notif-badge">{{ $pindahMenunggu }}</span> @endif</a>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary btn-sm">Lihat laporan lengkap</a>
    </div>
</div>

@php
    $kartu = [
        ['judul' => 'Total peminjaman', 'angka' => $totalTransaksi, 'warna' => 'blue'],
        ['judul' => 'Menunggu', 'angka' => $rekapStatus['Menunggu'], 'warna' => 'stone'],
        ['judul' => 'Disetujui', 'angka' => $rekapStatus['Disetujui'], 'warna' => 'blue'],
        ['judul' => 'Ditolak', 'angka' => $rekapStatus['Ditolak'], 'warna' => 'scarlet'],
        ['judul' => 'Laboratorium', 'angka' => $totalLab, 'warna' => 'stone'],
        ['judul' => 'Mahasiswa & Dosen', 'angka' => $totalUser, 'warna' => 'stone'],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach ($kartu as $k)
        <div class="col-6 col-md-2">
            <div class="card text-bg-{{ $k['warna'] }} h-100">
                <div class="card-body">
                    <div class="fs-2 fw-bold">{{ $k['angka'] }}</div>
                    <small>{{ $k['judul'] }}</small>
                </div>
            </div>
        </div>
    @endforeach
</div>

@include('dashboard._peminjaman_disetujui')

<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Perlu tindakan (peminjaman)</h6>
                <span class="small text-muted">Lihat semua</span>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($perluTindakan as $t)
                    <li class="list-group-item px-0">
                        {{ $t->user->name ?? $t->user->email }} — {{ $t->lab->nama_lab }}
                        <div class="small text-muted">{{ $t->tanggal_pinjam->format('d/m/Y') }}, {{ $t->jam_label }}</div>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Tidak ada pengajuan peminjaman yang menunggu.</li>
                @endforelse
            </ul>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Perlu tindakan (pindah jadwal)</h6>
                <span class="small text-muted">Lihat semua</span>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($pindahTindakan as $p)
                    <li class="list-group-item px-0">
                        {{ $p->user->name ?? $p->user->email }} — {{ $p->labTujuan->nama_lab }}
                        <div class="small text-muted">{{ $p->hari_tujuan }}, {{ $p->jam_tujuan_label }}</div>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Tidak ada permintaan pindah jadwal yang menunggu.</li>
                @endforelse
            </ul>
        </div></div>
    </div>
</div>

<div class="card mt-3"><div class="card-body">
    <h6 class="mb-2">Aktivitas terbaru</h6>
    <ul class="list-group list-group-flush">
        @forelse ($aktivitas as $a)
            <li class="list-group-item px-0">
                {{ $a->pemroses?->name ?? '(akun dihapus)' }} mengubah peminjaman
                {{ $a->user->name ?? $a->user->email }} — {{ $a->lab->nama_lab }}
                menjadi @include('transaksi._status', ['status' => $a->status])
                <div class="small text-muted">{{ $a->diproses_pada->format('d/m/Y H:i') }}</div>
            </li>
        @empty
            <li class="list-group-item px-0 text-muted">Belum ada aktivitas.</li>
        @endforelse
    </ul>
</div></div>
@endsection
