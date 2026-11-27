@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Laporan Keuangan')
@section('subtitle', ($dari || $sampai) ? 'Periode ' . ($dari ? Fmt::bulan($dari) : 'awal') . ' sampai ' . ($sampai ? Fmt::bulan($sampai) : 'sekarang') : 'Semua periode')

@section('actions')
    <a href="{{ route('laporan.csv', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-success"><i class="bi bi-filetype-csv"></i> Export CSV</a>
    <button type="button" class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / PDF</button>
@endsection

@section('content')
<div class="card mb-3 no-print"><div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label">Dari bulan</label><input type="month" name="dari" value="{{ $dari }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Sampai bulan</label><input type="month" name="sampai" value="{{ $sampai }}" class="form-control"></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Terapkan</button></div>
        <div class="col-md-2"><a href="{{ route('laporan.index') }}" class="btn btn-light w-100">Reset</a></div>
    </form>
</div></div>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="stat-card"><h6>Total Pemasukan</h6><div class="val text-success">{{ Fmt::rupiah($totalMasuk) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><h6>Total Pengeluaran</h6><div class="val text-danger">{{ Fmt::rupiah($totalKeluar) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><h6>Laba Bersih</h6><div class="val">{{ Fmt::rupiah($totalMasuk - $totalKeluar) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><h6>Total Transaksi</h6><div class="val">{{ $jumlahTransaksi }}</div></div></div>
</div>

<div class="card mb-3">
    <div class="card-header">Rekap Per Bulan</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Bulan</th><th>Pemasukan</th><th>Pengeluaran</th><th>Laba</th><th>Transaksi</th></tr></thead>
            <tbody>
            @forelse($rekap as $bln => $r)
                @php $masuk = $r['pemasukan'] ?? 0; $keluar = $r['pengeluaran'] ?? 0; $laba = $masuk - $keluar; @endphp
                <tr>
                    <td class="fw-semibold">{{ Fmt::bulan($bln) }}</td>
                    <td class="text-success fw-semibold">{{ Fmt::rupiah($masuk) }}</td>
                    <td class="text-danger fw-semibold">{{ Fmt::rupiah($keluar) }}</td>
                    <td class="fw-bold {{ $laba >= 0 ? 'text-success' : 'text-danger' }}">{{ Fmt::rupiah($laba) }}</td>
                    <td>{{ $r['transaksi'] ?? 0 }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada data</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">Pengeluaran Per Kategori</div>
    <div class="card-body">
        @forelse($perKategori as $kat => $nilai)
            @php $persen = $totalKeluar ? (int) round($nilai / $totalKeluar * 100) : 0; @endphp
            <div class="mb-3">
                <div class="d-flex justify-content-between small mb-1">
                    <span class="fw-semibold">{{ $kat }}</span><span class="text-secondary">{{ Fmt::rupiah($nilai) }} ({{ $persen }}%)</span>
                </div>
                <div class="progress" style="height:8px"><div class="progress-bar" style="width:{{ $persen }}%;background:#6366f1"></div></div>
            </div>
        @empty
            <p class="text-center text-secondary mb-0">Belum ada pengeluaran</p>
        @endforelse
    </div>
</div>
@endsection
