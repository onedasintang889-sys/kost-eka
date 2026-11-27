@php
    $u = auth()->user();
    $namaKost = \App\Models\Setting::ambil('namaKost', 'Kost Eka');
    $badgeTagihan = \App\Models\Pembayaran::where('status', 'Belum Lunas')->count();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - {{ $namaKost }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --primary:#6366f1; --primary-dark:#4f46e5; --grad:linear-gradient(135deg,#6366f1 0%,#8b5cf6 50%,#ec4899 100%); }
        body { font-family:'Plus Jakarta Sans',system-ui,sans-serif; background:#f1f5f9; font-size:.9rem; }
        .sidebar { --bs-offcanvas-bg:#0f172a; --bs-offcanvas-color:#cbd5e1; --bs-offcanvas-width:260px; }
        @media (min-width:992px) {
            #sidebar.sidebar { position:fixed; top:0; bottom:0; left:0; width:260px !important; height:100vh !important;
                background:linear-gradient(180deg,#1e293b 0%,#0f172a 100%) !important; overflow-y:auto; z-index:100; }
            .main { margin-left:260px; }
        }
        .brand { display:flex; align-items:center; gap:12px; padding:20px; border-bottom:1px solid rgba(255,255,255,.08); }
        .brand .logo { width:42px; height:42px; border-radius:12px; background:var(--grad); display:flex; align-items:center; justify-content:center; color:#fff; font-size:20px; }
        .brand h2 { color:#fff; font-size:1rem; font-weight:800; margin:0; }
        .brand small { color:#94a3b8; letter-spacing:1px; text-transform:uppercase; font-size:.65rem; }
        .nav-sec { padding:16px 20px 6px; font-size:.65rem; font-weight:700; letter-spacing:1.5px; color:#64748b; text-transform:uppercase; }
        .side-link { display:flex; align-items:center; gap:14px; padding:11px 20px; color:#94a3b8; text-decoration:none; border-left:3px solid transparent; font-weight:500; }
        .side-link:hover { color:#fff; background:rgba(99,102,241,.1); }
        .side-link.active { color:#fff; background:linear-gradient(90deg,rgba(99,102,241,.2),transparent); border-left-color:var(--primary); }
        .side-link i { width:20px; text-align:center; font-size:1rem; }
        .side-foot { margin-top:auto; padding:16px 20px; border-top:1px solid rgba(255,255,255,.08); }
        .avatar { width:36px; height:36px; border-radius:10px; background:var(--grad); color:#fff; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:.8rem; flex-shrink:0; }
        .main { padding:20px clamp(14px,2.5vw,32px) 40px; min-height:100vh; }
        .topbar { background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:14px 20px; margin-bottom:20px; }
        .topbar h1 { font-size:1.2rem; font-weight:800; margin:0; }
        .card { border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 1px 2px rgba(0,0,0,.04); }
        .card-header { background:#fff; border-bottom:1px solid #e2e8f0; font-weight:700; border-radius:16px 16px 0 0 !important; }
        .stat-card { border-radius:16px; padding:18px; background:#fff; border:1px solid #e2e8f0; height:100%; }
        .stat-card .ico { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; color:#fff; margin-bottom:10px; }
        .stat-card h6 { color:#64748b; font-size:.75rem; font-weight:600; margin-bottom:4px; }
        .stat-card .val { font-size:1.35rem; font-weight:800; }
        .btn-primary { background:var(--primary); border-color:var(--primary); }
        .btn-primary:hover { background:var(--primary-dark); border-color:var(--primary-dark); }
        table thead th { font-size:.75rem; text-transform:uppercase; letter-spacing:.4px; color:#64748b; background:#f8fafc; white-space:nowrap; }
        .room-card { border-radius:14px; padding:14px; background:#fff; border:1px solid #e2e8f0; border-top:4px solid #cbd5e1; height:100%; }
        .room-card.terisi { border-top-color:#10b981; } .room-card.kosong { border-top-color:#f59e0b; } .room-card.maintenance { border-top-color:#ef4444; }
        .room-num { font-size:1.3rem; font-weight:800; }
        @media print { .sidebar, .topbar .no-print, .no-print { display:none !important; } .main { margin:0 !important; } body { background:#fff; } }
    </style>
    @stack('head')
</head>
<body>

<div class="offcanvas-lg offcanvas-start sidebar" tabindex="-1" id="sidebar">
    <div class="offcanvas-header d-lg-none">
        <span class="text-white fw-bold">{{ $namaKost }}</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-0">
        <div class="brand d-none d-lg-flex">
            <div class="logo"><i class="bi bi-building"></i></div>
            <div><h2>{{ $namaKost }}</h2><small>Manajemen</small></div>
        </div>

        <div class="nav-sec">Utama</div>
        <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a class="side-link {{ request()->routeIs('kamar.*') ? 'active' : '' }}" href="{{ route('kamar.index') }}"><i class="bi bi-door-open"></i> Kamar</a>
        <a class="side-link {{ request()->routeIs('penghuni.*') ? 'active' : '' }}" href="{{ route('penghuni.index') }}"><i class="bi bi-people"></i> Penghuni</a>

        <div class="nav-sec">Keuangan</div>
        <a class="side-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}" href="{{ route('pembayaran.index') }}"><i class="bi bi-cash-coin"></i> Pembayaran</a>
        <a class="side-link {{ request()->routeIs('tagihan.*') ? 'active' : '' }}" href="{{ route('tagihan.index') }}">
            <i class="bi bi-receipt-cutoff"></i> Tagihan
            @if($badgeTagihan > 0)<span class="badge bg-danger ms-auto">{{ $badgeTagihan }}</span>@endif
        </a>
        <a class="side-link {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}" href="{{ route('pengeluaran.index') }}"><i class="bi bi-graph-down-arrow"></i> Pengeluaran</a>
        <a class="side-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}"><i class="bi bi-bar-chart-line"></i> Laporan</a>

        <div class="nav-sec">Sistem</div>
        @if($u->isOwner())
            <a class="side-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-person-gear"></i> Pengguna</a>
        @endif
        @if($u->canWrite())
            <a class="side-link {{ request()->routeIs('activity.*') ? 'active' : '' }}" href="{{ route('activity.index') }}"><i class="bi bi-clock-history"></i> Log Aktivitas</a>
        @endif
        <a class="side-link {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}" href="{{ route('pengaturan.index') }}"><i class="bi bi-gear"></i> Pengaturan</a>

        <div class="side-foot">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="avatar">{{ \App\Support\Fmt::inisial($u->name) }}</div>
                <div class="overflow-hidden">
                    <div class="text-white fw-semibold text-truncate">{{ $u->name }}</div>
                    <div class="small text-secondary text-capitalize">{{ $u->role }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right"></i> Keluar</button>
            </form>
        </div>
    </div>
</div>

<main class="main">
    <div class="topbar d-flex flex-wrap align-items-center gap-2">
        <button class="btn btn-light d-lg-none no-print" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar"><i class="bi bi-list"></i></button>
        <div class="me-auto">
            <h1>@yield('title', 'Dashboard')</h1>
            @hasSection('subtitle')<div class="text-secondary small">@yield('subtitle')</div>@endif
        </div>
        <div class="d-flex flex-wrap gap-2 no-print">@yield('actions')</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show no-print">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
