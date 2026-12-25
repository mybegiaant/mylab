<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h2 { margin: 0 0 4px; }
        h4 { margin: 14px 0 4px; }
        .info { color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 4px; text-align: left; vertical-align: top; }
        th { background: #e9ecef; }
    </style>
</head>
<body>
    <h2>Laporan Peminjaman Laboratorium</h2>
    <div class="info">Periode: {{ $periode }} | Dibuat: {{ $dibuat->format('d/m/Y H:i') }} | Total: {{ $total }} peminjaman</div>

    <h4>Rekap status</h4>
    <table style="width: 40%">
        @foreach ($rekapStatus as $s => $n)
            <tr><td>{{ $s }}</td><td>{{ $n }}</td></tr>
        @endforeach
    </table>

    <h4>Rekap per laboratorium</h4>
    <table style="width: 40%">
        @foreach ($rekapLab as $nama => $n)
            <tr><td>{{ $nama }}</td><td>{{ $n }}</td></tr>
        @endforeach
    </table>

    <h4>Rincian</h4>
    <table>
        <thead>
            <tr>
                <th>No</th><th>Tanggal</th><th>Jam</th><th>Durasi</th><th>Peminjam</th><th>Kelas</th>
                <th>Lab</th><th>Keperluan</th><th>Status</th><th>Diproses oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksis as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $t->jam_label }}</td>
                    <td>{{ $t->durasi_label }}</td>
                    <td>{{ $t->user->name ?? $t->user->email }}</td>
                    <td>{{ $t->user->kelas?->label ?? '-' }}</td>
                    <td>{{ $t->lab->nama_lab }}</td>
                    <td>{{ $t->keperluan }}</td>
                    <td>{{ $t->status }}</td>
                    <td>{{ $t->pemroses?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="10" style="text-align: center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
