@extends('layouts.app')

@section('title', auth()->user()->isAdmin() ? 'Pengajuan' : 'Riwayat Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <h3 class="mb-0">{{ auth()->user()->isAdmin() ? 'Pengajuan Peminjaman' : 'Riwayat Peminjaman Saya' }}</h3>
    @if (auth()->user()->isPeminjam())
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">+ Ajukan Pinjam</a>
    @endif
</div>

<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('transaksi.index') }}">Peminjaman Lab</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('pindah-jadwal.index') }}">
            Pindah Jadwal
            @if ($pindahBaru > 0 && auth()->user()->isAdmin())
                <span class="badge notif-badge">{{ $pindahBaru }}</span>
            @endif
        </a>
    </li>
</ul>

<form method="GET" action="{{ route('transaksi.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
               placeholder="Cari keperluan, lab, atau peminjam...">
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach ($statusList as $s)
                <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="lab_id" class="form-select">
            <option value="">Semua lab</option>
            @foreach ($labs as $l)
                <option value="{{ $l->id }}" @selected(request('lab_id') == $l->id)>{{ $l->nama_lab }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <input type="date" name="dari" value="{{ request('dari') }}" class="form-control" title="Dari tanggal">
    </div>
    <div class="col-auto d-flex gap-1">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

@forelse ($transaksis as $t)
    @if ($loop->first)
        <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    @if (auth()->user()->isAdmin()) <th>Peminjam</th> @endif
                    <th>Lab</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th style="width:220px">Aksi</th>
                </tr>
            </thead>
            <tbody>
    @endif
                <tr>
                    <td>{{ $transaksis->firstItem() + $loop->index }}</td>
                    @if (auth()->user()->isAdmin()) <td>{{ $t->user->name ?? $t->user->email }}</td> @endif
                    <td><a href="{{ route('transaksi.show', $t) }}">{{ $t->lab->nama_lab }}</a></td>
                    <td>{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $t->jam_label }} <small class="text-muted">({{ $t->durasi_label }})</small></td>
                    <td>{{ $t->keperluan }}</td>
                    <td>@include('transaksi._status', ['status' => $t->status])</td>
                    <td>
                        <div class="d-flex flex-wrap gap-1 align-items-center">
                            <a href="{{ route('transaksi.show', $t) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                            @if (auth()->user()->isAdmin() && $t->status === 'Menunggu')
                                <form action="{{ route('transaksi.status', $t) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Disetujui">
                                    <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                                </form>
                                <button type="button" class="btn btn-tolak btn-sm" data-bs-toggle="modal" data-bs-target="#tolak-{{ $t->id }}">Tolak</button>
                                @include('transaksi._tolak_modal', ['t' => $t, 'id' => 'tolak-' . $t->id])
                            @endif
                        </div>
                    </td>
                </tr>
    @if ($loop->last)
            </tbody>
        </table>
        </div>
        {{ $transaksis->links() }}
    @endif
@empty
    <div class="kosong">
        <p class="mb-2">Belum ada data peminjaman yang cocok dengan filter ini.</p>
        @if (auth()->user()->isPeminjam())
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Ajukan Pinjam</a>
        @endif
    </div>
@endforelse
@endsection
