@extends('layouts.app')

@section('title', 'Ajukan Pindah Jadwal')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <h1 class="my-page-title mb-1">Ajukan Pindah Jadwal</h1>
            <p class="my-muted mb-0">Pilih jadwal kelas Anda, lalu ambil slot kosong dari salinan jadwal.</p>
        </div>
        <a class="my-link" href="{{ route('pindah-jadwal.index') }}">
            <span class="material-symbols-rounded" aria-hidden="true">arrow_back</span> Kembali
        </a>
    </div>

    @if ($jadwals->isEmpty())
        <div class="my-card my-kosong">
            <span class="material-symbols-rounded" style="font-size:40px;color:var(--my-primary)" aria-hidden="true">event_busy</span>
            <p class="mb-3">Belum ada jadwal untuk kelas {{ auth()->user()->kelas?->nama }} angkatan {{ auth()->user()->angkatan }} di salinan jadwal.</p>
            <a href="{{ route('jadwal.index') }}" class="my-btn my-btn-tonal">Lihat Jadwal Lab</a>
        </div>
    @else
        <details class="my-sheet-detail my-filter-card my-card" @if ($filterLab) open @endif>
            <summary class="my-chip">
                <span class="material-symbols-rounded" aria-hidden="true">filter_list</span> Filter slot
                @if ($filterLab)
                    <span class="material-symbols-rounded" aria-hidden="true">check_circle</span>
                @endif
            </summary>
            <div class="my-sheet-body">
                <div class="my-sheet-head">
                    <h2 class="my-sheet-title">Filter Slot Kosong</h2>
                    <button type="button" class="my-chip my-chip-sm my-sheet-close" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
                </div>
                <form method="GET" action="{{ route('pindah-jadwal.create') }}" class="my-stack" style="gap:12px">
                    <div>
                        <label for="lab_id" class="my-label">Laboratorium</label>
                        <select name="lab_id" id="lab_id" class="my-select">
                            <option value="">Semua lab</option>
                            @foreach ($labs as $l)
                                <option value="{{ $l->id }}" @selected($filterLab == $l->id)>{{ $l->nama_lab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" name="hari" value="{{ $filterHari }}">
                    <button type="submit" class="my-btn my-btn-primary">Terapkan Filter</button>
                </form>
            </div>
        </details>

        <form action="{{ route('pindah-jadwal.store') }}" method="POST" class="my-card my-stack">
            @csrf

            <div>
                <label for="jadwal_asal_id" class="my-label">1. Jadwal kelas Anda</label>
                <select name="jadwal_asal_id" id="jadwal_asal_id" class="my-select @error('jadwal_asal_id') is-invalid @enderror" required>
                    @foreach ($jadwals as $j)
                        <option value="{{ $j->id }}" @selected(old('jadwal_asal_id') == $j->id)>
                            {{ $j->mata_kuliah }} · {{ $j->hari }}, {{ $j->jam_label }} · {{ $j->lab->nama_lab }}
                        </option>
                    @endforeach
                </select>
                @error('jadwal_asal_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <p class="my-hint mb-0">Kelas yang sudah terjadwal cukup mengambil kunci; ajukan ini hanya bila jadwal kelas dipindah.</p>
            </div>

            <div>
                <span class="my-label d-block mb-2">2. Slot kosong</span>

                <div class="my-chip-row mb-2">
                    @foreach ($hariList as $h)
                        <a class="my-chip {{ $filterHari === $h ? 'active' : '' }}"
                           href="{{ route('pindah-jadwal.create', ['hari' => $h, 'lab_id' => $filterLab]) }}">{{ $h }}</a>
                    @endforeach
                </div>

                @if (empty($slots))
                    <div class="my-kosong my-kosong-sm">Tidak ada slot kosong untuk filter ini. Coba pilih hari atau lab lain.</div>
                @else
                    <div class="my-slot-grid" role="radiogroup" aria-label="Slot kosong">
                        @foreach ($slots as $s)
                            <label class="my-slot-chip">
                                <input type="radio" name="slot" value="{{ $s['lab_id'] }}|{{ $s['hari'] }}|{{ $s['jam_mulai'] }}|{{ $s['jam_selesai'] }}" required>
                                <span>
                                    <strong>{{ $s['lab'] }}</strong>
                                    <small>{{ $s['hari'] }}, {{ $s['jam_mulai'] }}–{{ $s['jam_selesai'] }}</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('slot') <div class="my-error">{{ $message }}</div> @enderror
                <p class="my-hint mb-0">Slot dihitung dari salinan jadwal CSV dan peminjaman yang sudah disetujui. Jam &amp; lab dipilih tanpa mengetik.</p>
            </div>

            <div>
                <label for="alasan" class="my-label">3. Alasan pindah jadwal</label>
                <textarea name="alasan" id="alasan" rows="3" required
                          class="my-input @error('alasan') is-invalid @enderror">{{ old('alasan') }}</textarea>
                @error('alasan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="my-form-actions">
                <button type="submit" class="my-btn my-btn-primary w-100 w-md-auto">Kirim Permintaan</button>
                <a href="{{ route('pindah-jadwal.index') }}" class="my-btn my-btn-tonal w-100 w-md-auto">Batal</a>
            </div>
        </form>
    @endif
</div>
@endsection
