@php $lab ??= null; @endphp

<div class="mb-3">
    <label for="nama_lab" class="form-label">Nama Lab</label>
    <input type="text" name="nama_lab" id="nama_lab"
           class="form-control @error('nama_lab') is-invalid @enderror"
           value="{{ old('nama_lab', $lab?->nama_lab) }}">
    @error('nama_lab') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>