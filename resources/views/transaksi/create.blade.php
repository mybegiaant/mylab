@extends('layouts.app')

@section('title', 'Ajukan Peminjaman Lab')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Ajukan Peminjaman Lab</h3>
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">Riwayat saya</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf
            @include('transaksi._form')
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
