@extends('layouts.app')

@section('title', 'Impor Jadwal CSV')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <h1 class="my-page-title mb-1">Impor Jadwal CSV</h1>
            <p class="my-muted mb-0">Kolom mengikuti file asli: Activity Id, Day, Hour, Students Sets, PRODI, Subject, Teachers, Activity Tags, Room.</p>
        </div>
        <a class="my-link" href="{{ route('jadwal.index') }}">
            <span class="material-symbols-rounded" aria-hidden="true">arrow_back</span> Kembali
        </a>
    </div>

    <div class="my-card my-stack">
        <form method="POST" action="{{ route('jadwal.impor.proses') }}" enctype="multipart/form-data" class="my-stack">
            @csrf
            <div>
                <label for="berkas" class="my-label">Unggah ulang berkas CSV</label>
                <input type="file" name="berkas" id="berkas" accept=".csv,text/csv"
                       class="my-input @error('berkas') is-invalid @enderror" required>
                @error('berkas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <p class="my-hint mb-0">Maksimal 5 MB. Baris dengan Activity Id yang sama akan diperbarui.</p>
            </div>
            <div class="my-form-actions">
                <button type="submit" class="my-btn my-btn-primary">Impor Berkas</button>
            </div>
        </form>

        <hr style="border:0;border-top:1px solid var(--my-line);margin:0">

        <form method="POST" action="{{ route('jadwal.impor.proses') }}" class="my-stack">
            @csrf
            <input type="hidden" name="sumber" value="bawaan">
            <div>
                <div class="fw-semibold">Atau gunakan salinan bawaan</div>
                <div class="my-muted">Baca <code>data/jadwal.csv</code> yang tersedia di folder proyek.</div>
            </div>
            <div class="my-form-actions">
                <button type="submit" class="my-btn my-btn-tonal">Impor data/jadwal.csv</button>
            </div>
        </form>
    </div>

    <div class="my-card d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <div class="fw-semibold">Rujukan jadwal resmi</div>
            <div class="my-muted">Salinan di sistem diperbarui dari CSV; cek infojadwal bila ada perubahan terbaru.</div>
        </div>
        <a class="my-link" href="{{ $urlInfojadwal }}" target="_blank" rel="noopener noreferrer">
            Buka Infojadwal <span class="material-symbols-rounded" aria-hidden="true">north_east</span>
        </a>
    </div>
</div>
@endsection
