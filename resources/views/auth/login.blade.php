@php $namaKost = \App\Models\Setting::ambil('namaKost', 'Kost Eka'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - {{ $namaKost }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family:'Plus Jakarta Sans',system-ui,sans-serif; min-height:100vh; margin:0; background:#f4f6f8; color:#1e293b; }
        .wrap { min-height:100vh; display:grid; grid-template-columns:1.1fr 1fr; }
        @media (max-width:991.98px) { .wrap { grid-template-columns:1fr; } .hero { display:none !important; } }

        /* Panel merek */
        .hero { position:relative; overflow:hidden; color:#fff; padding:56px; display:flex; flex-direction:column; justify-content:space-between;
                background:radial-gradient(circle at 15% 20%, rgba(255,255,255,.12) 0, transparent 40%),
                           radial-gradient(circle at 85% 85%, rgba(245,158,11,.25) 0, transparent 45%),
                           linear-gradient(150deg,#134e4a 0%,#0f766e 55%,#14b8a6 100%); }
        .hero::after { content:''; position:absolute; inset:0; opacity:.08; pointer-events:none;
                       background-image:radial-gradient(#fff 1px, transparent 1px); background-size:22px 22px; }
        .hero > * { position:relative; z-index:1; }
        .hero .brandmark { display:flex; align-items:center; gap:12px; font-weight:800; font-size:1.1rem; }
        .hero .brandmark span { width:44px; height:44px; border-radius:12px; background:rgba(255,255,255,.16); display:flex; align-items:center; justify-content:center; font-size:22px; }
        .hero h2 { font-size:clamp(1.8rem,2.6vw,2.6rem); font-weight:800; line-height:1.2; margin:0 0 14px; max-width:460px; }
        .hero p.lead-text { color:rgba(255,255,255,.82); max-width:420px; margin-bottom:28px; }
        .fitur { list-style:none; padding:0; margin:0; display:grid; gap:12px; }
        .fitur li { display:flex; align-items:center; gap:12px; color:rgba(255,255,255,.92); font-weight:500; }
        .fitur i { width:34px; height:34px; border-radius:10px; background:rgba(255,255,255,.14); display:inline-flex; align-items:center; justify-content:center; }
        .hero small { color:rgba(255,255,255,.6); }

        /* Form */
        .side { display:flex; align-items:center; justify-content:center; padding:32px 20px; }
        .box { width:100%; max-width:400px; }
        .logo-m { width:56px; height:56px; border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:26px; color:#fff;
                  background:linear-gradient(135deg,#14b8a6,#0f766e); box-shadow:0 10px 24px rgba(15,118,110,.3); margin-bottom:20px; }
        h1 { font-size:1.65rem; font-weight:800; margin:0 0 6px; color:#0f172a; }
        .sub { color:#64748b; margin-bottom:28px; }
        .form-label { font-weight:600; font-size:.85rem; color:#334155; }
        .field { position:relative; }
        .field > i { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#94a3b8; }
        .field .form-control { padding:12px 44px 12px 42px; border-radius:12px; border-color:#d1d5db; background:#fff; }
        .field .form-control:focus { border-color:#14b8a6; box-shadow:0 0 0 .22rem rgba(20,184,166,.18); }
        .toggle { position:absolute; right:6px; top:50%; transform:translateY(-50%); border:0; background:transparent; color:#64748b; padding:6px 10px; border-radius:8px; }
        .toggle:hover { background:#f1f5f9; }
        .btn-login { background:#0f766e; border:0; color:#fff; font-weight:700; padding:13px; border-radius:12px; transition:background .15s, transform .1s; }
        .btn-login:hover { background:#115e59; color:#fff; }
        .btn-login:active { transform:scale(.99); }
        .alert { border-radius:12px; border:0; background:#fef2f2; color:#991b1b; }
        .foot { color:#94a3b8; font-size:.8rem; text-align:center; margin-top:28px; }
    </style>
</head>
<body>
<div class="wrap">
    <section class="hero">
        <div class="brandmark"><span><i class="bi bi-house-heart"></i></span>{{ $namaKost }}</div>

        <div>
            <h2>Kelola kost jadi lebih mudah dan rapi.</h2>
            <p class="lead-text">Semua data kamar, penghuni, tagihan, dan keuangan dalam satu tempat. Bisa diakses dari laptop maupun HP.</p>
            <ul class="fitur">
                <li><i class="bi bi-door-open"></i> Status kamar terisi & kosong otomatis</li>
                <li><i class="bi bi-receipt-cutoff"></i> Tagihan bulanan + pengingat WhatsApp</li>
                <li><i class="bi bi-bar-chart-line"></i> Laporan pemasukan & pengeluaran</li>
            </ul>
        </div>

        <small>&copy; {{ date('Y') }} {{ $namaKost }}</small>
    </section>

    <section class="side">
        <div class="box">
            <div class="logo-m"><i class="bi bi-house-heart"></i></div>
            <h1>Selamat datang 👋</h1>
            <p class="sub">Masuk untuk mengelola {{ $namaKost }}.</p>

            @if($errors->any())
                <div class="alert py-2 small"><i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.proses') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <div class="field">
                        <i class="bi bi-person"></i>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" value="{{ old('username') }}" autocomplete="username" autofocus required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <div class="field">
                        <i class="bi bi-lock"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" autocomplete="current-password" required>
                        <button type="button" class="toggle" id="togglePw" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <button class="btn btn-login w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</button>
            </form>

            <div class="foot">Sistem Manajemen Kost &middot; {{ $namaKost }}</div>
        </div>
    </section>
</div>

<script>
    document.getElementById('togglePw').addEventListener('click', function () {
        const pw = document.getElementById('password');
        const tampil = pw.type === 'password';
        pw.type = tampil ? 'text' : 'password';
        this.innerHTML = tampil ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        this.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
    });
</script>
</body>
</html>
