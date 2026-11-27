@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Data Penghuni')
@section('subtitle', $daftar->total() . ' penghuni')

@php $bisaUbah = auth()->user()->canWrite(); @endphp

@section('actions')
    @if($bisaUbah)
        <a href="{{ route('penghuni.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Penghuni</a>
    @endif
@endsection

@section('content')
<div class="card mb-3"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-6">
            <input type="search" name="q" value="{{ $cari }}" class="form-control" placeholder="Cari nama, No. HP, atau NIK">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Aktif" @selected($status === 'Aktif')>Aktif</option>
                <option value="Keluar" @selected($status === 'Keluar')>Keluar</option>
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="bi bi-search"></i> Cari</button></div>
    </form>
</div></div>

<form method="POST" action="{{ route('penghuni.hapus-massal') }}" id="formMassal"
      onsubmit="return confirm('Yakin hapus penghuni terpilih? Semua data pembayarannya juga akan terhapus.')">
    @csrf
    <div class="card">
        @if($bisaUbah)
            <div class="card-header d-flex align-items-center gap-2 no-print">
                <button class="btn btn-sm btn-danger" id="btnMassal" disabled><i class="bi bi-trash"></i> Hapus terpilih (<span id="jmlPilih">0</span>)</button>
            </div>
        @endif
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr>
                    @if($bisaUbah)<th style="width:40px"><input type="checkbox" class="form-check-input" id="pilihSemua"></th>@endif
                    <th>Penghuni</th><th>No. HP</th><th>Kamar</th><th>Tgl Masuk</th>@if($bisaUbah)<th>KTP</th>@endif<th>Status</th>@if($bisaUbah)<th class="text-end">Aksi</th>@endif
                </tr></thead>
                <tbody>
                @forelse($daftar as $p)
                    <tr>
                        @if($bisaUbah)<td><input type="checkbox" class="form-check-input pilih" name="ids[]" value="{{ $p->id }}"></td>@endif
                        <td><div class="d-flex align-items-center gap-2"><div class="avatar">{{ Fmt::inisial($p->nama) }}</div>
                            <div><div class="fw-semibold">{{ $p->nama }}</div><div class="small text-secondary">{{ $p->kerja ?: '-' }}</div></div></div></td>
                        <td>{{ $p->hp }}</td>
                        <td><strong>{{ $p->kamar?->nomor ?? '-' }}</strong> <span class="small text-secondary">{{ $p->kamar?->lantai }}</span></td>
                        <td>{{ Fmt::tanggal($p->masuk) }}</td>
                        @if($bisaUbah)
                            <td>@if($p->foto_ktp)<a href="{{ route('penghuni.ktp', $p) }}" target="_blank" class="small">Lihat</a>@else<span class="text-secondary small">-</span>@endif</td>
                        @endif
                        <td><span class="badge {{ $p->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">{{ $p->status }}</span></td>
                        @if($bisaUbah)
                            <td class="text-end text-nowrap">
                                <a href="{{ route('penghuni.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <button type="submit" class="btn btn-sm btn-outline-danger" form="hapus-{{ $p->id }}"
                                        onclick="return confirm({{ \Illuminate\Support\Js::from('Yakin hapus penghuni ' . $p->nama . '? Semua data pembayarannya juga akan terhapus.') }})"><i class="bi bi-trash"></i></button>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-5">Belum ada penghuni</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $daftar->links('pagination::bootstrap-5') }}</div>
    </div>
</form>

{{-- Form hapus satuan diletakkan di luar form massal supaya tidak bersarang --}}
@if($bisaUbah)
    @foreach($daftar as $p)
        <form id="hapus-{{ $p->id }}" method="POST" action="{{ route('penghuni.destroy', $p) }}" class="d-none">@csrf @method('DELETE')</form>
    @endforeach
@endif
@endsection

@if($bisaUbah)
@push('scripts')
<script>
    const cek = () => [...document.querySelectorAll('.pilih')];
    const ubah = () => {
        const n = cek().filter(c => c.checked).length;
        document.getElementById('jmlPilih').textContent = n;
        document.getElementById('btnMassal').disabled = n === 0;
    };
    document.getElementById('pilihSemua')?.addEventListener('change', e => { cek().forEach(c => c.checked = e.target.checked); ubah(); });
    cek().forEach(c => c.addEventListener('change', ubah));
</script>
@endpush
@endif
