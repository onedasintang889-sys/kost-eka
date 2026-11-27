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
        /* ===== Tema Kost Eka: teal + amber ===== */
        :root {
            --primary:#0f766e; --primary-dark:#115e59; --primary-soft:#ccfbf1; --accent:#f59e0b;
            --ink:#0f172a; --muted:#64748b; --line:#e5e7eb; --bg:#f4f6f8; --surface:#fff;
            --radius:14px; --shadow:0 1px 2px rgba(15,23,42,.04), 0 4px 16px rgba(15,23,42,.04);
            --bs-primary:#0f766e; --bs-primary-rgb:15,118,110; --bs-link-color:#0f766e; --bs-link-hover-color:#115e59;
            --bs-body-color:#1e293b; --bs-border-color:#e5e7eb; --bs-border-radius:10px;
        }
        body { font-family:'Plus Jakarta Sans',system-ui,sans-serif; background:var(--bg); font-size:.9rem; color:var(--bs-body-color); }

        /* Sidebar */
        .sidebar { --bs-offcanvas-bg:#fff; --bs-offcanvas-width:264px; border-right:1px solid var(--line); }
        @media (min-width:992px) {
            #sidebar.sidebar { position:fixed; top:0; bottom:0; left:0; width:264px !important; height:100vh !important; overflow-y:auto; z-index:100; }
            .main { margin-left:264px; }
        }
        .brand { display:flex; align-items:center; gap:12px; padding:22px 20px 18px; }
        .brand .logo { width:42px; height:42px; border-radius:12px; background:linear-gradient(135deg,#14b8a6,#0f766e); display:flex; align-items:center; justify-content:center; color:#fff; font-size:20px; box-shadow:0 6px 14px rgba(15,118,110,.3); }
        .brand h2 { color:var(--ink); font-size:1.02rem; font-weight:800; margin:0; }
        .brand small { color:var(--muted); font-size:.72rem; }
        .nav-sec { padding:18px 24px 6px; font-size:.66rem; font-weight:700; letter-spacing:1.2px; color:#94a3b8; text-transform:uppercase; }
        .side-link { display:flex; align-items:center; gap:12px; margin:2px 12px; padding:10px 12px; color:#475569; text-decoration:none; border-radius:10px; font-weight:600; transition:background .15s,color .15s; }
        .side-link:hover { color:var(--primary); background:#f0fdfa; }
        .side-link.active { color:var(--primary-dark); background:var(--primary-soft); }
        .side-link.active i { color:var(--primary); }
        .side-link i { width:20px; text-align:center; font-size:1.05rem; color:#94a3b8; }
        .side-foot { margin-top:auto; padding:16px; border-top:1px solid var(--line); }
        .side-foot .btn-keluar { color:#b91c1c; background:#fef2f2; border:0; font-weight:600; }
        .side-foot .btn-keluar:hover { background:#fee2e2; color:#991b1b; }
        .avatar { width:36px; height:36px; border-radius:10px; background:linear-gradient(135deg,#14b8a6,#0f766e); color:#fff; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:.8rem; flex-shrink:0; }

        /* Konten */
        .main { padding:20px clamp(14px,2.5vw,32px) 48px; min-height:100vh; }
        .topbar { display:flex; background:rgba(255,255,255,.85); backdrop-filter:blur(8px); border:1px solid var(--line); border-radius:var(--radius); padding:14px 20px; margin-bottom:20px; position:sticky; top:12px; z-index:50; box-shadow:var(--shadow); }
        .topbar h1 { font-size:1.2rem; font-weight:800; margin:0; color:var(--ink); }
        .card { border:1px solid var(--line); border-radius:var(--radius); box-shadow:var(--shadow); }
        .card-header { background:#fff; border-bottom:1px solid var(--line); font-weight:700; padding:14px 18px; border-radius:var(--radius) var(--radius) 0 0 !important; }

        /* Kartu statistik */
        .stat-card { border-radius:var(--radius); padding:18px; background:#fff; border:1px solid var(--line); height:100%; box-shadow:var(--shadow); transition:transform .15s, box-shadow .15s; }
        .stat-card:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(15,23,42,.08); }
        .stat-card .ico { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; color:#fff; margin-bottom:12px; }
        .stat-card h6 { color:var(--muted); font-size:.76rem; font-weight:600; margin-bottom:4px; }
        .stat-card .val { font-size:1.35rem; font-weight:800; color:var(--ink); }

        /* Tombol & form */
        .btn { border-radius:10px; font-weight:600; }
        .btn-primary { --bs-btn-bg:#0f766e; --bs-btn-border-color:#0f766e; --bs-btn-hover-bg:#115e59; --bs-btn-hover-border-color:#115e59; --bs-btn-active-bg:#134e4a; --bs-btn-active-border-color:#134e4a; --bs-btn-disabled-bg:#0f766e; --bs-btn-disabled-border-color:#0f766e; }
        .btn-outline-primary { --bs-btn-color:#0f766e; --bs-btn-border-color:#0f766e; --bs-btn-hover-bg:#0f766e; --bs-btn-hover-border-color:#0f766e; --bs-btn-active-bg:#115e59; }
        .form-control, .form-select { border-radius:10px; border-color:#d1d5db; }
        .form-control:focus, .form-select:focus { border-color:#14b8a6; box-shadow:0 0 0 .2rem rgba(20,184,166,.18); }
        .form-check-input:checked { background-color:#0f766e; border-color:#0f766e; }
        .form-label { font-weight:600; color:#334155; }
        .page-link { color:#0f766e; } .active > .page-link { background:#0f766e; border-color:#0f766e; }
        .alert { border-radius:12px; border:0; }
        .alert-success { background:#ecfdf5; color:#065f46; } .alert-danger { background:#fef2f2; color:#991b1b; }

        /* Tabel */
        table thead th { font-size:.72rem; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); background:#f8fafc !important; white-space:nowrap; padding-top:12px !important; padding-bottom:12px !important; }
        .table > :not(caption) > * > * { border-color:#f1f5f9; }

        /* Kartu kamar */
        .room-card { border-radius:var(--radius); padding:14px; background:#fff; border:1px solid var(--line); border-top:4px solid #cbd5e1; height:100%; box-shadow:var(--shadow); }
        .room-card.terisi { border-top-color:#10b981; } .room-card.kosong { border-top-color:#f59e0b; } .room-card.maintenance { border-top-color:#ef4444; }
        .room-num { font-size:1.3rem; font-weight:800; }

        @media print { .sidebar, .topbar .no-print, .no-print { display:none !important; } .main { margin:0 !important; } body { background:#fff; } .topbar { position:static; box-shadow:none; } }
    </style>
    @stack('head')
</head>
<body>

<div class="offcanvas-lg offcanvas-start sidebar" tabindex="-1" id="sidebar">
    <div class="offcanvas-header d-lg-none">
        <div class="brand p-0">
            <div class="logo"><i class="bi bi-house-heart"></i></div>
            <div><h2>{{ $namaKost }}</h2><small>Sistem Manajemen Kost</small></div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-0">
        <div class="brand d-none d-lg-flex">
            <div class="logo"><i class="bi bi-house-heart"></i></div>
            <div><h2>{{ $namaKost }}</h2><small>Sistem Manajemen Kost</small></div>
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
                    <div class="fw-bold text-truncate" style="color:var(--ink)">{{ $u->name }}</div>
                    <div class="small text-secondary text-capitalize">{{ $u->role }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-keluar btn-sm w-100"><i class="bi bi-box-arrow-right"></i> Keluar</button>
            </form>
        </div>
    </div>
</div>

<main class="main">
    <div class="topbar flex-wrap align-items-center gap-2">
        <button class="btn btn-light d-lg-none no-print" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Menu"><i class="bi bi-list"></i></button>
        <div class="me-auto">
            <h1>@yield('title', 'Dashboard')</h1>
            @hasSection('subtitle')<div class="text-secondary small">@yield('subtitle')</div>@endif
        </div>
        <div class="d-flex flex-wrap gap-2 no-print">@yield('actions')</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print"><i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show no-print"><i class="bi bi-exclamation-circle-fill me-1"></i> {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
