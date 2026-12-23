@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Detail Peminjaman #{{ $t->id }}</h3>
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">@include('transaksi._status', ['status' => $t->status])</dd>

            <dt class="col-sm-3">Peminjam</dt>
            <dd class="col-sm-9">{{ $t->user->name }} ({{ $t->user->email }})</dd>

            <dt class="col-sm-3">Kelas</dt>
            <dd class="col-sm-9">{{ $t->user->kelas?->label ?? '-' }}</dd>

            <dt class="col-sm-3">Laboratorium</dt>
            <dd class="col-sm-9">{{ $t->lab->nama_lab }}</dd>

            <dt class="col-sm-3">Waktu mulai</dt>
            <dd class="col-sm-9">{{ $t->tanggal_pinjam->format('d/m/Y H:i') }}</dd>

            <dt class="col-sm-3">Durasi</dt>
            <dd class="col-sm-9">{{ $t->durasi_label }}@if($t->selesai_pinjam) (selesai {{ $t->selesai_pinjam->format('H:i') }})@endif</dd>

            <dt class="col-sm-3">Keperluan</dt>
            <dd class="col-sm-9">{{ $t->keperluan }}</dd>

            <dt class="col-sm-3">Diproses oleh</dt>
            <dd class="col-sm-9">
                @if ($t->diproses_pada)
                    {{ $t->pemroses?->name ?? '(akun dihapus)' }}, {{ $t->diproses_pada->format('d/m/Y H:i') }}
                @else
                    Belum diproses
                @endif
            </dd>
        </dl>
    </div>
</div>

@php $bolehKelola = auth()->id() === $t->user_id || auth()->user()->isAdmin(); @endphp

@if ($bolehKelola)
    <div class="card">
        <div class="card-body">
            <h5 class="mb-3">Edit Peminjaman</h5>
            <form action="{{ route('transaksi.update', $t) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="lab_id" class="form-label">Laboratorium</label>
                    <select name="lab_id" id="lab_id" class="form-select @error('lab_id') is-invalid @enderror">
                        @foreach ($labs as $l)
                            <option value="{{ $l->id }}" @selected(old('lab_id', $t->lab_id) == $l->id)>{{ $l->nama_lab }}</option>
                        @endforeach
                    </select>
                    @error('lab_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="tanggal_pinjam" class="form-label">Tanggal dan Jam Mulai</label>
                    <input type="datetime-local" name="tanggal_pinjam" id="tanggal_pinjam"
                           class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                           value="{{ old('tanggal_pinjam', $t->tanggal_pinjam->format('Y-m-d\TH:i')) }}">
                    @error('tanggal_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Durasi Pinjam</label>
                    <div class="row g-2">
                        <div class="col-6 col-md-3">
                            <div class="input-group">
                                <input type="number" name="durasi_jam" min="0" max="12"
                                       class="form-control @error('durasi_jam') is-invalid @enderror"
                                       value="{{ old('durasi_jam', intdiv((int) $t->durasi_menit, 60)) }}">
                                <span class="input-group-text">jam</span>
                                @error('durasi_jam') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="input-group">
                                <input type="number" name="durasi_menit" min="0" max="59"
                                       class="form-control @error('durasi_menit') is-invalid @enderror"
                                       value="{{ old('durasi_menit', (int) $t->durasi_menit % 60) }}">
                                <span class="input-group-text">menit</span>
                                @error('durasi_menit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="keperluan" class="form-label">Keperluan</label>
                    <textarea name="keperluan" id="keperluan" rows="3"
                              class="form-control @error('keperluan') is-invalid @enderror">{{ old('keperluan', $t->keperluan) }}</textarea>
                    @error('keperluan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>

            <form action="{{ route('transaksi.destroy', $t) }}" method="POST" class="mt-2"
                  onsubmit="return confirm('Yakin hapus peminjaman ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Peminjaman</button>
            </form>
        </div>
    </div>
@endif
@endsection