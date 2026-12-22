@extends('layouts.app')

@section('content')
<h3>Ubah Pengguna</h3>

<form action="{{ route('pengguna.update', $pengguna) }}" method="POST">
    @csrf
    @method('PUT')
    @include('pengguna._form')
    <button type="submit" class="btn btn-primary">Perbarui</button>
    <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection