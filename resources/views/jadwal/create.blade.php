@extends('layouts.app')

@section('content')
<h3>Tambah Jadwal</h3>

<form action="{{ route('jadwal.store') }}" method="POST">
    @csrf
    @include('jadwal._form')
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection