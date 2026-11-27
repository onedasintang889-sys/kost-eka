@extends('layouts.app')
@section('title', $kamar->exists ? 'Edit Kamar' : 'Tambah Kamar')

@section('content')
<div class="card" style="max-width:720px">
    <div class="card-body">
        <form method="POST" action="{{ $kamar->exists ? route('kamar.update', $kamar) : route('kamar.store') }}">
            @csrf
            @if($kamar->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nomor Kamar <span class="text-danger">*</span></label>
                    <input type="text" name="nomor" class="form-control @error('nomor') is-invalid @enderror" value="{{ old('nomor', $kamar->nomor) }}" placeholder="Contoh: K001">
                    <div class="form-text">Format: K001, K002, dst (per lantai)</div>
                    @error('nomor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Lantai <span class="text-danger">*</span></label>
                    <select name="lantai" id="lantai" class="form-select">
                        @foreach(\App\Models\Kamar::LANTAI as $l)
                            <option value="{{ $l }}" @selected(old('lantai', $kamar->lantai) === $l)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tipe Kamar <span class="text-danger">*</span></label>
                    <select name="tipe" class="form-select">
                        @foreach(\App\Models\Kamar::TIPE as $t)
                            <option value="{{ $t }}" @selected(old('tipe', $kamar->tipe) === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Harga / Bulan (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga" min="0" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $kamar->harga) }}">
                    @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Fasilitas</label>
                    <textarea name="fasilitas" rows="2" class="form-control">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach(\App\Models\Kamar::STATUS as $s)
                            <option value="{{ $s }}" @selected(old('status', $kamar->status) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Status Terisi dan Kosong otomatis mengikuti data penghuni.</div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('kamar.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@unless($kamar->exists)
@push('scripts')
<script>
    // Saat lantai diganti, muat ulang form supaya nomor kamar berikutnya ikut berubah
    document.getElementById('lantai').addEventListener('change', function () {
        window.location = @json(route('kamar.create')) + '?lantai=' + encodeURIComponent(this.value);
    });
</script>
@endpush
@endunless
