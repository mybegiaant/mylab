@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5">
        <div class="my-card my-stack" style="margin-top:24px">
            <div class="text-center">
                <span class="my-accent-line mb-3"></span>
                <h1 class="my-page-title mb-1">Masuk ke MyLab</h1>
                <p class="my-muted mb-0">Sistem Peminjaman Lab Komputer</p>
            </div>
            <form action="{{ route('login.proses') }}" method="POST" class="my-stack">
                @csrf
                <div>
                    <label for="email" class="my-label">Email</label>
                    <input type="email" name="email" id="email"
                           class="my-input @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" autofocus required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="password" class="my-label">Password</label>
                    <input type="password" name="password" id="password"
                           class="my-input @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <label class="my-chip my-choice" style="align-self:flex-start">
                    <input type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                    <span class="material-symbols-rounded" aria-hidden="true">verified_user</span>
                    Ingat saya
                </label>
                <button type="submit" class="my-btn my-btn-primary w-100">
                    <span class="material-symbols-rounded" aria-hidden="true">login</span> Masuk
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
