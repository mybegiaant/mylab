@extends('layouts.app')

@section('title', 'Ajukan Pindah Jadwal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Ajukan Pindah Jadwal</h3>
    <a href="{{ route('pindah-jadwal.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        @if ($jadwals->isEmpty())
            <div class="kosong">
                <p>Belum ada jadwal untuk kelas dan angkatan Anda di salinan infojadwal.</p>
                <a href="{{ route('jadwal.index') }}" class="btn btn-outline-primary">Lihat Jadwal Lab</a>
            </div>
        @else
            <form action="{{ route('pindah-jadwal.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="jadwal_asal_id" class="form-label">Jadwal Asal (Kelas Anda)</label>
                    <select name="jadwal_asal_id" id="jadwal_asal_id" class="form-select @error('jadwal_asal_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Jadwal --</option>
                        @foreach ($jadwals as $j)
                            <option value="{{ $j->id }}" @selected(old('jadwal_asal_id') == $j->id)>
                                {{ $j->mata_kuliah }} · {{ $j->hari }}, {{ $j->jam_label }} · {{ $j->lab->nama_lab }}
                            </option>
                        @endforeach
                    </select>
                    @error('jadwal_asal_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">Hanya jadwal kelas {{ auth()->user()->kelas?->nama }} angkatan {{ auth()->user()->angkatan }} yang tersedia.</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="hari_tujuan" class="form-label">Hari Tujuan</label>
                        <select name="hari_tujuan" id="hari_tujuan" class="form-select @error('hari_tujuan') is-invalid @enderror" required>
                            <option value="">-- Pilih Hari --</option>
                            @foreach ($hariList as $h)
                                <option value="{{ $h }}" @selected(old('hari_tujuan') == $h)>{{ $h }}</option>
                            @endforeach
                        </select>
                        @error('hari_tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="lab_tujuan_id" class="form-label">Lab Tujuan</label>
                        <select name="lab_tujuan_id" id="lab_tujuan_id" class="form-select @error('lab_tujuan_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Lab --</option>
                            @foreach ($labs as $l)
                                <option value="{{ $l->id }}" @selected(old('lab_tujuan_id') == $l->id)>{{ $l->nama_lab }}</option>
                            @endforeach
                        </select>
                        @error('lab_tujuan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="jam_mulai_tujuan" class="form-label">Jam Mulai Tujuan</label>
                        <input type="time" name="jam_mulai_tujuan" id="jam_mulai_tujuan"
                               class="form-control @error('jam_mulai_tujuan') is-invalid @enderror"
                               value="{{ old('jam_mulai_tujuan') }}" required>
                        @error('jam_mulai_tujuan') <div class="invalid-feedback pesan-bentrok">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="jam_selesai_tujuan" class="form-label">Jam Selesai Tujuan</label>
                        <input type="time" name="jam_selesai_tujuan" id="jam_selesai_tujuan"
                               class="form-control @error('jam_selesai_tujuan') is-invalid @enderror"
                               value="{{ old('jam_selesai_tujuan') }}" required>
                        @error('jam_selesai_tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alasan" class="form-label">Alasan Pindah Jadwal</label>
                    <textarea name="alasan" id="alasan" rows="3" required
                              class="form-control @error('alasan') is-invalid @enderror">{{ old('alasan') }}</textarea>
                    @error('alasan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Kirim Permintaan</button>
                <a href="{{ route('pindah-jadwal.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        @endif
    </div>
</div>
@endsection
