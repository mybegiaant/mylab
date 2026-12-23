@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Detail Peminjaman #{{ $t->id }}</h3>
    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">@include('transaksi._status', ['status' => $t->status])</dd>

            <dt class="col-sm-3">Peminjam</dt>
            <dd class="col-sm-9">{{ $t->user->name }} ({{ $t->user->email }})</dd>

            <dt class="col-sm-3">Kelas</dt>
            <dd class="col-sm-9">{{ $t->user->kelas?->label ?? '-' }}</dd>

            <dt class="col-sm-3">Laboratorium</dt>
            <dd class="col-sm-9">{{ $t->lab->nama_lab }}</dd>

            <dt class="col-sm-3">Waktu mulai</dt>
            <dd class="col-sm-9">{{ $t->tanggal_pinjam->format('d/m/Y H:i') }}</dd>

            <dt class="col-sm-3">Durasi</dt>
            <dd class="col-sm-9">{{ $t->durasi_label }}@if($t->selesai_pinjam) (selesai {{ $t->selesai_pinjam->format('H:i') }})@endif</dd>

            <dt class="col-sm-3">Keperluan</dt>
            <dd class="col-sm-9">{{ $t->keperluan }}</dd>

            @if ($t->alasan_pindah)
                <dt class="col-sm-3">Alasan pindah jadwal</dt>
                <dd class="col-sm-9">{{ $t->alasan_pindah }}</dd>
            @endif

            <dt class="col-sm-3">Diajukan pada</dt>
            <dd class="col-sm-9">{{ $t->created_at->format('d/m/Y H:i') }}</dd>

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
    <div class="mt-3">@include('transaksi._aksi', ['t' => $t])</div>
@endif
@endsection
