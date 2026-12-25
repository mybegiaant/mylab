<div>
    <h2 class="mb-3" style="font-size:20px">Peminjaman Disetujui (Jadwal Terpakai)</h2>
    @if ($disetujuiGlobal->isEmpty())
        <div class="my-kosong">
            <p class="mb-0">Belum ada peminjaman yang disetujui.</p>
        </div>
    @else
        <div class="my-card my-table-desktop" style="padding:0;overflow:hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Lab</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Peminjam</th>
                            <th class="pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($disetujuiGlobal as $t)
                            <tr>
                                <td class="ps-4">{{ $t->lab->nama_lab }}</td>
                                <td>{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td>{{ $t->jam_label }}</td>
                                <td>{{ $t->user->name ?? $t->user->email }}</td>
                                <td class="pe-4">@include('transaksi._status', ['status' => $t->status])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="my-mobile-list">
            @foreach ($disetujuiGlobal as $t)
                <div class="my-card" style="margin-bottom:0">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        @include('transaksi._status', ['status' => $t->status])
                        <span class="my-muted">{{ $t->tanggal_pinjam->format('d/m/Y') }}</span>
                    </div>
                    <div class="fw-semibold fs-5">{{ $t->lab->nama_lab }}</div>
                    <div class="my-muted">{{ $t->jam_label }}</div>
                    <div class="my-muted">{{ $t->user->name ?? $t->user->email }}</div>
                </div>
            @endforeach
        </div>
    @endif
</div>
