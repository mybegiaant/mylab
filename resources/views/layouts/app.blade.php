<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MyLab — Sistem Peminjaman Lab Komputer')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/mylab.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg mylab-navbar d-print-none">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded" style="width:32px;height:32px;background:#fff;color:var(--mylab-blue);font-weight:800">L</span>
                MyLab
            </a>
            @auth
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
                        aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menuUtama">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('transaksi.*') || request()->routeIs('pindah-jadwal.*') ? 'active' : '' }}"
                                   href="{{ route('transaksi.index') }}">Pengajuan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}" href="{{ route('jadwal.index') }}">Jadwal</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}" href="{{ route('pengguna.index') }}">Pengguna</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('lab.*') ? 'active' : '' }}" href="{{ route('lab.index') }}">Lab</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}" href="{{ route('jadwal.index') }}">Jadwal Lab</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('transaksi.create') ? 'active' : '' }}" href="{{ route('transaksi.create') }}">Ajukan Pinjam</a>
                            </li>
                            @if (auth()->user()->isMahasiswa())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('pindah-jadwal.*') ? 'active' : '' }}" href="{{ route('pindah-jadwal.index') }}">Pindah Jadwal</a>
                                </li>
                            @endif
                        @endif
                    </ul>
                    <div class="d-flex align-items-center gap-3 py-2 py-lg-0">
                        <a class="position-relative text-white text-decoration-none" title="Notifikasi"
                           href="{{ auth()->user()->isAdmin() ? route('transaksi.index', ['status' => 'Menunggu']) : route('transaksi.index') }}">
                            <span aria-hidden="true" style="font-size:22px">&#128276;</span>
                            @if ($jumlahNotifikasi > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill notif-badge">
                                    {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                                </span>
                            @endif
                        </a>
                        <span class="navbar-text small">{{ auth()->user()->name ?? auth()->user()->email }} <span class="opacity-75">({{ auth()->user()->peranLabel() }})</span></span>
                        <form action="{{ route('logout') }}" method="POST" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Keluar</button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert" style="white-space:pre-line">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
