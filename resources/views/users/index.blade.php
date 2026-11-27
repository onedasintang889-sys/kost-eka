@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Pengguna')
@section('subtitle', 'Kelola akun yang bisa masuk ke sistem')

@section('actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
@endsection

@section('content')
@php $warna = ['owner' => 'bg-primary', 'admin' => 'bg-info text-dark', 'viewer' => 'bg-warning text-dark']; @endphp
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Pengguna</th><th>Username</th><th>Role</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @foreach($daftar as $u)
                <tr>
                    <td><div class="d-flex align-items-center gap-2"><div class="avatar">{{ Fmt::inisial($u->name) }}</div><span class="fw-semibold">{{ $u->name }}</span></div></td>
                    <td>{{ $u->username }}</td>
                    <td><span class="badge {{ $warna[$u->role] ?? 'bg-secondary' }} text-capitalize">{{ $u->role }}</span></td>
                    <td>{{ Fmt::tanggal($u->created_at) }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus user {{ e($u->username) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<p class="small text-secondary mt-3 mb-0">
    <strong>Owner</strong>: akses penuh termasuk pengguna dan reset. <strong>Admin</strong>: mengelola data, backup, dan log. <strong>Viewer</strong>: hanya melihat.
</p>
@endsection
