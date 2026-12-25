@php
    $id = $id ?? 'tolak-' . $t->id;
    $rute = $rute ?? 'transaksi.status';
@endphp
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route($rute, $t) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="Ditolak">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Penolakan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Tolak pengajuan ini? Alasan penolakan wajib diisi agar peminjam mengetahui penyebabnya.</p>
                    <div>
                        <label for="alasan-{{ $id }}" class="form-label">Alasan penolakan</label>
                        <textarea name="alasan_penolakan" id="alasan-{{ $id }}" rows="3" required
                                  class="form-control @error('alasan_penolakan') is-invalid @enderror"
                                  placeholder="Contoh: Lab digunakan untuk praktikum lain">{{ old('alasan_penolakan') }}</textarea>
                        @error('alasan_penolakan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-tolak">Tolak Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>
