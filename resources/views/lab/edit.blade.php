@extends('layouts.app')

@section('content')
<h3>Ubah Lab</h3>

<form action="{{ route('lab.update', $lab) }}" method="POST">
    @csrf
    @method('PUT')
    @include('lab._form')
    <button type="submit" class="btn btn-primary">Perbarui</button>
    <a href="{{ route('lab.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection