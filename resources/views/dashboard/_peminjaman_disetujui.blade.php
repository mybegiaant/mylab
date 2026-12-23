<div class="card mb-4">
    <div class="card-body">
        <h6 class="mb-3">Peminjaman disetujui (jadwal terpakai)</h6>
        <table class="table table-sm table-bordered mb-0">
            <thead>
                <tr>
                    <th>Lab</th>
                    <th>Peminjam</th>
                    <th>Mulai</th>
                    <th>Durasi</th>
                    <th>Selesai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($disetujuiGlobal as $t)
                    <tr>
                        <td>{{ $t->lab->nama_lab }}</td>
                        <td>{{ $t->user->name }}</td>
                        <td>{{ $t->tanggal_pinjam->format('d/m/Y H:i') }}</td>
                        <td>{{ $t->durasi_label }}</td>
                        <td>{{ $t->selesai_pinjam?->format('H:i') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada peminjaman yang disetujui.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>