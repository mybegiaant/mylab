@php $pengguna ??= null; @endphp

<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $pengguna?->name) }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" id="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $pengguna?->email) }}">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label">
        Password {{ $pengguna ? '(kosongkan jika tidak diubah)' : '' }}
    </label>
    <input type="password" name="password" id="password"
           class="form-control @error('password') is-invalid @enderror">
    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="role" class="form-label">Role</label>
    <select name="role" id="role" class="form-select @error('role') is-invalid @enderror">
        @foreach (['admin', 'user'] as $r)
            <option value="{{ $r }}" @selected(old('role', $pengguna?->role ?? 'user') == $r)>{{ ucfirst($r) }}</option>
        @endforeach
    </select>
    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="kelas_id" class="form-label">Kelas</label>
    <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror">
        <option value="">-- Tanpa kelas --</option>
        @foreach ($kelas as $k)
            <option value="{{ $k->id }}" @selected(old('kelas_id', $pengguna?->kelas_id) == $k->id)>
                {{ $k->nama }} - {{ $k->prodi }}
            </option>
        @endforeach
    </select>
    @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>