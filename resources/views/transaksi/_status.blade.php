@php
    $warna = match ($status) {
        'Disetujui' => 'primary',
        'Ditolak'   => 'dark',
        'Selesai'   => 'secondary',
        default     => 'secondary',
    };
@endphp
<span class="badge text-bg-{{ $warna }}">{{ $status }}</span>