@extends('layouts.app')

@section('title', 'Detail Pindah Jadwal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Detail Pindah Jadwal #{{ $p->id }}</h3>
    <a href="{{ route('pindah-jadwal.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">@include('transaksi._status', ['status' => $p->status])</dd>

            <dt class="col-sm-3">Mahasiswa</dt>
            <dd class="col-sm-9">{{ $p->user->name ?? $p->user->email }} ({{ $p->user->kelas?->nama }} · Angkatan {{ $p->user->angkatan }})</dd>

            <dt class="col-sm-3">Jadwal Asal</dt>
            <dd class="col-sm-9">
                {{ $p->jadwalAsal?->mata_kuliah }} · {{ $p->jadwalAsal?->hari }}, {{ $p->jadwalAsal?->jam_label }}<br>
                <small class="text-muted">{{ $p->jadwalAsal?->lab?->nama_lab }} · {{ $p->jadwalAsal?->dosen }} · {{ $p->jadwalAsal?->jenis }}</small>
            </dd>

            <dt class="col-sm-3">Tujuan</dt>
            <dd class="col-sm-9">{{ $p->hari_tujuan }}, {{ $p->jam_tujuan_label }} · {{ $p->labTujuan->nama_lab }}</dd>

            <dt class="col-sm-3">Alasan</dt>
            <dd class="col-sm-9">{{ $p->alasan }}</dd>

            @if ($p->alasan_penolakan)
                <dt class="col-sm-3">Alasan penolakan</dt>
                <dd class="col-sm-9 text-danger" style="white-space:pre-line">{{ $p->alasan_penolakan }}</dd>
            @endif

            <dt class="col-sm-3">Diproses oleh</dt>
            <dd class="col-sm-9">
                @if ($p->diproses_pada)
                    {{ $p->pemroses?->name ?? '(akun dihapus)' }}, {{ $p->diproses_pada->format('d/m/Y H:i') }}
                @else
                    Belum diproses
                @endif
            </dd>

            @if ($p->selesai_pada)
                <dt class="col-sm-3">Ditandai selesai</dt>
                <dd class="col-sm-9">{{ $p->penyelesai?->name ?? '(akun dihapus)' }}, {{ $p->selesai_pada->format('d/m/Y H:i') }}</dd>
            @endif
        </dl>
    </div>
</div>

@if (auth()->user()->isAdmin())
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="mb-2">Tindakan Admin</h5>
            @if ($p->status === 'Disetujui')
                <p class="small text-muted">Setelah mengubah jadwal di infojadwal dan memperbarui salinan jadwal, tandai permintaan ini selesai.</p>
            @endif
            @include('pindah_jadwal._aksi', ['p' => $p])
        </div>
    </div>
@endif

@if (auth()->id() === $p->user_id && $p->status === 'Menunggu')
    <form action="{{ route('pindah-jadwal.destroy', $p) }}" method="POST"
          onsubmit="return confirm('Yakin hapus permintaan ini?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Permintaan</button>
    </form>
@endif
@endsection
