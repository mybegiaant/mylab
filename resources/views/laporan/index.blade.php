@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h3 class="mb-1">Laporan Peminjaman Laboratorium</h3>
        <div class="text-muted small">
            Periode: <strong>{{ $periode }}</strong> | Dibuat: {{ $dibuat->format('d/m/Y H:i') }}
        </div>
    </div>
    <div class="d-flex gap-1">
        <a href="{{ route('laporan.pdf', request()->except('page')) }}" class="btn btn-outline-dark btn-sm">Ekspor PDF</a>
        <a href="{{ route('laporan.excel', request()->except('page')) }}" class="btn btn-primary btn-sm">Ekspor Excel</a>
    </div>
</div>

<form method="GET" action="{{ route('laporan.index') }}" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-md-4">
            <label class="form-label">Cari</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Keperluan, lab, atau peminjam...">
        </div>
        <div class="col-md-2">
            <label class="form-label">Dari</label>
            <input type="date" name="dari" value="{{ request('dari') }}"
                   class="form-control @error('dari') is-invalid @enderror">
            @error('dari') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-2">
            <label class="form-label">Sampai</label>
            <input type="date" name="sampai" value="{{ request('sampai') }}"
                   class="form-control @error('sampai') is-invalid @enderror">
            @error('sampai') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (\App\Models\Transaksi::STATUS as $s)
                    <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Laboratorium</label>
            <select name="lab_id" class="form-select">
                <option value="">Semua lab</option>
                @foreach ($labs as $l)
                    <option value="{{ $l->id }}" @selected(request('lab_id') == $l->id)>{{ $l->nama_lab }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Kelas peminjam</label>
            <select name="kelas_id" class="form-select">
                <option value="">Semua kelas</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end gap-1">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-2">
        <div class="card text-bg-primary"><div class="card-body">
            <div class="fs-3">{{ $total }}</div><small>Total</small>
        </div></div>
    </div>
    @foreach (['Menunggu' => 'stone', 'Disetujui' => 'blue', 'Ditolak' => 'scarlet', 'Selesai' => 'selesai'] as $s => $warna)
        <div class="col-6 col-md-2">
            <div class="card text-bg-{{ $warna }}"><div class="card-body">
                <div class="fs-3">{{ $rekapStatus[$s] }}</div><small>{{ $s }}</small>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="card h-100"><div class="card-body">
            <h6>Rekap status</h6>
            <div style="height: 220px"><canvas id="chartStatus"></canvas></div>
            <table class="table table-sm mt-3 mb-0">
                @foreach ($rekapStatus as $s => $n)
                    <tr><td>{{ $s }}</td><td class="text-end">{{ $n }}</td></tr>
                @endforeach
            </table>
        </div></div>
    </div>
    <div class="col-md-7">
        <div class="card h-100"><div class="card-body">
            <h6>Rekap per laboratorium</h6>
            <div style="height: 220px"><canvas id="chartLab"></canvas></div>
            <table class="table table-sm mt-3 mb-0">
                @foreach ($rekapLab as $nama => $n)
                    <tr><td>{{ $nama }}</td><td class="text-end">{{ $n }}</td></tr>
                @endforeach
            </table>
        </div></div>
    </div>
</div>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>No</th>
            <th>@include('laporan._urut', ['kolom' => 'tanggal', 'label' => 'Tanggal'])</th>
            <th>Jam / Durasi</th>
            <th>@include('laporan._urut', ['kolom' => 'peminjam', 'label' => 'Peminjam'])</th>
            <th>Kelas</th>
            <th>@include('laporan._urut', ['kolom' => 'lab', 'label' => 'Lab'])</th>
            <th>Keperluan</th>
            <th>@include('laporan._urut', ['kolom' => 'status', 'label' => 'Status'])</th>
            <th>Detail</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($transaksis as $t)
            <tr>
                <td>{{ $transaksis->firstItem() + $loop->index }}</td>
                <td>{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $t->jam_label }} <small class="text-muted">({{ $t->durasi_label }})</small></td>
                <td>{{ $t->user->name ?? $t->user->email }}</td>
                <td>{{ $t->user->kelas?->label ?? '-' }}</td>
                <td>{{ $t->lab->nama_lab }}</td>
                <td>{{ $t->keperluan }}</td>
                <td>@include('transaksi._status', ['status' => $t->status])</td>
                <td><a href="{{ route('transaksi.show', $t) }}" class="btn btn-outline-primary btn-sm">Lihat</a></td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center">Tidak ada data yang cocok dengan filter ini.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $transaksis->links() }}
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: @json($rekapStatus->keys()),
        datasets: [{ data: @json($rekapStatus->values()), backgroundColor: ['#819EA8', '#1034A6', '#CC1D00', '#6c757d'] }]
    },
    options: { maintainAspectRatio: false }
});
new Chart(document.getElementById('chartLab'), {
    type: 'bar',
    data: {
        labels: @json($rekapLab->keys()),
        datasets: [{ label: 'Jumlah peminjaman', data: @json($rekapLab->values()), backgroundColor: '#1034A6' }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});
</script>
@endpush



