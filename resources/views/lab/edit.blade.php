@extends('layouts.app')

@section('content')
<h3>Ubah Lab</h3>

<form action="{{ route('lab.update', $lab) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="nama_lab" class="form-label">Nama Lab</label>
        <input type="text" name="nama_lab" id="nama_lab"
               class="form-control @error('nama_lab') is-invalid @enderror"
               value="{{ old('nama_lab', $lab->nama_lab) }}">
        @error('nama_lab')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">Perbarui</button>
    <a href="{{ route('lab.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection