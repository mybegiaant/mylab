@php
    $kelas = [
        'Menunggu'  => 'status-Menunggu',
        'Disetujui' => 'status-Disetujui',
        'Ditolak'   => 'status-Ditolak',
        'Selesai'   => 'status-Selesai',
    ];
@endphp
<span class="status-badge {{ $kelas[$status] ?? 'status-Menunggu' }}">{{ $status }}</span>
