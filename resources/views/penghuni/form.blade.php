@extends('layouts.app')
@section('title', $penghuni->exists ? 'Edit Penghuni' : 'Tambah Penghuni')

@section('content')
<div class="card" style="max-width:820px">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $penghuni->exists ? route('penghuni.update', $penghuni) : route('penghuni.store') }}">
            @csrf
            @if($penghuni->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $penghuni->nama) }}">
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. HP <span class="text-danger">*</span></label>
                    <input type="text" name="hp" class="form-control @error('hp') is-invalid @enderror" value="{{ old('hp', $penghuni->hp) }}" placeholder="08xxxxxxxxxx">
                    @error('hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. KTP</label>
                    <input type="text" name="nik" maxlength="16" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik', $penghuni->nik) }}" placeholder="16 digit">
                    @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Pekerjaan</label>
                    <input type="text" name="kerja" class="form-control" value="{{ old('kerja', $penghuni->kerja) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Kamar <span class="text-danger">*</span></label>
                    <select name="kamar_id" class="form-select @error('kamar_id') is-invalid @enderror">
                        <option value="">- Pilih Kamar -</option>
                        @foreach($daftarKamar as $k)
                            <option value="{{ $k->id }}" @selected((string) old('kamar_id', $penghuni->kamar_id) === (string) $k->id)>
                                {{ $k->nomor }} - {{ $k->lantai }} [{{ $k->tipe }}]{{ $k->penghuniAktif ? ' (Terisi: ' . $k->penghuniAktif->nama . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('kamar_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" name="masuk" class="form-control @error('masuk') is-invalid @enderror" value="{{ old('masuk', $penghuni->masuk?->format('Y-m-d')) }}">
                    @error('masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach(['Aktif', 'Keluar'] as $s)
                            <option value="{{ $s }}" @selected(old('status', $penghuni->status) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" rows="2" class="form-control">{{ old('catatan', $penghuni->catatan) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Foto KTP</label>
                    <input type="file" name="foto_ktp" accept="image/*" class="form-control @error('foto_ktp') is-invalid @enderror">
                    <div class="form-text">Gambar maksimal 2MB. File disimpan privat dan hanya bisa dilihat owner dan admin.</div>
                    @error('foto_ktp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if($penghuni->foto_ktp)
                        <div class="mt-2">
                            <a href="{{ route('penghuni.ktp', $penghuni) }}" target="_blank">Lihat foto saat ini</a>
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" name="hapus_ktp" value="1" id="hapusKtp">
                                <label class="form-check-label" for="hapusKtp">Hapus foto KTP</label>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('penghuni.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
