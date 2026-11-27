<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penghuni extends Model
{
    protected $table = 'penghuni';

    protected $fillable = [
        'nama', 'hp', 'nik', 'kerja', 'kamar_id', 'masuk', 'status', 'catatan', 'foto_ktp',
    ];

    protected function casts(): array
    {
        return ['masuk' => 'date'];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'penghuni_id');
    }
}
