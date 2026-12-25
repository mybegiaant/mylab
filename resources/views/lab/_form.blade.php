@php $lab ??= null; @endphp

<div class="mb-3">
    <label for="nama_lab" class="form-label">Nama Lab</label>
    <input type="text" name="nama_lab" id="nama_lab"
           class="form-control @error('nama_lab') is-invalid @enderror"
           value="{{ old('nama_lab', $lab?->nama_lab) }}" required>
    @error('nama_lab') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="lokasi" class="form-label">Lokasi</label>
        <input type="text" name="lokasi" id="lokasi"
               class="form-control @error('lokasi') is-invalid @enderror"
               value="{{ old('lokasi', $lab?->lokasi) }}" placeholder="Contoh: Gedung A Lt. 1">
        @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label for="kapasitas" class="form-label">Kapasitas</label>
        <input type="number" name="kapasitas" id="kapasitas" min="1" max="500"
               class="form-control @error('kapasitas') is-invalid @enderror"
               value="{{ old('kapasitas', $lab?->kapasitas) }}">
        @error('kapasitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach ($statusList as $kode => $label)
                <option value="{{ $kode }}" @selected(old('status', $lab?->status ?? 'aktif') == $kode)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
