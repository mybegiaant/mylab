<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-3">Peminjaman Disetujui (Jadwal Terpakai)</h5>
        @if ($disetujuiGlobal->isEmpty())
            <div class="kosong">
                <p class="mb-0">Belum ada peminjaman yang disetujui.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Lab</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Peminjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($disetujuiGlobal as $t)
                            <tr>
                                <td>{{ $t->lab->nama_lab }}</td>
                                <td>{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td>{{ $t->jam_label }}</td>
                                <td>{{ $t->user->name ?? $t->user->email }}</td>
                                <td>@include('transaksi._status', ['status' => $t->status])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
