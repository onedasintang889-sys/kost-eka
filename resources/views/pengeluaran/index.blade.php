@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Pengeluaran')
@section('subtitle', $daftar->total() . ' catatan')

@php $bisaUbah = auth()->user()->canWrite(); @endphp

@section('actions')
    @if($bisaUbah)
        <a href="{{ route('pengeluaran.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Pengeluaran</a>
    @endif
@endsection

@section('content')
<div class="card mb-3"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-6"><input type="search" name="q" value="{{ $cari }}" class="form-control" placeholder="Cari kategori atau keterangan"></div>
        <div class="col-md-4">
            <select name="kategori" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach(\App\Models\Pengeluaran::KATEGORI as $k)<option value="{{ $k }}" @selected($kategori === $k)>{{ $k }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-outline-primary w-100"><i class="bi bi-search"></i> Cari</button></div>
    </form>
</div></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Tanggal</th><th>Kategori</th><th>Jumlah</th><th>Keterangan</th>@if($bisaUbah)<th class="text-end">Aksi</th>@endif</tr></thead>
            <tbody>
            @forelse($daftar as $p)
                <tr>
                    <td>{{ Fmt::tanggal($p->tanggal) }}</td>
                    <td><span class="badge bg-warning text-dark"><i class="bi {{ \App\Models\Pengeluaran::IKON[$p->kategori] ?? 'bi-receipt' }}"></i> {{ $p->kategori }}</span></td>
                    <td class="fw-bold text-danger">{{ Fmt::rupiah($p->jumlah) }}</td>
                    <td class="small text-secondary">{{ $p->ket ?: '-' }}</td>
                    @if($bisaUbah)
                        <td class="text-end text-nowrap">
                            <a href="{{ route('pengeluaran.edit', $p) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('pengeluaran.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Yakin hapus pengeluaran ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-5">Belum ada pengeluaran</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $daftar->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
