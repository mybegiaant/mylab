@extends('layouts.app')

@section('content')
<h3 class="mb-3">Laporan Peminjaman Laboratorium</h3>

<form method="GET" action="{{ route('laporan.index') }}" class="row g-2 mb-3 d-print-none">
    <div class="col-md-3">
        <label class="form-label">Dari tanggal</label>
        <input type="date" name="dari" value="{{ request('dari') }}"
               class="form-control @error('dari') is-invalid @enderror">
        @error('dari') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Sampai tanggal</label>
        <input type="date" name="sampai" value="{{ request('sampai') }}"
               class="form-control @error('sampai') is-invalid @enderror">
        @error('sampai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach (['Menunggu Persetujuan', 'Disetujui', 'Ditolak', 'Selesai'] as $s)
                <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex align-items-end gap-1">
        <button type="submit" class="btn btn-primary">Tampilkan</button>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">Reset</a>
        <button type="button" class="btn btn-outline-dark" onclick="window.print()">Cetak</button>
    </div>
</form>

<p>
    Total: <strong>{{ $transaksis->count() }}</strong> peminjaman
    @foreach ($rekap as $status => $jumlah)
        | {{ $status }}: <strong>{{ $jumlah }}</strong>
    @endforeach
</p>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Peminjam</th>
            <th>Kelas</th>
            <th>Lab</th>
            <th>Keperluan</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($transaksis as $t)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $t->tanggal_pinjam->format('d/m/Y H:i') }}</td>
                <td>{{ $t->user->name }}</td>
                <td>{{ $t->user->kelas ? $t->user->kelas->nama . ' (' . $t->user->kelas->prodi . ')' : '-' }}</td>
                <td>{{ $t->lab->nama_lab }}</td>
                <td>{{ $t->keperluan }}</td>
                <td>{{ $t->status }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">Tidak ada data pada filter ini.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection