@extends('layouts.app')

@section('title', 'Jadwal Lab')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <h1 class="my-page-title mb-1">Jadwal Lab</h1>
            <p class="my-muted mb-0">Salinan jadwal dari <code>data/jadwal.csv</code> · {{ $total }} jadwal tersimpan.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a class="my-link" href="{{ $urlInfojadwal }}" target="_blank" rel="noopener noreferrer">
                Buka Infojadwal <span class="material-symbols-rounded" aria-hidden="true">north_east</span>
            </a>
            @if (auth()->user()->isAdmin())
                <a class="my-btn my-btn-primary" href="{{ route('jadwal.impor') }}">
                    <span class="material-symbols-rounded" aria-hidden="true">upload_file</span> Impor CSV
                </a>
            @endif
        </div>
    </div>

    @include('jadwal._filter_dan_daftar', ['actionUrl' => route('jadwal.index')])

    <div class="my-card d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <span class="my-accent-line mb-2"></span>
            <div class="fw-semibold">Butuh jadwal terbaru dari infojadwal?</div>
            <div class="my-muted">Tahap 3 akan mengintegrasikan langsung; untuk sekarang admin dapat mengunggah ulang CSV.</div>
        </div>
        <a class="my-link" href="{{ $urlInfojadwal }}" target="_blank" rel="noopener noreferrer">
            Buka Infojadwal <span class="material-symbols-rounded" aria-hidden="true">north_east</span>
        </a>
    </div>
</div>
@endsection
