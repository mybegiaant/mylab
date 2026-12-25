@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Detail Peminjaman #{{ $t->id }}</h3>
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">@include('transaksi._status', ['status' => $t->status])</dd>

            <dt class="col-sm-3">Peminjam</dt>
            <dd class="col-sm-9">{{ $t->user->name ?? $t->user->email }} ({{ $t->user->email }})</dd>

            <dt class="col-sm-3">Peran / Kelas</dt>
            <dd class="col-sm-9">{{ $t->user->peranLabel() }}{{ $t->user->kelas ? ' · ' . $t->user->kelas->label : '' }}{{ $t->user->angkatan ? ' · Angkatan ' . $t->user->angkatan : '' }}</dd>

            <dt class="col-sm-3">Laboratorium</dt>
            <dd class="col-sm-9">{{ $t->lab->nama_lab }}</dd>

            <dt class="col-sm-3">Tanggal</dt>
            <dd class="col-sm-9">{{ $t->tanggal_pinjam->format('d/m/Y') }}</dd>

            <dt class="col-sm-3">Jam</dt>
            <dd class="col-sm-9">{{ $t->jam_label }} ({{ $t->durasi_label }})</dd>

            <dt class="col-sm-3">Keperluan</dt>
            <dd class="col-sm-9">{{ $t->keperluan }}</dd>

            @if ($t->alasan_penolakan)
                <dt class="col-sm-3">Alasan penolakan</dt>
                <dd class="col-sm-9 text-danger" style="white-space:pre-line">{{ $t->alasan_penolakan }}</dd>
            @endif

            <dt class="col-sm-3">Diproses oleh</dt>
            <dd class="col-sm-9">
                @if ($t->diproses_pada)
                    {{ $t->pemroses?->name ?? '(akun dihapus)' }}, {{ $t->diproses_pada->format('d/m/Y H:i') }}
                @else
                    Belum diproses
                @endif
            </dd>
        </dl>
    </div>
</div>

@if (auth()->user()->isAdmin())
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="mb-3">Tindakan Admin</h5>
            @include('transaksi._aksi', ['t' => $t])
        </div>
    </div>
@endif

@php $bolehKelola = (auth()->id() === $t->user_id || auth()->user()->isAdmin()) && $t->status === 'Menunggu'; @endphp

@if ($bolehKelola)
    <div class="card">
        <div class="card-body">
            <h5 class="mb-3">Ubah Pengajuan</h5>
            <form action="{{ route('transaksi.update', $t) }}" method="POST">
                @csrf
                @method('PUT')
                @include('transaksi._form', ['t' => $t])
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>

            <form action="{{ route('transaksi.destroy', $t) }}" method="POST" class="mt-3"
                  onsubmit="return confirm('Yakin hapus pengajuan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Pengajuan</button>
            </form>
        </div>
    </div>
@endif
@endsection
