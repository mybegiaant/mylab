@extends('layouts.app')

@section('title', 'Ajukan Peminjaman Lab')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <span class="my-accent-line mb-2"></span>
            <h1 class="my-page-title mb-1">Ajukan Peminjaman Lab</h1>
            <p class="my-muted mb-0">Pilih lab, tanggal, jam, dan durasi tanpa mengetik.</p>
        </div>
        <a href="{{ route('transaksi.index') }}" class="my-link">
            <span class="material-symbols-rounded" aria-hidden="true">arrow_back</span> Riwayat saya
        </a>
    </div>

    <div class="my-card">
        <form action="{{ route('transaksi.store') }}" method="POST" class="my-stack">
            @csrf
            @include('transaksi._form')
            <div class="my-form-actions">
                <button type="submit" class="my-btn my-btn-primary w-100 w-md-auto">
                    <span class="material-symbols-rounded" aria-hidden="true">send</span> Kirim Pengajuan
                </button>
                <a href="{{ route('transaksi.index') }}" class="my-btn my-btn-tonal w-100 w-md-auto">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
