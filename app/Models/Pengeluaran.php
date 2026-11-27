<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $table = 'pengeluaran';

    protected $fillable = ['tanggal', 'kategori', 'jumlah', 'ket'];

    public const KATEGORI = ['Listrik', 'Air', 'Kebersihan', 'Perbaikan', 'Internet', 'Lainnya'];

    public const IKON = [
        'Listrik' => 'bi-lightning-charge', 'Air' => 'bi-droplet', 'Kebersihan' => 'bi-stars',
        'Perbaikan' => 'bi-wrench', 'Internet' => 'bi-wifi', 'Lainnya' => 'bi-receipt',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    // Filter rentang bulan "YYYY-MM" (inklusif). Batas akhir memakai "< tanggal 1 bulan berikutnya"
    // supaya data di tanggal terakhir bulan tetap terhitung walau tersimpan dengan jam (SQLite).
    // Kosongkan $dari atau $sampai (null) bila batasnya tidak dipakai.
    public function scopeAntaraBulan(Builder $query, ?string $dari, ?string $sampai): Builder
    {
        return $query
            ->when($dari, fn ($q) => $q->where('tanggal', '>=', self::awalBulan($dari)->toDateString()))
            ->when($sampai, fn ($q) => $q->where('tanggal', '<', self::awalBulan($sampai)->addMonth()->toDateString()));
    }

    private static function awalBulan(string $ym): Carbon
    {
        return Carbon::createFromFormat('Y-m-d', $ym.'-01')->startOfDay();
    }
}
