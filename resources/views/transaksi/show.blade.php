@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <span class="my-accent-line mb-2"></span>
            <h1 class="my-page-title mb-0">Detail Peminjaman #{{ $t->id }}</h1>
        </div>
        <a href="{{ route('transaksi.index') }}" class="my-link">
            <span class="material-symbols-rounded" aria-hidden="true">arrow_back</span> Kembali
        </a>
    </div>

    <div class="my-card">
        <dl class="my-detail-list">
            <dt>Status</dt>
            <dd>@include('transaksi._status', ['status' => $t->status])</dd>

            <dt>Peminjam</dt>
            <dd>{{ $t->user->name ?? $t->user->email }} ({{ $t->user->email }})</dd>

            <dt>Peran / Kelas</dt>
            <dd>{{ $t->user->peranLabel() }}{{ $t->user->kelas ? ' · ' . $t->user->kelas->label : '' }}{{ $t->user->angkatan ? ' · Angkatan ' . $t->user->angkatan : '' }}</dd>

            <dt>Laboratorium</dt>
            <dd>{{ $t->lab->nama_lab }}</dd>

            <dt>Tanggal</dt>
            <dd>{{ $t->tanggal_pinjam->format('d/m/Y') }}</dd>

            <dt>Jam</dt>
            <dd>{{ $t->jam_label }} ({{ $t->durasi_label }})</dd>

            <dt>Keperluan</dt>
            <dd>{{ $t->keperluan }}</dd>

            @if ($t->alasan_penolakan)
                <dt>Alasan penolakan</dt>
                <dd style="color:var(--my-danger);white-space:pre-line">{{ $t->alasan_penolakan }}</dd>
            @endif

            <dt>Diproses oleh</dt>
            <dd>
                @if ($t->diproses_pada)
                    {{ $t->pemroses?->name ?? '(akun dihapus)' }}, {{ $t->diproses_pada->format('d/m/Y H:i') }}
                @else
                    Belum diproses
                @endif
            </dd>
        </dl>
    </div>

    @if (auth()->user()->isAdmin())
        <div class="my-card my-stack">
            <h2 class="mb-0" style="font-size:20px">Tindakan Admin</h2>
            @include('transaksi._aksi', ['t' => $t])
        </div>
    @endif

    @php $bolehKelola = (auth()->id() === $t->user_id || auth()->user()->isAdmin()) && $t->status === 'Menunggu'; @endphp

    @if ($bolehKelola)
        <div class="my-card my-stack">
            <h2 class="mb-0" style="font-size:20px">Ubah Pengajuan</h2>
            <form action="{{ route('transaksi.update', $t) }}" method="POST" class="my-stack">
                @csrf
                @method('PUT')
                @include('transaksi._form', ['t' => $t])
                <div class="my-form-actions">
                    <button type="submit" class="my-btn my-btn-primary">Simpan Perubahan</button>
                </div>
            </form>

            <form action="{{ route('transaksi.destroy', $t) }}" method="POST"
                  onsubmit="return confirm('Yakin hapus pengajuan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="my-btn my-btn-danger">Hapus Pengajuan</button>
            </form>
        </div>
    @endif
</div>
@endsection
