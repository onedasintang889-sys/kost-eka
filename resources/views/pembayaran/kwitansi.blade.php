@use('App\Support\Fmt')
@php
    $p = $pembayaran->penghuni;
    $k = $p?->kamar;
    $namaKost = \App\Models\Setting::ambil('namaKost', 'Kost Eka');
    $alamat = \App\Models\Setting::ambil('alamat', '');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kwitansi {{ Fmt::nomorKwitansi($pembayaran->id) }}</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background:#f1f5f9; margin:0; padding:24px; color:#1e293b; }
        .kw { max-width:640px; margin:0 auto; background:#fff; border:1px solid #cbd5e1; border-radius:12px; padding:28px; }
        .head { display:flex; justify-content:space-between; gap:16px; border-bottom:2px solid #1e293b; padding-bottom:14px; margin-bottom:18px; }
        .head h2 { margin:0 0 4px; font-size:20px; } .head p { margin:0; font-size:12px; color:#64748b; max-width:320px; }
        .num { text-align:right; font-size:12px; color:#64748b; } .num strong { display:block; font-size:16px; color:#1e293b; }
        .row { display:flex; padding:7px 0; border-bottom:1px dashed #e2e8f0; font-size:14px; }
        .row .l { width:180px; color:#64748b; } .row .v { flex:1; font-weight:600; }
        .amount { margin:20px 0; padding:16px; background:#f1f5f9; border-radius:10px; display:flex; justify-content:space-between; align-items:center; }
        .amount .v { font-size:24px; font-weight:800; }
        .sign { display:flex; justify-content:space-between; margin-top:36px; text-align:center; font-size:13px; }
        .sign .line { margin-top:56px; border-top:1px solid #1e293b; padding-top:4px; min-width:160px; font-weight:600; }
        .tools { max-width:640px; margin:0 auto 14px; display:flex; gap:8px; }
        button, a.btn { padding:9px 16px; border:0; border-radius:8px; background:#6366f1; color:#fff; font-weight:600; cursor:pointer; text-decoration:none; font-size:14px; }
        a.btn { background:#e2e8f0; color:#1e293b; }
        @media print { body { background:#fff; padding:0; } .tools { display:none; } .kw { border:0; } }
    </style>
</head>
<body>
<div class="tools">
    <button onclick="window.print()">Cetak / Simpan PDF</button>
    <a class="btn" href="javascript:window.close()">Tutup</a>
</div>
<div class="kw">
    <div class="head">
        <div><h2>{{ $namaKost }}</h2><p>{{ $alamat }}</p></div>
        <div class="num">No. Kwitansi<strong>{{ Fmt::nomorKwitansi($pembayaran->id) }}</strong>Tanggal: {{ Fmt::tanggal($pembayaran->tanggal) }}</div>
    </div>
    <div class="row"><div class="l">Telah diterima dari</div><div class="v">{{ $p?->nama ?? '-' }}</div></div>
    <div class="row"><div class="l">No. HP</div><div class="v">{{ $p?->hp ?? '-' }}</div></div>
    <div class="row"><div class="l">Kamar</div><div class="v">{{ $k ? $k->nomor . ' - ' . $k->lantai . ' [' . $k->tipe . ']' : '-' }}</div></div>
    <div class="row"><div class="l">Untuk Pembayaran</div><div class="v">Sewa Kamar Bulan {{ Fmt::bulan($pembayaran->bulan) }}</div></div>
    <div class="row"><div class="l">Metode Pembayaran</div><div class="v">{{ $pembayaran->metode }}</div></div>
    <div class="row"><div class="l">Status</div><div class="v">{{ $pembayaran->status }}</div></div>
    @if($pembayaran->ket)<div class="row"><div class="l">Keterangan</div><div class="v">{{ $pembayaran->ket }}</div></div>@endif
    <div class="amount"><div>JUMLAH</div><div class="v">{{ Fmt::rupiah($pembayaran->jumlah) }}</div></div>
    <div class="sign">
        <div><div>Penyewa</div><div class="line">{{ $p?->nama ?? '-' }}</div></div>
        <div><div>Pemilik Kost</div><div class="line">Administrator</div></div>
    </div>
</div>
</body>
</html>
