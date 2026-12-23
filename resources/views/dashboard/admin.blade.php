@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Dashboard Admin</h3>
    <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary btn-sm">Lihat laporan lengkap</a>
</div>

@php
    $kartu = [
        ['judul' => 'Total peminjaman', 'angka' => $totalTransaksi, 'warna' => 'primary', 'link' => route('transaksi.index')],
        ['judul' => 'Menunggu persetujuan', 'angka' => $rekapStatus['Menunggu Persetujuan'], 'warna' => 'secondary', 'link' => route('transaksi.index', ['status' => 'Menunggu Persetujuan'])],
        ['judul' => 'Disetujui', 'angka' => $rekapStatus['Disetujui'], 'warna' => 'primary', 'link' => route('transaksi.index', ['status' => 'Disetujui'])],
        ['judul' => 'Ditolak', 'angka' => $rekapStatus['Ditolak'], 'warna' => 'dark', 'link' => route('transaksi.index', ['status' => 'Ditolak'])],
        ['judul' => 'Laboratorium', 'angka' => $totalLab, 'warna' => 'secondary', 'link' => route('lab.index')],
        ['judul' => 'Pengguna (user)', 'angka' => $totalUser, 'warna' => 'secondary', 'link' => route('pengguna.index')],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach ($kartu as $k)
        <div class="col-6 col-md-2">
            <a href="{{ $k['link'] }}" class="text-decoration-none">
                <div class="card text-bg-{{ $k['warna'] }}">
                    <div class="card-body">
                        <div class="fs-2">{{ $k['angka'] }}</div>
                        <small>{{ $k['judul'] }}</small>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

@include('dashboard._peminjaman_disetujui')

<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card h-100"><div class="card-body">
            <h6>Peminjaman 6 bulan terakhir</h6>
            <div style="height: 260px"><canvas id="chartTren"></canvas></div>
        </div></div>
    </div>
    <div class="col-md-5">
        <div class="card h-100"><div class="card-body">
            <h6>Komposisi status</h6>
            <div style="height: 260px"><canvas id="chartStatus"></canvas></div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100"><div class="card-body">
            <h6>Perlu tindakan (menunggu persetujuan)</h6>
            <ul class="list-group list-group-flush">
                @forelse ($perluTindakan as $t)
                    <li class="list-group-item px-0">
                        <a href="{{ route('transaksi.show', $t) }}">{{ $t->user->name }} - {{ $t->lab->nama_lab }}</a>
                        <div class="small text-muted">{{ $t->tanggal_pinjam->format('d/m/Y H:i') }}, {{ $t->keperluan }}</div>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Tidak ada pengajuan yang menunggu.</li>
                @endforelse
            </ul>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card h-100"><div class="card-body">
            <h6>Aktivitas terbaru</h6>
            <ul class="list-group list-group-flush">
                @forelse ($aktivitas as $a)
                    <li class="list-group-item px-0">
                        {{ $a->pemroses?->name ?? '(akun dihapus)' }}
                        mengubah peminjaman
                        <a href="{{ route('transaksi.show', $a) }}">{{ $a->user->name }} - {{ $a->lab->nama_lab }}</a>
                        menjadi @include('transaksi._status', ['status' => $a->status])
                        <div class="small text-muted">{{ $a->diproses_pada->format('d/m/Y H:i') }}</div>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Belum ada aktivitas.</li>
                @endforelse
            </ul>
        </div></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartTren'), {
    type: 'bar',
    data: {
        labels: @json($tren->keys()),
        datasets: [{ label: 'Jumlah peminjaman', data: @json($tren->values()), backgroundColor: '#0d6efd' }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: @json($rekapStatus->keys()),
        datasets: [{ data: @json($rekapStatus->values()), backgroundColor: ['#6c757d', '#0d6efd', '#212529', '#adb5bd'] }]
    },
    options: { maintainAspectRatio: false }
});
</script>
@endpush