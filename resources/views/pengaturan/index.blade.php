@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Pengaturan')

@php $bisaUbah = auth()->user()->canWrite(); @endphp

@section('content')
<div class="row g-3">
    @if($bisaUbah)
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-header">Info Kost</div><div class="card-body">
            <form method="POST" action="{{ route('pengaturan.info') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Nama Kost</label>
                    <input type="text" name="namaKost" class="form-control @error('namaKost') is-invalid @enderror" value="{{ old('namaKost', $namaKost) }}">
                    @error('namaKost')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label">Harga Sewa Standar (Rp)</label>
                    <input type="number" name="hargaSewa" min="0" class="form-control @error('hargaSewa') is-invalid @enderror" value="{{ old('hargaSewa', $hargaSewa) }}">
                    @error('hargaSewa')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label">Alamat</label>
                    <textarea name="alamat" rows="3" class="form-control">{{ old('alamat', $alamat) }}</textarea></div>
                <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            </form>
        </div></div>
    </div>
    @endif

    <div class="col-lg-6">
        <div class="card h-100"><div class="card-header">Ganti Password</div><div class="card-body">
            <form method="POST" action="{{ route('pengaturan.password') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Password Lama</label>
                    <input type="password" name="password_lama" class="form-control @error('password_lama') is-invalid @enderror" autocomplete="current-password">
                    @error('password_lama')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label">Password Baru</label>
                    <input type="password" name="password_baru" class="form-control @error('password_baru') is-invalid @enderror" autocomplete="new-password">
                    @error('password_baru')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_baru_confirmation" class="form-control" autocomplete="new-password"></div>
                <button class="btn btn-primary"><i class="bi bi-key"></i> Ubah Password</button>
            </form>
        </div></div>
    </div>

    @if($bisaUbah)
    <div class="col-12">
        <div class="card"><div class="card-header d-flex flex-wrap align-items-center gap-2">
            <span class="me-auto">Backup dan Restore</span>
            <form method="POST" action="{{ route('pengaturan.backup') }}">@csrf<button class="btn btn-sm btn-primary"><i class="bi bi-cloud-arrow-up"></i> Backup Sekarang</button></form>
            <a href="{{ route('pengaturan.ekspor') }}" class="btn btn-sm btn-success"><i class="bi bi-download"></i> Export JSON</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('pengaturan.impor') }}" enctype="multipart/form-data" class="row g-2 mb-4"
                  onsubmit="return confirm('Import akan menimpa semua data kamar, penghuni, pembayaran, dan pengeluaran. Lanjutkan?')">
                @csrf
                <div class="col-md-8"><input type="file" name="file" accept=".json,application/json" class="form-control @error('file') is-invalid @enderror" required>
                    @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-4"><button class="btn btn-outline-primary w-100"><i class="bi bi-upload"></i> Import JSON</button></div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>File</th><th>Ukuran</th><th>Waktu</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                    @forelse($backups as $b)
                        <tr>
                            <td class="small">{{ $b['nama'] }}</td>
                            <td>{{ number_format($b['ukuran'] / 1024, 1) }} KB</td>
                            <td>{{ $b['waktu'] }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('pengaturan.pulihkan') }}" class="d-inline"
                                      onsubmit="return confirm('Pulihkan data dari backup ini? Data saat ini akan dibackup otomatis terlebih dahulu.')">
                                    @csrf <input type="hidden" name="filename" value="{{ $b['nama'] }}">
                                    <button class="btn btn-sm btn-outline-warning">Restore</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-3">Belum ada backup</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <p class="small text-secondary mt-3 mb-0">Backup otomatis dibuat sekali sehari saat ada yang login. Maksimal 10 file disimpan. Foto KTP dan data pengguna tidak ikut dibackup.</p>
        </div></div>
    </div>
    @endif

    @if(auth()->user()->isOwner())
    <div class="col-12">
        <div class="card border-danger"><div class="card-header text-danger">Zona Berbahaya</div><div class="card-body">
            <p class="mb-3">Reset menghapus semua kamar, penghuni, pembayaran, dan pengeluaran, lalu mengisi ulang daftar kamar bawaan. Backup otomatis dibuat sebelum reset.</p>
            <form method="POST" action="{{ route('pengaturan.reset') }}" class="row g-2" onsubmit="return confirm('Yakin reset database?')">
                @csrf
                <div class="col-md-5"><input type="text" name="konfirmasi" class="form-control" placeholder="Ketik RESET untuk konfirmasi" autocomplete="off"></div>
                <div class="col-md-3"><button class="btn btn-danger w-100"><i class="bi bi-exclamation-octagon"></i> Reset Database</button></div>
            </form>
        </div></div>
    </div>
    @endif
</div>
@endsection
