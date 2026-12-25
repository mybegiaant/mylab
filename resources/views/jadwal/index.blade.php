@extends('layouts.app')

@section('title', 'Jadwal Perkuliahan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <h3 class="mb-0">Jadwal Perkuliahan (Infojadwal)</h3>
    <a href="{{ $urlInfojadwal }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">Buka Infojadwal</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <iframe src="{{ $urlInfojadwal }}" title="Infojadwal UNG"
                style="width:100%;height:75vh;border:0;display:block"></iframe>
    </div>
</div>
@endsection
