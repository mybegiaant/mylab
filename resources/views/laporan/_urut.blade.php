@php
    $arah = request('sort') === $kolom && request('arah') === 'asc' ? 'desc' : 'asc';
    $ikon = request('sort') === $kolom
        ? (request('arah') === 'asc' ? 'arrow_upward' : 'arrow_downward')
        : 'swap_vert';
@endphp
<a class="my-link" href="{{ route('laporan.index', array_merge(request()->except('page'), ['sort' => $kolom, 'arah' => $arah])) }}">
    {{ $label }} <span class="material-symbols-rounded" aria-hidden="true">{{ $ikon }}</span>
</a>
