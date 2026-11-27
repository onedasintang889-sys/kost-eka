@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Pembayaran')
@section('subtitle', $daftar->total() . ' transaksi')

@php $bisaUbah = auth()->user()->canWrite(); @endphp

@section('actions')
    @if($bisaUbah)
        <a href="{{ route('pembayaran.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Pembayaran</a>
    @endif
@endsection

@section('content')
<div class="card mb-3"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-5"><input type="search" name="q" value="{{ $cari }}" class="form-control" placeholder="Cari nama penghuni"></div>
        <div class="col-md-3">
            <select name="bulan" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Bulan</option>
                @foreach($daftarBulan as $b)<option value="{{ $b }}" @selected($bulan === $b)>{{ Fmt::bulan($b) }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach(\App\Models\Pembayaran::STATUS as $s)<option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-outline-primary w-100"><i class="bi bi-search"></i> Cari</button></div>
    </form>
</div></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Penghuni</th><th>Bulan</th><th>Jumlah</th><th>Tgl Bayar</th><th>Metode</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($daftar as $b)
                <tr>
                    <td><div class="d-flex align-items-center gap-2"><div class="avatar">{{ Fmt::inisial($b->penghuni?->nama) }}</div>
                        <div><div class="fw-semibold">{{ $b->penghuni?->nama ?? 'N/A' }}</div>
                        <div class="small text-secondary">{{ $b->penghuni?->kamar ? $b->penghuni->kamar->nomor . ' - ' . $b->penghuni->kamar->lantai : '' }}</div></div></div></td>
                    <td class="fw-semibold">{{ Fmt::bulan($b->bulan) }}</td>
                    <td class="fw-bold text-success">{{ Fmt::rupiah($b->jumlah) }}</td>
                    <td>{{ Fmt::tanggal($b->tanggal) }}</td>
                    <td><span class="badge text-bg-info">{{ $b->metode }}</span></td>
                    <td><span class="badge {{ $b->status === 'Lunas' ? 'bg-success' : 'bg-danger' }}">{{ $b->status }}</span></td>
                    <td class="text-end text-nowrap">
                        @if($bisaUbah)
                            <a href="{{ route('pembayaran.wa', $b) }}" target="_blank" class="btn btn-sm btn-success" title="Kirim WA"><i class="bi bi-whatsapp"></i></a>
                        @endif
                        <a href="{{ route('pembayaran.kwitansi', $b) }}" target="_blank" class="btn btn-sm btn-info text-white" title="Kwitansi"><i class="bi bi-receipt"></i></a>
                        @if($bisaUbah)
                            <a href="{{ route('pembayaran.edit', $b) }}" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('pembayaran.destroy', $b) }}" class="d-inline" onsubmit="return confirm('Yakin hapus data pembayaran ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-5">Belum ada pembayaran</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $daftar->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
