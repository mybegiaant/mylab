@php $pengguna ??= null; @endphp

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nama <small class="text-muted">(wajib untuk Kepala Lab, Asisten Lab, Mahasiswa; opsional untuk Dosen)</small></label>
        <input type="text" name="name" id="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $pengguna?->name) }}">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $pengguna?->email) }}" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="password" class="form-label">
            Password {{ $pengguna ? '(kosongkan jika tidak diubah)' : '' }}
        </label>
        <input type="password" name="password" id="password"
               class="form-control @error('password') is-invalid @enderror" {{ $pengguna ? '' : 'required' }}>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="role" class="form-label">Peran</label>
        <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
            @foreach ($peranList as $kode => $label)
                <option value="{{ $kode }}" @selected(old('role', $pengguna?->role ?? 'mahasiswa') == $kode)>{{ $label }}</option>
            @endforeach
        </select>
        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if (! auth()->user()->bisaKelolaAdmin())
            <div class="form-text">Hanya Kepala Lab yang dapat mengelola akun admin.</div>
        @endif
    </div>
</div>

<div class="row g-3 mb-3" id="data-mahasiswa">
    <div class="col-md-6">
        <label for="kelas_id" class="form-label">Kelas <small class="text-muted">(mahasiswa)</small></label>
        <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror">
            <option value="">-- Tanpa kelas --</option>
            @foreach ($kelas as $k)
                <option value="{{ $k->id }}" @selected(old('kelas_id', $pengguna?->kelas_id) == $k->id)>{{ $k->nama }} - {{ $k->prodi }}</option>
            @endforeach
        </select>
        @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label for="angkatan" class="form-label">Angkatan <small class="text-muted">(mahasiswa)</small></label>
        <select name="angkatan" id="angkatan" class="form-select @error('angkatan') is-invalid @enderror">
            <option value="">-- Pilih --</option>
            @foreach ($angkatan as $a)
                <option value="{{ $a }}" @selected(old('angkatan', $pengguna?->angkatan) == $a)>{{ $a }}</option>
            @endforeach
        </select>
        @error('angkatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

@push('scripts')
<script>
(function () {
    const role = document.getElementById('role');
    const blok = document.getElementById('data-mahasiswa');
    const kelas = document.getElementById('kelas_id');
    const angkatan = document.getElementById('angkatan');
    if (!role || !blok) return;
    function atur() {
        const wajib = role.value === 'mahasiswa';
        blok.style.display = wajib ? '' : 'none';
        kelas.required = wajib;
        angkatan.required = wajib;
    }
    role.addEventListener('change', atur);
    atur();
})();
</script>
@endpush
