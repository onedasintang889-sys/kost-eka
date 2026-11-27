@extends('layouts.app')
@section('title', $pembayaran->exists ? 'Edit Pembayaran' : 'Tambah Pembayaran')

@section('content')
<div class="card" style="max-width:720px">
    <div class="card-body">
        <form method="POST" action="{{ $pembayaran->exists ? route('pembayaran.update', $pembayaran) : route('pembayaran.store') }}">
            @csrf
            @if($pembayaran->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Penghuni <span class="text-danger">*</span></label>
                    <select name="penghuni_id" id="penghuni" class="form-select @error('penghuni_id') is-invalid @enderror">
                        <option value="">- Pilih Penghuni -</option>
                        @foreach($daftarPenghuni as $p)
                            <option value="{{ $p->id }}" data-harga="{{ $p->kamar?->harga }}"
                                @selected((string) old('penghuni_id', $pembayaran->penghuni_id) === (string) $p->id)>
                                {{ $p->nama }} - {{ $p->kamar?->nomor }} ({{ $p->kamar?->lantai }})
                            </option>
                        @endforeach
                    </select>
                    @error('penghuni_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bulan Tagihan <span class="text-danger">*</span></label>
                    <input type="month" name="bulan" class="form-control @error('bulan') is-invalid @enderror" value="{{ old('bulan', $pembayaran->bulan) }}">
                    @error('bulan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah" id="jumlah" min="0" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', $pembayaran->jumlah) }}">
                    @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Bayar</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $pembayaran->tanggal?->format('Y-m-d')) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Metode</label>
                    <select name="metode" class="form-select">
                        @foreach(\App\Models\Pembayaran::METODE as $m)
                            <option value="{{ $m }}" @selected(old('metode', $pembayaran->metode) === $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach(\App\Models\Pembayaran::STATUS as $s)
                            <option value="{{ $s }}" @selected(old('status', $pembayaran->status) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="ket" rows="2" class="form-control">{{ old('ket', $pembayaran->ket) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('pembayaran.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Memilih penghuni otomatis mengisi jumlah sesuai harga kamarnya
    document.getElementById('penghuni').addEventListener('change', function () {
        const harga = this.options[this.selectedIndex].dataset.harga;
        if (harga) document.getElementById('jumlah').value = harga;
    });
</script>
@endpush
