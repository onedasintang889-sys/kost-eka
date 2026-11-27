<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = ['penghuni_id', 'bulan', 'jumlah', 'tanggal', 'metode', 'status', 'ket'];

    public const METODE = ['Tunai', 'Transfer', 'E-Wallet'];

    public const STATUS = ['Lunas', 'Belum Lunas'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class, 'penghuni_id');
    }
}
