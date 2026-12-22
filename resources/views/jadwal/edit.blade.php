@extends('layouts.app')

@section('content')
<h3>Ubah Jadwal</h3>

<form action="{{ route('jadwal.update', $jadwal) }}" method="POST">
    @csrf
    @method('PUT')
    @include('jadwal._form')
    <button type="submit" class="btn btn-primary">Perbarui</button>
    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection