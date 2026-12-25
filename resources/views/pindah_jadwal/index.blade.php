@extends('layouts.app')

@section('title', 'Pindah Jadwal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <h3 class="mb-0">{{ auth()->user()->isAdmin() ? 'Pengajuan Pindah Jadwal' : 'Permintaan Pindah Jadwal Saya' }}</h3>
    @if (auth()->user()->bisaAjukanPindahJadwal())
        <a href="{{ route('pindah-jadwal.create') }}" class="btn btn-primary">+ Ajukan Pindah Jadwal</a>
    @endif
</div>

<ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link" href="{{ route('transaksi.index') }}">Peminjaman Lab</a></li>
    <li class="nav-item"><a class="nav-link active" href="{{ route('pindah-jadwal.index') }}">Pindah Jadwal</a></li>
</ul>

<form method="GET" action="{{ route('pindah-jadwal.index') }}" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach ($statusList as $s)
                <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto d-flex gap-1">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('pindah-jadwal.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

@forelse ($pindahs as $p)
    @if ($loop->first)
        <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    @if (auth()->user()->isAdmin()) <th>Mahasiswa</th> @endif
                    <th>Jadwal Asal</th>
                    <th>Tujuan</th>
                    <th>Alasan</th>
                    <th>Status</th>
                    <th style="width:220px">Aksi</th>
                </tr>
            </thead>
            <tbody>
    @endif
                <tr>
                    <td>{{ $pindahs->firstItem() + $loop->index }}</td>
                    @if (auth()->user()->isAdmin())
                        <td>{{ $p->user->name ?? $p->user->email }}<div class="small text-muted">{{ $p->user->kelas?->nama }} · {{ $p->user->angkatan }}</div></td>
                    @endif
                    <td>
                        {{ $p->jadwalAsal?->mata_kuliah }}<br>
                        <small class="text-muted">{{ $p->jadwalAsal?->hari }}, {{ $p->jadwalAsal?->jam_label }} · {{ $p->jadwalAsal?->lab?->nama_lab }}</small>
                    </td>
                    <td>
                        {{ $p->hari_tujuan }}, {{ $p->jam_tujuan_label }}<br>
                        <small class="text-muted">{{ $p->labTujuan->nama_lab }}</small>
                    </td>
                    <td>{{ $p->alasan }}</td>
                    <td>@include('transaksi._status', ['status' => $p->status])</td>
                    <td>
                        <div class="d-flex flex-wrap gap-1 align-items-center">
                            <a href="{{ route('pindah-jadwal.show', $p) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                            @if (auth()->user()->isAdmin())
                                @include('pindah_jadwal._aksi', ['p' => $p])
                            @endif
                        </div>
                    </td>
                </tr>
    @if ($loop->last)
            </tbody>
        </table>
        </div>
        {{ $pindahs->links() }}
    @endif
@empty
    <div class="kosong">
        <p class="mb-2">Belum ada permintaan pindah jadwal yang cocok.</p>
        @if (auth()->user()->bisaAjukanPindahJadwal())
            <a href="{{ route('pindah-jadwal.create') }}" class="btn btn-primary">Ajukan Pindah Jadwal</a>
        @endif
    </div>
@endforelse
@endsection
