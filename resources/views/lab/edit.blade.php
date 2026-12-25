@extends('layouts.app')

@section('title', 'Ubah Lab')

@section('content')
<div class="my-stack">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div>
            <span class="my-accent-line mb-2"></span>
            <h1 class="my-page-title mb-0">Ubah Lab</h1>
        </div>
        <a href="{{ route('lab.index') }}" class="my-link">
            <span class="material-symbols-rounded" aria-hidden="true">arrow_back</span> Kembali
        </a>
    </div>
    <div class="my-card">
        <form action="{{ route('lab.update', $lab) }}" method="POST" class="my-stack">
            @csrf
            @method('PUT')
            @include('lab._form')
            <div class="my-form-actions">
                <button type="submit" class="my-btn my-btn-primary">Perbarui</button>
                <a href="{{ route('lab.index') }}" class="my-btn my-btn-tonal">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
