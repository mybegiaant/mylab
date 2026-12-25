@php $jadwal ??= null; @endphp

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="kelas_id" class="form-label">Kelas</label>
        <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kelas --</option>
            @foreach ($kelas as $k)
                <option value="{{ $k->id }}" @selected(old('kelas_id', $jadwal?->kelas_id) == $k->id)>{{ $k->nama }} - {{ $k->prodi }}</option>
            @endforeach
        </select>
        @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label for="angkatan" class="form-label">Angkatan</label>
        <select name="angkatan" id="angkatan" class="form-select @error('angkatan') is-invalid @enderror" required>
            <option value="">-- Pilih --</option>
            @foreach ($angkatan as $a)
                <option value="{{ $a }}" @selected(old('angkatan', $jadwal?->angkatan) == $a)>{{ $a }}</option>
            @endforeach
        </select>
        @error('angkatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label for="jenis" class="form-label">Jenis</label>
        <select name="jenis" id="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
            @foreach ($jenisList as $jns)
                <option value="{{ $jns }}" @selected(old('jenis', $jadwal?->jenis ?? 'Kuliah') == $jns)>{{ $jns }}</option>
            @endforeach
        </select>
        @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="lab_id" class="form-label">Laboratorium</label>
        <select name="lab_id" id="lab_id" class="form-select @error('lab_id') is-invalid @enderror" required>
            <option value="">-- Pilih Lab --</option>
            @foreach ($labs as $l)
                <option value="{{ $l->id }}" @selected(old('lab_id', $jadwal?->lab_id) == $l->id)>{{ $l->nama_lab }}</option>
            @endforeach
        </select>
        @error('lab_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label for="hari" class="form-label">Hari</label>
        <select name="hari" id="hari" class="form-select @error('hari') is-invalid @enderror" required>
            <option value="">-- Pilih Hari --</option>
            @foreach ($hariList as $h)
                <option value="{{ $h }}" @selected(old('hari', $jadwal?->hari) == $h)>{{ $h }}</option>
            @endforeach
        </select>
        @error('hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="jam_mulai" class="form-label">Jam Mulai</label>
        <input type="time" name="jam_mulai" id="jam_mulai"
               class="form-control @error('jam_mulai') is-invalid @enderror"
               value="{{ old('jam_mulai', $jadwal ? substr($jadwal->jam_mulai, 0, 5) : '') }}" required>
        @error('jam_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="jam_selesai" class="form-label">Jam Selesai</label>
        <input type="time" name="jam_selesai" id="jam_selesai"
               class="form-control @error('jam_selesai') is-invalid @enderror"
               value="{{ old('jam_selesai', $jadwal ? substr($jadwal->jam_selesai, 0, 5) : '') }}" required>
        @error('jam_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="mata_kuliah" class="form-label">Mata Kuliah</label>
        <input type="text" name="mata_kuliah" id="mata_kuliah"
               class="form-control @error('mata_kuliah') is-invalid @enderror"
               value="{{ old('mata_kuliah', $jadwal?->mata_kuliah) }}" required>
        @error('mata_kuliah') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="dosen" class="form-label">Dosen</label>
        <input type="text" name="dosen" id="dosen"
               class="form-control @error('dosen') is-invalid @enderror"
               value="{{ old('dosen', $jadwal?->dosen) }}">
        @error('dosen') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
