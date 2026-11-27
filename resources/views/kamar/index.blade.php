@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Data Kamar')
@section('subtitle', $daftar->count() . ' kamar ditampilkan')

@section('actions')
    @if(auth()->user()->canWrite())
        <a href="{{ route('kamar.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kamar</a>
    @endif
@endsection

@section('content')
@php $ikon = ['Standar' => 'bi-house', 'Deluxe' => 'bi-star', 'Premium' => 'bi-award', 'VIP' => 'bi-gem']; @endphp

<div class="d-flex flex-wrap gap-2 mb-3">
    @foreach(['Semua', 'Lantai 1', 'Lantai 2', 'Terisi', 'Kosong', 'Maintenance'] as $f)
        <a href="{{ route('kamar.index', ['filter' => $f]) }}"
           class="btn btn-sm {{ $filter === $f ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $f }}</a>
    @endforeach
</div>

<div class="row g-3">
@forelse($daftar as $k)
    <div class="col-6 col-md-4 col-xl-3">
        <div class="room-card {{ strtolower($k->status) }}">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="room-num">{{ $k->nomor }}</div>
                    <div class="small text-secondary"><i class="bi bi-layers"></i> {{ $k->lantai }}</div>
                </div>
                <span class="badge text-bg-light"><i class="bi {{ $ikon[$k->tipe] ?? 'bi-house' }}"></i> {{ $k->tipe }}</span>
            </div>
            <div class="fw-bold mt-2">{{ Fmt::rupiah($k->harga) }}</div>
            <div class="small mt-1">
                <span class="badge {{ $k->status === 'Terisi' ? 'bg-success' : ($k->status === 'Kosong' ? 'bg-warning text-dark' : 'bg-danger') }}">{{ $k->status }}</span>
            </div>
            @if($k->penghuniAktif)
                <div class="small mt-2 text-truncate"><i class="bi bi-person"></i> {{ $k->penghuniAktif->nama }}</div>
            @endif
            @if($k->fasilitas)
                <div class="small text-secondary mt-2" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $k->fasilitas }}</div>
            @endif
            @if(auth()->user()->canWrite())
                <div class="d-flex gap-1 mt-3">
                    <a href="{{ route('kamar.edit', $k) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('kamar.destroy', $k) }}" onsubmit="return confirm('Yakin hapus kamar {{ $k->nomor }} ({{ $k->lantai }})?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="col-12"><div class="card card-body text-center text-secondary py-5">Belum ada kamar dengan filter ini</div></div>
@endforelse
</div>
@endsection
