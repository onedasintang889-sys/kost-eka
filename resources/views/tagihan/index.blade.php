@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Tagihan')
@section('subtitle', 'Periode ' . Fmt::bulan($bulanIni))

@php $bisaUbah = auth()->user()->canWrite(); @endphp

@section('actions')
    @if($bisaUbah)
        <form method="POST" action="{{ route('tagihan.generate') }}" onsubmit="return confirm('Buat tagihan bulan {{ Fmt::bulan($bulanIni) }} untuk semua penghuni aktif yang belum punya tagihan?')">
            @csrf
            <button class="btn btn-primary"><i class="bi bi-magic"></i> Generate Tagihan Bulan Ini</button>
        </form>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Penghuni</th><th>Kamar</th><th>Jumlah Tagihan</th><th>Status</th>@if($bisaUbah)<th class="text-end">Aksi</th>@endif</tr></thead>
            <tbody>
            @forelse($aktif as $p)
                @php
                    $t = $tagihan->get($p->id)?->first();
                    $status = $t?->status ?? 'Belum Dibuat';
                    $warna = $status === 'Lunas' ? 'bg-success' : ($status === 'Belum Lunas' ? 'bg-danger' : 'bg-warning text-dark');
                @endphp
                <tr>
                    <td><div class="d-flex align-items-center gap-2"><div class="avatar">{{ Fmt::inisial($p->nama) }}</div>
                        <div><div class="fw-semibold">{{ $p->nama }}</div><div class="small text-secondary">{{ $p->hp ?: '-' }}</div></div></div></td>
                    <td><strong>{{ $p->kamar?->nomor ?? '-' }}</strong> <span class="small text-secondary">{{ $p->kamar?->lantai }}</span></td>
                    <td class="fw-bold">{{ Fmt::rupiah($t?->jumlah ?? $p->kamar?->harga ?? 0) }}</td>
                    <td><span class="badge {{ $warna }}">{{ $status }}</span></td>
                    @if($bisaUbah)
                        <td class="text-end text-nowrap">
                            @if($status === 'Belum Lunas')
                                <a href="{{ route('tagihan.wa', $p) }}" target="_blank" class="btn btn-sm btn-success" title="Kirim WA"><i class="bi bi-whatsapp"></i></a>
                            @endif
                            @if($t)
                                <a href="{{ route('pembayaran.edit', $t) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                            @else
                                <form method="POST" action="{{ route('tagihan.buat', $p) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success"><i class="bi bi-plus-lg"></i> Buat</button>
                                </form>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-5">Belum ada penghuni aktif</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
