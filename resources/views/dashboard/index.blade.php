@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan ' . Fmt::bulan(now()->format('Y-m')))

@section('content')
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico" style="background:#6366f1"><i class="bi bi-door-open"></i></div>
        <h6>Total Kamar</h6><div class="val">{{ $totalKamar }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico" style="background:#10b981"><i class="bi bi-door-closed"></i></div>
        <h6>Kamar Terisi</h6><div class="val">{{ $terisi }}</div><div class="small text-secondary">{{ $okupansi }}% okupansi</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico" style="background:#f59e0b"><i class="bi bi-door-open-fill"></i></div>
        <h6>Kamar Kosong</h6><div class="val">{{ $kosong }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico" style="background:#06b6d4"><i class="bi bi-people"></i></div>
        <h6>Penghuni Aktif</h6><div class="val">{{ $penghuniAktif }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico" style="background:#10b981"><i class="bi bi-arrow-up-right"></i></div>
        <h6>Pemasukan Bulan Ini</h6><div class="val">{{ Fmt::rupiah($pemasukan) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico" style="background:#ef4444"><i class="bi bi-arrow-down-right"></i></div>
        <h6>Pengeluaran Bulan Ini</h6><div class="val">{{ Fmt::rupiah($pengeluaran) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico" style="background:#8b5cf6"><i class="bi bi-wallet2"></i></div>
        <h6>Laba Bulan Ini</h6><div class="val {{ $pemasukan - $pengeluaran < 0 ? 'text-danger' : '' }}">{{ Fmt::rupiah($pemasukan - $pengeluaran) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="ico" style="background:#ec4899"><i class="bi bi-exclamation-triangle"></i></div>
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
                { label: 'Pemasukan', data: @json($masuk), borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,.1)', tension: .4, fill: true, borderWidth: 3 },
                { label: 'Pengeluaran', data: @json($keluar), borderColor: '#ef4444', backgroundColor: 'rgba(239,68,68,.1)', tension: .4, fill: true, borderWidth: 3 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { tooltip: { callbacks: { label: c => c.dataset.label + ': ' + rupiah(c.parsed.y) } } },
            scales: { y: { ticks: { callback: v => 'Rp ' + (v / 1000) + 'k' } } }
        }
    });
    new Chart(document.getElementById('chartOkupansi'), {
        type: 'doughnut',
        data: {
            labels: ['Terisi', 'Kosong', 'Maintenance'],
            datasets: [{ data: [{{ $terisi }}, {{ $kosong }}, {{ $maintenance }}], backgroundColor: ['#10b981', '#f59e0b', '#ef4444'], borderWidth: 0 }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endpush
