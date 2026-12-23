@php
    $warna = match ($status) {
        'Disetujui' => 'primary',
        'Ditolak'   => 'dark',
        default     => 'secondary',
    };
@endphp
<span class="badge text-bg-{{ $warna }}">{{ $status }}</span>
