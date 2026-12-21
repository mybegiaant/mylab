@extends('layouts.app')

@section('content')
<h3>Tambah Lab</h3>

<form action="{{ route('lab.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="nama_lab" class="form-label">Nama Lab</label>
        <input type="text" name="nama_lab" id="nama_lab"
               class="form-control @error('nama_lab') is-invalid @enderror"
               value="{{ old('nama_lab') }}">
        @error('nama_lab')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('lab.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection