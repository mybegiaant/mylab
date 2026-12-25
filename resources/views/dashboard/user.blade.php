@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <span class="my-accent-line mb-2"></span>
            <h1 class="my-page-title mb-0">Halo, {{ auth()->user()->name ?? auth()->user()->email }}</h1>
        </div>
        <a href="{{ route('transaksi.create') }}" class="my-btn my-btn-primary">
            <span class="material-symbols-rounded" aria-hidden="true">add</span> Ajukan Pinjam
        </a>
    </div>

    <div class="row g-3">
        <div class="col-4">
            <div class="my-card text-bg-stone h-100" style="padding:18px">
                <div class="fs-2 fw-bold">{{ $menunggu }}</div>
                <div class="small fw-semibold">Menunggu</div>
            </div>
        </div>
        <div class="col-4">
            <div class="my-card text-bg-blue h-100" style="padding:18px">
                <div class="fs-2 fw-bold">{{ $disetujui }}</div>
                <div class="small fw-semibold">Disetujui</div>
            </div>
        </div>
        <div class="col-4">
            <div class="my-card text-bg-scarlet h-100" style="padding:18px">
                <div class="fs-2 fw-bold">{{ $ditolak }}</div>
                <div class="small fw-semibold">Ditolak</div>
            </div>
        </div>
    </div>

    @include('dashboard._peminjaman_disetujui')

    <div>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="mb-0" style="font-size:20px">Riwayat Pengajuan Saya</h2>
            <a class="my-link" href="{{ route('transaksi.index') }}">Lihat semua <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></a>
        </div>
        @if ($terbaru->isEmpty())
            <div class="my-kosong">
                <p class="mb-3">Anda belum memiliki pengajuan peminjaman.</p>
                <a href="{{ route('transaksi.create') }}" class="my-btn my-btn-primary">Ajukan Pinjam</a>
            </div>
        @else
            <div class="my-card my-table-desktop" style="padding:0;overflow:hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Lab</th><th>Tanggal</th><th>Jam</th><th>Keperluan</th><th class="pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($terbaru as $t)
                                <tr>
                                    <td class="ps-4">{{ $t->lab->nama_lab }}</td>
                                    <td>{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                                    <td>{{ $t->jam_label }}</td>
                                    <td>{{ $t->keperluan }}</td>
                                    <td class="pe-4">@include('transaksi._status', ['status' => $t->status])</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="my-mobile-list">
                @foreach ($terbaru as $t)
                    <div class="my-card" style="margin-bottom:0">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            @include('transaksi._status', ['status' => $t->status])
                            <span class="my-muted">{{ $t->tanggal_pinjam->format('d/m/Y') }}</span>
                        </div>
                        <div class="fw-semibold fs-5">{{ $t->lab->nama_lab }}</div>
                        <div class="my-muted">{{ $t->jam_label }}</div>
                        <div class="my-muted">{{ $t->keperluan }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @if (auth()->user()->isMahasiswa())
        <div>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="mb-0" style="font-size:20px">Pindah Jadwal Saya</h2>
                <a class="my-link" href="{{ route('pindah-jadwal.index') }}">Lihat semua <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></a>
            </div>
            @if ($pindahSaya->isEmpty())
                <div class="my-kosong">
                    <p class="mb-3">Belum ada permintaan pindah jadwal.</p>
                    @if (auth()->user()->bisaAjukanPindahJadwal())
                        <a href="{{ route('pindah-jadwal.create') }}" class="my-btn my-btn-tonal">Ajukan Pindah Jadwal</a>
                    @endif
                </div>
            @else
                <div class="my-card my-table-desktop" style="padding:0;overflow:hidden">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr><th class="ps-4">Jadwal Asal</th><th>Tujuan</th><th>Alasan</th><th class="pe-4">Status</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($pindahSaya as $p)
                                    <tr>
                                        <td class="ps-4">{{ $p->jadwalAsal?->mata_kuliah }} ({{ $p->jadwalAsal?->hari }})</td>
                                        <td>{{ $p->hari_tujuan }}, {{ $p->jam_tujuan_label }} · {{ $p->labTujuan->nama_lab }}</td>
                                        <td>{{ $p->alasan }}</td>
                                        <td class="pe-4">@include('transaksi._status', ['status' => $p->status])</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="my-mobile-list">
                    @foreach ($pindahSaya as $p)
                        <div class="my-card" style="margin-bottom:0">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                @include('transaksi._status', ['status' => $p->status])
                                <span class="my-muted">{{ $p->jadwalAsal?->hari }}</span>
                            </div>
                            <div class="fw-semibold fs-5">{{ $p->jadwalAsal?->mata_kuliah }}</div>
                            <div class="my-muted">Tujuan: {{ $p->hari_tujuan }}, {{ $p->jam_tujuan_label }} · {{ $p->labTujuan->nama_lab }}</div>
                            <div class="my-muted">{{ $p->alasan }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <div>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="mb-0" style="font-size:20px">Jadwal Lab</h2>
            <a class="my-link" href="{{ route('jadwal.index') }}">Lihat semua <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></a>
        </div>

        @include('jadwal._filter_dan_daftar', ['actionUrl' => route('dashboard')])
    </div>
</div>
@endsection
