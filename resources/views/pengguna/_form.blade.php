@php $pengguna ??= null; @endphp

<div class="my-stack">
    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label for="name" class="my-label">Nama <span class="my-muted" style="font-weight:400">(wajib untuk admin &amp; mahasiswa; opsional untuk Dosen)</span></label>
            <input type="text" name="name" id="name"
                   class="my-input @error('name') is-invalid @enderror"
                   value="{{ old('name', $pengguna?->name) }}">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12 col-md-6">
            <label for="email" class="my-label">Email</label>
            <input type="email" name="email" id="email"
                   class="my-input @error('email') is-invalid @enderror"
                   value="{{ old('email', $pengguna?->email) }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label for="password" class="my-label">
                Password {{ $pengguna ? '(kosongkan jika tidak diubah)' : '' }}
            </label>
            <input type="password" name="password" id="password"
                   class="my-input @error('password') is-invalid @enderror" {{ $pengguna ? '' : 'required' }}>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12 col-md-6">
            <label for="role" class="my-label">Peran</label>
            <select name="role" id="role" class="my-select @error('role') is-invalid @enderror" required>
                @foreach ($peranList as $kode => $label)
                    <option value="{{ $kode }}" @selected(old('role', $pengguna?->role ?? 'mahasiswa') == $kode)>{{ $label }}</option>
                @endforeach
            </select>
            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if (! auth()->user()->bisaKelolaAdmin())
                <p class="my-hint mb-0">Hanya Kepala Lab yang dapat mengelola akun admin.</p>
            @endif
        </div>
    </div>

    <div class="row g-3" id="data-mahasiswa">
        <div class="col-12 col-md-6">
            <label for="kelas_id" class="my-label">Kelas <span class="my-muted" style="font-weight:400">(mahasiswa)</span></label>
            <select name="kelas_id" id="kelas_id" class="my-select @error('kelas_id') is-invalid @enderror">
                <option value="">-- Tanpa kelas --</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" @selected(old('kelas_id', $pengguna?->kelas_id) == $k->id)>{{ $k->nama }} - {{ $k->prodi }}</option>
                @endforeach
            </select>
            @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12 col-md-6">
            <label for="angkatan" class="my-label">Angkatan <span class="my-muted" style="font-weight:400">(mahasiswa)</span></label>
            <select name="angkatan" id="angkatan" class="my-select @error('angkatan') is-invalid @enderror">
                <option value="">-- Pilih --</option>
                @foreach ($angkatan as $a)
                    <option value="{{ $a }}" @selected(old('angkatan', $pengguna?->angkatan) == $a)>{{ $a }}</option>
                @endforeach
            </select>
            @error('angkatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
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
