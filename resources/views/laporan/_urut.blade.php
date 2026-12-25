@php
    $aktif = request('sort') === $kolom;
    $arahBaru = $aktif && request('arah') === 'asc' ? 'desc' : 'asc';
    $ikon = $aktif ? (request('arah') === 'asc' ? ' ▲' : ' ▼') : '';
@endphp
<a href="{{ request()->fullUrlWithQuery(['sort' => $kolom, 'arah' => $arahBaru, 'page' => null]) }}"
   class="text-decoration-none text-reset">{{ $label }}{{ $ikon }}</a>
