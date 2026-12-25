@extends('layouts.app')

@section('title', 'Jadwal Lab')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Jadwal Lab</h3>
        <div class="small text-muted">Salinan jadwal dari infojadwal (SIAKAD). Slot terjadwal otomatis dianggap terpakai.</div>
    </div>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
    @endif
</div>

<form method="GET" action="{{ route('jadwal.index') }}" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
               placeholder="Cari mata kuliah, dosen, atau lab...">
    </div>
    <div class="col-md-2">
        <select name="lab_id" class="form-select">
            <option value="">Semua lab</option>
            @foreach ($labs as $l)
                <option value="{{ $l->id }}" @selected(request('lab_id') == $l->id)>{{ $l->nama_lab }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="hari" class="form-select">
            <option value="">Semua hari</option>
            @foreach ($hariList as $h)
                <option value="{{ $h }}" @selected(request('hari') == $h)>{{ $h }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="kelas_id" class="form-select">
            <option value="">Semua kelas</option>
            @foreach ($kelas as $k)
                <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto d-flex gap-1">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

@forelse ($jadwals as $j)
    @if ($loop->first)
        <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Kelas / Angkatan</th>
                    <th>Lab</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th>Jenis</th>
                    @if (auth()->user()->isAdmin()) <th style="width:160px">Aksi</th> @endif
                </tr>
            </thead>
            <tbody>
    @endif
                <tr>
                    <td>{{ $jadwals->firstItem() + $loop->index }}</td>
                    <td>{{ $j->hari }}</td>
                    <td>{{ $j->jam_label }}</td>
                    <td>{{ $j->kelas->label }} · {{ $j->angkatan }}</td>
                    <td>{{ $j->lab->nama_lab }}</td>
                    <td>{{ $j->mata_kuliah }}</td>
                    <td>{{ $j->dosen ?? '-' }}</td>
                    <td>{{ $j->jenis }}</td>
                    @if (auth()->user()->isAdmin())
                        <td class="d-flex gap-1">
                            <a href="{{ route('jadwal.edit', $j) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('jadwal.destroy', $j) }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
    @if ($loop->last)
            </tbody>
        </table>
        </div>
        {{ $jadwals->links() }}
    @endif
@empty
    <div class="kosong">
        <p class="mb-2">Tidak ada jadwal lab yang cocok dengan filter ini.</p>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
        @else
            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">Kembali ke Dashboard</a>
        @endif
    </div>
@endforelse
@endsection
