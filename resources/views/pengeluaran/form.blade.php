@extends('layouts.app')
@section('title', $pengeluaran->exists ? 'Edit Pengeluaran' : 'Tambah Pengeluaran')

@section('content')
<div class="card" style="max-width:620px">
    <div class="card-body">
        <form method="POST" action="{{ $pengeluaran->exists ? route('pengeluaran.update', $pengeluaran) : route('pengeluaran.store') }}">
            @csrf
            @if($pengeluaran->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $pengeluaran->tanggal?->format('Y-m-d')) }}">
                    @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" class="form-select">
                        @foreach(\App\Models\Pengeluaran::KATEGORI as $k)
                            <option value="{{ $k }}" @selected(old('kategori', $pengeluaran->kategori) === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah" min="0" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', $pengeluaran->jumlah) }}" placeholder="Contoh: 200000">
                    @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="ket" rows="2" class="form-control">{{ old('ket', $pengeluaran->ket) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('pengeluaran.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
