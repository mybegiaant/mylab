@php
    $id = $id ?? 'tolak-' . $t->id;
    $rute = $rute ?? 'transaksi.status';
@endphp
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border:0;border-radius:24px;background:var(--my-card)">
            <form action="{{ route($rute, $t) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="Ditolak">
                <div class="modal-header" style="border:0;padding:20px 24px 0">
                    <h5 class="modal-title">Konfirmasi Penolakan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" style="padding:16px 24px">
                    <p class="my-muted mb-3">Tolak pengajuan ini? Alasan penolakan wajib diisi agar peminjam mengetahui penyebabnya.</p>
                    <div>
                        <label for="alasan-{{ $id }}" class="my-label">Alasan penolakan</label>
                        <textarea name="alasan_penolakan" id="alasan-{{ $id }}" rows="3" required
                                  class="my-input @error('alasan_penolakan') is-invalid @enderror"
                                  placeholder="Contoh: Lab digunakan untuk praktikum lain">{{ old('alasan_penolakan') }}</textarea>
                        @error('alasan_penolakan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer" style="border:0;padding:0 24px 20px;gap:8px">
                    <button type="button" class="my-btn my-btn-tonal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="my-btn my-btn-danger">Tolak Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>
