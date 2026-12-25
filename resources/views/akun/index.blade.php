@extends('layouts.app')

@section('title', 'Akun Saya')

@section('content')
<div class="my-stack">
    <div>
        <span class="my-accent-line mb-2"></span>
        <h1 class="my-page-title mb-1">Akun Saya</h1>
        <p class="my-muted mb-0">Informasi akun dan akses Anda di MyLab.</p>
    </div>

    <div class="my-card my-stack">
        <div class="d-flex align-items-center gap-3">
            <span class="my-brand-icon" style="width:56px;height:56px;font-size:24px">{{ strtoupper(substr($user->name ?? $user->email, 0, 1)) }}</span>
            <div>
                <div class="fw-semibold fs-5">{{ $user->name ?? $user->email }}</div>
                <div class="my-muted">{{ $user->peranLabel() }}</div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="my-muted">Email</div>
                <div class="fw-semibold">{{ $user->email }}</div>
            </div>
            @if ($user->isMahasiswa())
                <div class="col-md-3">
                    <div class="my-muted">Kelas</div>
                    <div class="fw-semibold">{{ $user->kelas?->nama ?? '-' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="my-muted">Angkatan</div>
                    <div class="fw-semibold">{{ $user->angkatan ?? '-' }}</div>
                </div>
            @endif
            <div class="col-md-6">
                <div class="my-muted">Status akun</div>
                <span class="status-badge {{ $user->aktif ? 'status-Disetujui' : 'status-Ditolak' }}">
                    <span class="material-symbols-rounded" aria-hidden="true">{{ $user->aktif ? 'check_circle' : 'cancel' }}</span>
                    {{ $user->aktif ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
        </div>

        <div class="my-form-actions">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="my-btn my-btn-danger">
                    <span class="material-symbols-rounded" aria-hidden="true">logout</span> Keluar
                </button>
            </form>
            <a class="my-btn my-btn-tonal" href="{{ route('dashboard') }}">Ke Beranda</a>
        </div>
    </div>
</div>
@endsection
