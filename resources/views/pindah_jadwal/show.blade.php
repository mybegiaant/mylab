@extends('layouts.app')

@section('title', 'Detail Pindah Jadwal')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <span class="my-accent-line mb-2"></span>
            <h1 class="my-page-title mb-0">Detail Pindah Jadwal #{{ $p->id }}</h1>
        </div>
        <a href="{{ route('pindah-jadwal.index') }}" class="my-link">
            <span class="material-symbols-rounded" aria-hidden="true">arrow_back</span> Kembali
        </a>
    </div>

    <div class="my-card">
        <dl class="my-detail-list">
            <dt>Status</dt>
            <dd>@include('transaksi._status', ['status' => $p->status])</dd>

            <dt>Mahasiswa</dt>
            <dd>{{ $p->user->name ?? $p->user->email }} ({{ $p->user->kelas?->nama }} · Angkatan {{ $p->user->angkatan }})</dd>

            <dt>Jadwal Asal</dt>
            <dd>
                {{ $p->jadwalAsal?->mata_kuliah }} · {{ $p->jadwalAsal?->hari }}, {{ $p->jadwalAsal?->jam_label }}<br>
                <span class="my-muted">{{ $p->jadwalAsal?->lab?->nama_lab }} · {{ $p->jadwalAsal?->dosen }} · {{ $p->jadwalAsal?->jenis }}</span>
            </dd>

            <dt>Tujuan</dt>
            <dd>{{ $p->hari_tujuan }}, {{ $p->jam_tujuan_label }} · {{ $p->labTujuan->nama_lab }}</dd>

            <dt>Alasan</dt>
            <dd>{{ $p->alasan }}</dd>

            @if ($p->alasan_penolakan)
                <dt>Alasan penolakan</dt>
                <dd style="color:var(--my-danger);white-space:pre-line">{{ $p->alasan_penolakan }}</dd>
            @endif

            <dt>Diproses oleh</dt>
            <dd>
                @if ($p->diproses_pada)
                    {{ $p->pemroses?->name ?? '(akun dihapus)' }}, {{ $p->diproses_pada->format('d/m/Y H:i') }}
                @else
                    Belum diproses
                @endif
            </dd>

            @if ($p->selesai_pada)
                <dt>Ditandai selesai</dt>
                <dd>{{ $p->penyelesai?->name ?? '(akun dihapus)' }}, {{ $p->selesai_pada->format('d/m/Y H:i') }}</dd>
            @endif
        </dl>
    </div>

    @if (auth()->user()->isAdmin())
        <div class="my-card my-stack">
            <h2 class="mb-0" style="font-size:20px">Tindakan Admin</h2>
            @if ($p->status === 'Disetujui')
                <p class="my-muted mb-0">Setelah mengubah jadwal di infojadwal dan memperbarui salinan jadwal, tandai permintaan ini selesai.</p>
            @endif
            @include('pindah_jadwal._aksi', ['p' => $p])
            @if (in_array('Ditolak', \App\Models\PindahJadwal::ALUR[$p->status] ?? [], true))
                @include('transaksi._tolak_modal', ['t' => $p, 'rute' => 'pindah-jadwal.status', 'id' => 'tolak-p-' . $p->id])
            @endif
        </div>
    @endif

    @if (auth()->id() === $p->user_id && $p->status === 'Menunggu')
        <form action="{{ route('pindah-jadwal.destroy', $p) }}" method="POST"
              onsubmit="return confirm('Yakin hapus permintaan ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="my-btn my-btn-danger">Hapus Permintaan</button>
        </form>
    @endif
</div>
@endsection
