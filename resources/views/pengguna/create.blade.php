@extends('layouts.app')

@section('content')
<h3>Tambah Pengguna</h3>

<form action="{{ route('pengguna.store') }}" method="POST">
    @csrf
    @include('pengguna._form')
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection