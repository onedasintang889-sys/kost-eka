@php $namaKost = \App\Models\Setting::ambil('namaKost', 'Kost Eka'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - {{ $namaKost }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family:'Plus Jakarta Sans',system-ui,sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center;
               background:linear-gradient(135deg,#6366f1 0%,#8b5cf6 50%,#ec4899 100%); padding:16px; }
        .box { background:#fff; border-radius:24px; padding:36px 32px; width:100%; max-width:420px; box-shadow:0 25px 50px -12px rgba(0,0,0,.35); }
        .logo { width:64px; height:64px; border-radius:18px; margin:0 auto 16px; display:flex; align-items:center; justify-content:center;
                font-size:30px; color:#fff; background:linear-gradient(135deg,#6366f1,#ec4899); }
        h1 { font-size:1.5rem; font-weight:800; text-align:center; margin:0; }
        .btn-login { background:linear-gradient(135deg,#6366f1,#8b5cf6); border:0; color:#fff; font-weight:700; padding:12px; }
        .btn-login:hover { color:#fff; opacity:.92; }
    </style>
</head>
<body>
<div class="box">
    <div class="logo"><i class="bi bi-building"></i></div>
    <h1>{{ $namaKost }}</h1>
    <p class="text-center text-secondary mb-4">Sistem Manajemen Kost</p>

    @if($errors->any())
        <div class="alert alert-danger py-2 text-center small">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.proses') }}">
        @csrf
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="username" class="form-control form-control-lg" placeholder="Username" value="{{ old('username') }}" autofocus required>
        </div>
        <div class="input-group mb-4">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
        </div>
        <button class="btn btn-login w-100">Masuk</button>
    </form>
</div>
</body>
</html>
