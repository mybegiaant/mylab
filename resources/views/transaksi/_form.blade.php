@php
    $t ??= null;
    $jamTerpilih = old('jam_mulai', $t?->jam_mulai_label ?? '08:00');
    $durasiTerpilih = old('durasi_menit', $t?->durasi_menit ?? 60);
    $tanggalTerpilih = old('tanggal_pinjam', $t?->tanggal_pinjam?->format('Y-m-d') ?? '');
@endphp

<div class="my-stack">
    <div>
        <label for="lab_id" class="my-label">Laboratorium</label>
        <select name="lab_id" id="lab_id" class="my-select @error('lab_id') is-invalid @enderror" required>
            <option value="">-- Pilih Lab --</option>
            @foreach ($labs as $l)
                <option value="{{ $l->id }}" @selected(old('lab_id', $t?->lab_id) == $l->id)>{{ $l->labelRuangan() }}</option>
            @endforeach
        </select>
        @error('lab_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="tanggal_pinjam" class="my-label">Tanggal</label>
        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" min="{{ now()->toDateString() }}"
               class="my-input @error('tanggal_pinjam') is-invalid @enderror"
               value="{{ $tanggalTerpilih }}" required>
        @error('tanggal_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="my-chip-row mt-2">
            <button type="button" class="my-chip my-chip-sm" data-tanggal="{{ now()->toDateString() }}">Hari ini</button>
            <button type="button" class="my-chip my-chip-sm" data-tanggal="{{ now()->addDay()->toDateString() }}">Besok</button>
            <button type="button" class="my-chip my-chip-sm" data-tanggal="{{ now()->addDays(2)->toDateString() }}">Lusa</button>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label for="jam_mulai" class="my-label">Jam Mulai (24 jam)</label>
            <input type="text" name="jam_mulai" id="jam_mulai"
                   class="my-input @error('jam_mulai') is-invalid @enderror"
                   value="{{ $jamTerpilih }}" placeholder="13:30" maxlength="5"
                   inputmode="numeric" required>
            <div class="invalid-feedback pesan-bentrok" id="jam_mulai_client_error" @error('jam_mulai') style="display:block" @enderror>
                @error('jam_mulai') {{ $message }} @enderror
            </div>
            <p class="my-hint mb-0">Format 24 jam (HH:MM), contoh 13:30.</p>
        </div>

        <div class="col-12 col-md-6">
            <label for="durasi_menit" class="my-label">Durasi (menit)</label>
            <input type="number" name="durasi_menit" id="durasi_menit"
                   class="my-input @error('durasi_menit') is-invalid @enderror"
                   value="{{ $durasiTerpilih }}" min="15" max="720" step="1"
                   placeholder="60" required>
            <div class="invalid-feedback" id="durasi_client_error" @error('durasi_menit') style="display:block" @enderror>
                @error('durasi_menit') {{ $message }} @enderror
            </div>
            <p class="my-hint mb-0">Minimal 15 menit, maksimal 720 menit. Jam selesai: <strong id="jam_selesai_preview">-</strong></p>
        </div>
    </div>

    <div>
        <label for="keperluan" class="my-label">Keperluan (deskripsi)</label>
        <textarea name="keperluan" id="keperluan" rows="3"
                  class="my-input @error('keperluan') is-invalid @enderror"
                  placeholder="Jelaskan kegiatan yang akan dilakukan di lab..." required>{{ old('keperluan', $t?->keperluan) }}</textarea>
        @error('keperluan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

@push('scripts')
<script>
(function () {
    const form = document.getElementById('tanggal_pinjam')?.closest('form');
    const tanggal = document.getElementById('tanggal_pinjam');
    const jamMulai = document.getElementById('jam_mulai');
    const durasi = document.getElementById('durasi_menit');
    const preview = document.getElementById('jam_selesai_preview');
    const jamErr = document.getElementById('jam_mulai_client_error');
    const durasiErr = document.getElementById('durasi_client_error');
    const polaJam = /^([01]\d|2[0-3]):[0-5]\d$/;

    if (form) {
        form.querySelectorAll('[data-tanggal]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                tanggal.value = btn.dataset.tanggal;
            });
        });
    }

    function validasiJam() {
        const val = (jamMulai?.value || '').trim();
        if (!val) {
            jamMulai.classList.add('is-invalid');
            jamErr.textContent = 'Jam mulai wajib diisi.';
            jamErr.style.display = 'block';
            return false;
        }
        if (!polaJam.test(val)) {
            jamMulai.classList.add('is-invalid');
            jamErr.textContent = 'Format jam mulai salah. Gunakan format 24 jam, contoh 13:30.';
            jamErr.style.display = 'block';
            return false;
        }
        jamMulai.classList.remove('is-invalid');
        jamErr.textContent = '';
        jamErr.style.display = '';
        return true;
    }

    function validasiDurasi() {
        const val = Number(durasi?.value);
        if (!durasi?.value || !Number.isInteger(val) || val < 15 || val > 720) {
            durasi.classList.add('is-invalid');
            durasiErr.textContent = 'Durasi harus berupa angka antara 15 sampai 720 menit.';
            durasiErr.style.display = 'block';
            return false;
        }
        durasi.classList.remove('is-invalid');
        durasiErr.textContent = '';
        durasiErr.style.display = '';
        return true;
    }

    function hitung() {
        if (!preview) return;
        const jamOk = polaJam.test((jamMulai?.value || '').trim());
        const durasiVal = Number(durasi?.value);
        const durasiOk = Number.isInteger(durasiVal) && durasiVal >= 15 && durasiVal <= 720;
        if (!jamOk || !durasiOk) {
            preview.textContent = '-';
            return;
        }
        const [h, m] = jamMulai.value.trim().split(':').map(Number);
        const total = h * 60 + m + durasiVal;
        const selesai = String(Math.floor((total % 1440) / 60)).padStart(2, '0') + ':' + String(total % 60).padStart(2, '0');
        preview.textContent = selesai + (total >= 1440 ? ' (hari berikutnya)' : '');
    }

    jamMulai?.addEventListener('input', function () {
        if (polaJam.test(jamMulai.value.trim())) {
            jamMulai.classList.remove('is-invalid');
            jamErr.textContent = '';
            jamErr.style.display = '';
        }
        hitung();
    });
    jamMulai?.addEventListener('blur', validasiJam);

    durasi?.addEventListener('input', function () {
        const val = Number(durasi.value);
        if (Number.isInteger(val) && val >= 15 && val <= 720) {
            durasi.classList.remove('is-invalid');
            durasiErr.textContent = '';
            durasiErr.style.display = '';
        }
        hitung();
    });
    durasi?.addEventListener('blur', validasiDurasi);

    hitung();
})();
</script>
@endpush
