@extends('layouts.app')

@section('content')
<h3>Tambah Lab</h3>

<form action="{{ route('lab.store') }}" method="POST">
    @csrf
    @include('lab._form')
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('lab.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection