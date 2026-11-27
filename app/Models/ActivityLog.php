<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $fillable = ['user', 'ip', 'action', 'detail'];

    public static function catat(string $action, string $detail = ''): void
    {
        try {
            static::create([
                'user' => Auth::user()->username ?? 'guest',
                'ip' => request()->ip(),
                'action' => $action,
                'detail' => $detail,
            ]);
        } catch (\Throwable $e) {
            // Log gagal tidak boleh menghentikan proses utama
        }
    }
}
