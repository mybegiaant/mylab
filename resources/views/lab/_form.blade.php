@php $lab ??= null; @endphp

<div class="my-stack">
    <div>
        <label for="nama_lab" class="my-label">Nama Lab</label>
        <input type="text" name="nama_lab" id="nama_lab"
               class="my-input @error('nama_lab') is-invalid @enderror"
               value="{{ old('nama_lab', $lab?->nama_lab) }}" required>
        @error('nama_lab') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label for="lokasi" class="my-label">Lokasi</label>
            <input type="text" name="lokasi" id="lokasi"
                   class="my-input @error('lokasi') is-invalid @enderror"
                   value="{{ old('lokasi', $lab?->lokasi) }}" placeholder="Contoh: Gedung A Lt. 1">
            @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-6 col-md-3">
            <label for="kapasitas" class="my-label">Kapasitas</label>
            <input type="number" name="kapasitas" id="kapasitas" min="1" max="500" inputmode="numeric"
                   class="my-input @error('kapasitas') is-invalid @enderror"
                   value="{{ old('kapasitas', $lab?->kapasitas) }}">
            @error('kapasitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-6 col-md-3">
            <label for="status" class="my-label">Status</label>
            <select name="status" id="status" class="my-select @error('status') is-invalid @enderror" required>
                @foreach ($statusList as $kode => $label)
                    <option value="{{ $kode }}" @selected(old('status', $lab?->status ?? 'aktif') == $kode)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>
