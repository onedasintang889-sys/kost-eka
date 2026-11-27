<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kamar extends Model
{
    protected $table = 'kamar';

    protected $fillable = ['nomor', 'lantai', 'tipe', 'harga', 'fasilitas', 'status'];

    public const LANTAI = ['Lantai 1', 'Lantai 2'];

    public const TIPE = ['Standar', 'Deluxe', 'Premium', 'VIP'];

    public const STATUS = ['Kosong', 'Terisi', 'Maintenance'];

    public function penghuni(): HasMany
    {
        return $this->hasMany(Penghuni::class, 'kamar_id');
    }

    public function penghuniAktif(): HasOne
    {
        return $this->hasOne(Penghuni::class, 'kamar_id')->where('status', 'Aktif');
    }

    // Nomor berikutnya per lantai, contoh K001 lalu K002
    public static function nomorBerikutnya(string $lantai): string
    {
        $max = static::where('lantai', $lantai)->pluck('nomor')
            ->map(fn ($n) => preg_match('/^K(\d+)$/i', $n, $m) ? (int) $m[1] : 0)
            ->max() ?? 0;

        return 'K'.str_pad($max + 1, 3, '0', STR_PAD_LEFT);
    }

    // Status kamar mengikuti ada tidaknya penghuni aktif (kecuali sedang Maintenance)
    public static function sinkronStatus(?int $kamarId): void
    {
        if (! $kamarId) {
            return;
        }
        $kamar = static::find($kamarId);
        if (! $kamar || $kamar->status === 'Maintenance') {
            return;
        }
        $kamar->status = Penghuni::where('kamar_id', $kamarId)->where('status', 'Aktif')->exists()
            ? 'Terisi' : 'Kosong';
        $kamar->save();
    }
}
