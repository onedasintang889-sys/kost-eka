@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan ' . Fmt::bulan(now()->format('Y-m')))

@push('head')
<style>
    .welcome { border-radius:var(--radius); padding:24px 26px; color:#fff; margin-bottom:20px; position:relative; overflow:hidden;
               background:radial-gradient(circle at 90% 10%, rgba(245,158,11,.35) 0, transparent 40%), linear-gradient(135deg,#134e4a,#0f766e 60%,#14b8a6); }
    .welcome::after { content:''; position:absolute; inset:0; opacity:.07; background-image:radial-gradient(#fff 1px, transparent 1px); background-size:20px 20px; pointer-events:none; }
    .welcome > * { position:relative; z-index:1; }
    .welcome h2 { font-size:1.35rem; font-weight:800; margin:0 0 4px; }
    .welcome p { color:rgba(255,255,255,.8); margin:0; }
    .welcome .btn-q { background:rgba(255,255,255,.14); color:#fff; border:1px solid rgba(255,255,255,.22); font-weight:600; }
    .welcome .btn-q:hover { background:rgba(255,255,255,.24); color:#fff; }
    .okup { background:rgba(255,255,255,.12); border-radius:12px; padding:14px 16px; min-width:220px; }
    .okup .bar { height:8px; background:rgba(255,255,255,.22); border-radius:99px; overflow:hidden; margin-top:8px; }
    .okup .bar span { display:block; height:100%; background:#fbbf24; border-radius:99px; }
    .stat-card .ico.t-teal { background:#ccfbf1; color:#0f766e; } .stat-card .ico.t-green { background:#dcfce7; color:#15803d; }
    .stat-card .ico.t-amber { background:#fef3c7; color:#b45309; } .stat-card .ico.t-sky { background:#e0f2fe; color:#0369a1; }
    .stat-card .ico.t-red { background:#fee2e2; color:#b91c1c; } .stat-card .ico.t-slate { background:#e2e8f0; color:#334155; }
</style>
@endpush

@section('content')
@php
    $jam = (int) now()->format('H');
    $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp
<div class="welcome d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
        <h2>{{ $salam }}, {{ auth()->user()->name }} 👋</h2>
        <p>{{ now()->translatedFormat('l, d F Y') }} &middot; {{ $penghuniAktif }} penghuni aktif, {{ $jumlahTunggakan }} tagihan belum lunas.</p>
        @if(auth()->user()->canWrite())
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="{{ route('penghuni.create') }}" class="btn btn-sm btn-q"><i class="bi bi-person-plus"></i> Tambah Penghuni</a>
                <a href="{{ route('pembayaran.create') }}" class="btn btn-sm btn-q"><i class="bi bi-cash-coin"></i> Catat Pembayaran</a>
                <a href="{{ route('tagihan.index') }}" class="btn btn-sm btn-q"><i class="bi bi-receipt-cutoff"></i> Tagihan Bulan Ini</a>
            </div>
        @endif
    </div>
    <div class="okup">
        <div class="d-flex justify-content-between small"><span>Okupansi kamar</span><strong>{{ $okupansi }}%</strong></div>
        <div class="bar"><span style="width:{{ $okupansi }}%"></span></div>
        <div class="small mt-2" style="color:rgba(255,255,255,.8)">{{ $terisi }} dari {{ $totalKamar }} kamar terisi</div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico t-teal"><i class="bi bi-door-open"></i></div>
        <h6>Total Kamar</h6><div class="val">{{ $totalKamar }}</div><div class="small text-secondary">{{ $maintenance }} maintenance</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico t-green"><i class="bi bi-door-closed"></i></div>
        <h6>Kamar Terisi</h6><div class="val">{{ $terisi }}</div><div class="small text-secondary">{{ $okupansi }}% okupansi</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico t-amber"><i class="bi bi-door-open-fill"></i></div>
        <h6>Kamar Kosong</h6><div class="val">{{ $kosong }}</div><div class="small text-secondary">siap disewakan</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico t-sky"><i class="bi bi-people"></i></div>
        <h6>Penghuni Aktif</h6><div class="val">{{ $penghuniAktif }}</div><div class="small text-secondary">orang</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico t-green"><i class="bi bi-arrow-up-right"></i></div>
        <h6>Pemasukan Bulan Ini</h6><div class="val">{{ Fmt::rupiah($pemasukan) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico t-red"><i class="bi bi-arrow-down-right"></i></div>
        <h6>Pengeluaran Bulan Ini</h6><div class="val">{{ Fmt::rupiah($pengeluaran) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico t-slate"><i class="bi bi-wallet2"></i></div>
        <h6>Laba Bulan Ini</h6><div class="val {{ $pemasukan - $pengeluaran < 0 ? 'text-danger' : '' }}">{{ Fmt::rupiah($pemasukan - $pengeluaran) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico t-amber"><i class="bi bi-exclamation-triangle"></i></div>
        <h6>Tunggakan</h6><div class="val">{{ Fmt::rupiah($tunggakan) }}</div><div class="small text-secondary">{{ $jumlahTunggakan }} tagihan</div></div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100"><div class="card-header">Pemasukan dan Pengeluaran (6 Bulan)</div>
            <div class="card-body" style="height:300px"><canvas id="chartKeuangan"></canvas></div></div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100"><div class="card-header">Status Kamar</div>
            <div class="card-body" style="height:300px"><canvas id="chartOkupansi"></canvas></div></div>
    </div>
</div>

<div class="card">
    <div class="card-header">Penghuni Aktif</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Penghuni</th><th>Kamar</th><th>Tgl Masuk</th><th>No. HP</th></tr></thead>
            <tbody>
            @forelse($daftarPenghuni as $p)
                <tr>
                    <td><div class="d-flex align-items-center gap-2"><div class="avatar">{{ Fmt::inisial($p->nama) }}</div>
                        <div><div class="fw-semibold">{{ $p->nama }}</div><div class="small text-secondary">{{ $p->kerja ?: '-' }}</div></div></div></td>
                    <td><strong>{{ $p->kamar?->nomor ?? '-' }}</strong> <span class="small text-secondary">{{ $p->kamar?->lantai }}</span></td>
                    <td>{{ Fmt::tanggal($p->masuk) }}</td>
                    <td>{{ $p->hp }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada penghuni aktif</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const rupiah = v => 'Rp ' + Number(v).toLocaleString('id-ID');
    new Chart(document.getElementById('chartKeuangan'), {
        type: 'line',
        data: {
            labels: @json($label),
            datasets: [
                { label: 'Pemasukan', data: @json($masuk), borderColor: '#0f766e', backgroundColor: 'rgba(15,118,110,.1)', tension: .4, fill: true, borderWidth: 3, pointBackgroundColor: '#0f766e' },
                { label: 'Pengeluaran', data: @json($keluar), borderColor: '#f59e0b', backgroundColor: 'rgba(245,158,11,.08)', tension: .4, fill: true, borderWidth: 3, pointBackgroundColor: '#f59e0b' }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { tooltip: { callbacks: { label: c => c.dataset.label + ': ' + rupiah(c.parsed.y) } } },
            scales: {
                y: {
                    beginAtZero: true, suggestedMax: 1000000,
                    grid: { color: '#f1f5f9' },
                    ticks: { callback: v => v >= 1e6 ? 'Rp ' + (v / 1e6).toLocaleString('id-ID') + ' jt' : (v >= 1000 ? 'Rp ' + (v / 1000) + ' rb' : 'Rp ' + v) }
                },
                x: { grid: { display: false } }
            }
        }
    });
    new Chart(document.getElementById('chartOkupansi'), {
        type: 'doughnut',
        data: {
            labels: ['Terisi', 'Kosong', 'Maintenance'],
            datasets: [{ data: [{{ $terisi }}, {{ $kosong }}, {{ $maintenance }}], backgroundColor: ['#0f766e', '#f59e0b', '#ef4444'], borderWidth: 0 }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endpush
