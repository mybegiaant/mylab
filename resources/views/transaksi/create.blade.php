@extends('layouts.app')

@section('content')
<h3>Ajukan Peminjaman Lab</h3>

<form action="{{ route('transaksi.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="lab_id" class="form-label">Laboratorium</label>
        <select name="lab_id" id="lab_id" class="form-select @error('lab_id') is-invalid @enderror">
            <option value="">-- Pilih Lab --</option>
            @foreach ($labs as $l)
                <option value="{{ $l->id }}" @selected(old('lab_id') == $l->id)>{{ $l->nama_lab }}</option>
            @endforeach
        </select>
        @error('lab_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="tanggal_pinjam" class="form-label">Tanggal dan Jam Mulai</label>
        <input type="datetime-local" name="tanggal_pinjam" id="tanggal_pinjam"
               class="form-control @error('tanggal_pinjam') is-invalid @enderror"
               value="{{ old('tanggal_pinjam') }}">
        @error('tanggal_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Durasi Pinjam</label>
        <div class="row g-2">
            <div class="col-6 col-md-3">
                <div class="input-group">
                    <input type="number" name="durasi_jam" min="0" max="12"
                           class="form-control @error('durasi_jam') is-invalid @enderror"
                           value="{{ old('durasi_jam', 1) }}">
                    <span class="input-group-text">jam</span>
                    @error('durasi_jam') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="input-group">
                    <input type="number" name="durasi_menit" min="0" max="59"
                           class="form-control @error('durasi_menit') is-invalid @enderror"
                           value="{{ old('durasi_menit', 0) }}">
                    <span class="input-group-text">menit</span>
                    @error('durasi_menit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="form-text">Contoh: 1 jam 30 menit. Minimal 15 menit.</div>
    </div>

    <div class="mb-3">
        <label for="keperluan" class="form-label">Keperluan</label>
        <textarea name="keperluan" id="keperluan" rows="3"
                  class="form-control @error('keperluan') is-invalid @enderror">{{ old('keperluan') }}</textarea>
        @error('keperluan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection