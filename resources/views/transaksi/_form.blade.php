@php $t ??= null; @endphp

<div class="mb-3">
    <label for="lab_id" class="form-label">Laboratorium</label>
    <select name="lab_id" id="lab_id" class="form-select @error('lab_id') is-invalid @enderror" required>
        <option value="">-- Pilih Lab --</option>
        @foreach ($labs as $l)
            <option value="{{ $l->id }}" @selected(old('lab_id', $t?->lab_id) == $l->id)>{{ $l->nama_lab }}</option>
        @endforeach
    </select>
    @error('lab_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="tanggal_pinjam" class="form-label">Tanggal</label>
        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
               class="form-control @error('tanggal_pinjam') is-invalid @enderror"
               value="{{ old('tanggal_pinjam', $t?->tanggal_pinjam?->format('Y-m-d')) }}" required>
        @error('tanggal_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="jam_mulai" class="form-label">Jam Mulai</label>
        <input type="time" name="jam_mulai" id="jam_mulai"
               class="form-control @error('jam_mulai') is-invalid @enderror"
               value="{{ old('jam_mulai', $t?->jam_mulai_label ?? '08:00') }}" required>
        @error('jam_mulai') <div class="invalid-feedback pesan-bentrok">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Durasi Pinjam</label>
    <div class="row g-2">
        <div class="col-6 col-md-3">
            <div class="input-group">
                <input type="number" name="durasi_jam" id="durasi_jam" min="0" max="12"
                       class="form-control @error('durasi_jam') is-invalid @enderror"
                       value="{{ old('durasi_jam', $t ? intdiv((int) $t->durasi_menit, 60) : 1) }}">
                <span class="input-group-text">jam</span>
                @error('durasi_jam') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="input-group">
                <input type="number" name="durasi_menit" id="durasi_menit" min="0" max="59"
                       class="form-control @error('durasi_menit') is-invalid @enderror"
                       value="{{ old('durasi_menit', $t ? (int) $t->durasi_menit % 60 : 0) }}">
                <span class="input-group-text">menit</span>
                @error('durasi_menit') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
    <div class="form-text">Minimal 15 menit. Jam selesai: <strong id="jam_selesai_preview">-</strong></div>
</div>

<div class="mb-3">
    <label for="keperluan" class="form-label">Keperluan (deskripsi)</label>
    <textarea name="keperluan" id="keperluan" rows="3"
              class="form-control @error('keperluan') is-invalid @enderror"
              placeholder="Jelaskan kegiatan yang akan dilakukan di lab...">{{ old('keperluan', $t?->keperluan) }}</textarea>
    @error('keperluan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

@push('scripts')
<script>
(function () {
    const mulai = document.getElementById('jam_mulai');
    const jam = document.getElementById('durasi_jam');
    const menit = document.getElementById('durasi_menit');
    const preview = document.getElementById('jam_selesai_preview');
    if (!mulai || !preview) return;

    function hitung() {
        if (!mulai.value) { preview.textContent = '-'; return; }
        const [h, m] = mulai.value.split(':').map(Number);
        const total = h * 60 + m + (Number(jam.value || 0) * 60) + Number(menit.value || 0);
        const selesai = String(Math.floor((total % 1440) / 60)).padStart(2, '0') + ':' + String(total % 60).padStart(2, '0');
        preview.textContent = selesai + (total >= 1440 ? ' (hari berikutnya)' : '');
    }

    [mulai, jam, menit].forEach(el => el.addEventListener('input', hitung));
    hitung();
})();
</script>
@endpush
