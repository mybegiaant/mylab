@php
    $warna = match ($status) {
        'Disetujui' => 'success',
        'Ditolak'   => 'danger',
        'Selesai'   => 'secondary',
        default     => 'warning',
    };
@endphp
<span class="badge text-bg-{{ $warna }}">{{ $status }}</span>