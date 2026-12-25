<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MyLab — Sistem Peminjaman Lab Komputer')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/mylab.css') }}" rel="stylesheet">
</head>
<body>
@php
    $user = auth()->user();
    $admin = $user?->isAdmin() ?? false;
    $mahasiswa = $user?->isMahasiswa() ?? false;

    $menu = $admin
        ? [
            ['label' => 'Beranda', 'icon' => 'home', 'route' => 'dashboard', 'match' => ['dashboard']],
            ['label' => 'Pengajuan', 'icon' => 'assignment_turned_in', 'route' => 'transaksi.index', 'match' => ['transaksi.*', 'pindah-jadwal.*']],
            ['label' => 'Jadwal', 'icon' => 'calendar_month', 'route' => 'jadwal.index', 'match' => ['jadwal.*']],
            ['label' => 'Data', 'icon' => 'database', 'route' => 'pengguna.index', 'match' => ['pengguna.*', 'lab.*']],
            ['label' => 'Laporan', 'icon' => 'bar_chart', 'route' => 'laporan.index', 'match' => ['laporan.*']],
            ['label' => 'Akun', 'icon' => 'person', 'route' => 'akun', 'match' => ['akun']],
        ]
        : [
            ['label' => 'Beranda', 'icon' => 'home', 'route' => 'dashboard', 'match' => ['dashboard']],
            ['label' => 'Jadwal', 'icon' => 'calendar_month', 'route' => 'jadwal.index', 'match' => ['jadwal.*']],
            ['label' => 'Ajukan', 'icon' => 'add', 'route' => 'transaksi.create', 'match' => ['transaksi.create', 'transaksi.store']],
            ...($mahasiswa ? [['label' => 'Pindah', 'icon' => 'swap_horiz', 'route' => 'pindah-jadwal.index', 'match' => ['pindah-jadwal.*']]] : []),
            ['label' => 'Akun', 'icon' => 'person', 'route' => 'akun', 'match' => ['akun']],
        ];

    $tabs = $admin
        ? [
            ['label' => 'Beranda', 'icon' => 'home', 'route' => 'dashboard', 'match' => ['dashboard']],
            ['label' => 'Pengajuan', 'icon' => 'assignment_turned_in', 'route' => 'transaksi.index', 'match' => ['transaksi.*', 'pindah-jadwal.*']],
            ['label' => 'Jadwal', 'icon' => 'calendar_month', 'route' => 'jadwal.index', 'match' => ['jadwal.*']],
            ['label' => 'Data', 'icon' => 'database', 'route' => 'pengguna.index', 'match' => ['pengguna.*', 'lab.*']],
            ['label' => 'Akun', 'icon' => 'person', 'route' => 'akun', 'match' => ['akun']],
        ]
        : $menu;
@endphp

@auth
<div class="my-nav-wrap d-print-none">
    <nav class="my-nav-pill" aria-label="Navigasi utama">
        <a class="my-brand" href="{{ route('dashboard') }}">MyLab</a>
        <div class="my-nav-menu">
            @foreach ($menu as $m)
                <a class="my-nav-item {{ request()->routeIs($m['match']) ? 'active' : '' }}"
                   href="{{ route($m['route']) }}">
                    <span class="material-symbols-rounded" aria-hidden="true">{{ $m['icon'] }}</span>
                    {{ $m['label'] }}
                </a>
            @endforeach
        </div>
        <div class="my-nav-account">
            <a class="my-notif" title="Notifikasi"
               href="{{ $admin ? route('transaksi.index', ['status' => 'Menunggu']) : route('transaksi.index') }}">
                <span class="material-symbols-rounded" aria-hidden="true">notifications</span>
                @if (($jumlahNotifikasi ?? 0) > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill notif-badge">
                        {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                    </span>
                @endif
            </a>
            <div class="my-nav-user">
                <div class="fw-semibold">{{ $user->name ?? $user->email }}</div>
                <div class="text-muted" style="font-size:12px">{{ $user->peranLabel() }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="my-btn my-btn-tonal" style="min-height:48px;padding:0 16px" title="Keluar">
                    <span class="material-symbols-rounded" aria-hidden="true">logout</span> Keluar
                </button>
            </form>
        </div>
    </nav>
</div>
@endauth

<main class="container">
    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert" style="white-space:pre-line">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

@auth
<nav class="my-tabbar d-print-none" aria-label="Navigasi bawah">
    <div class="my-tabbar-inner">
        @foreach ($tabs as $t)
            @php $center = $t['label'] === 'Ajukan'; @endphp
            <a class="my-tab {{ $center ? 'my-tab-center' : '' }} {{ request()->routeIs($t['match']) ? 'active' : '' }}"
               href="{{ route($t['route']) }}">
                <span class="material-symbols-rounded" aria-hidden="true">{{ $t['icon'] }}</span>
                <span>{{ $t['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
