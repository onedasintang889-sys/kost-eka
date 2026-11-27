@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('subtitle', '200 aktivitas terakhir')

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead><tr><th>Waktu</th><th>User</th><th>IP</th><th>Aksi</th><th>Detail</th></tr></thead>
            <tbody>
            @forelse($logs as $l)
                <tr>
                    <td class="text-nowrap">{{ $l->created_at?->format('Y-m-d H:i:s') }}</td>
                    <td>{{ $l->user }}</td>
                    <td class="small text-secondary">{{ $l->ip }}</td>
                    <td><span class="badge text-bg-secondary">{{ $l->action }}</span></td>
                    <td class="small">{{ $l->detail }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada aktivitas</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
