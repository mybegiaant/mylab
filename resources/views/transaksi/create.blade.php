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
        <label for="tanggal_pinjam" class="form-label">Tanggal dan Jam Pinjam</label>
        <input type="datetime-local" name="tanggal_pinjam" id="tanggal_pinjam"
               class="form-control @error('tanggal_pinjam') is-invalid @enderror"
               value="{{ old('tanggal_pinjam') }}">
        @error('tanggal_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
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