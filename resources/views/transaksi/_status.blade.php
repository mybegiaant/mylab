@php
    $kelas = [
        'Menunggu'  => ['status-Menunggu', 'schedule'],
        'Disetujui' => ['status-Disetujui', 'check_circle'],
        'Ditolak'   => ['status-Ditolak', 'cancel'],
        'Selesai'   => ['status-Selesai', 'task_alt'],
    ];
    [$warna, $ikon] = $kelas[$status] ?? ['status-Menunggu', 'schedule'];
@endphp
<span class="status-badge {{ $warna }}">
    <span class="material-symbols-rounded" aria-hidden="true">{{ $ikon }}</span> {{ $status }}
</span>
