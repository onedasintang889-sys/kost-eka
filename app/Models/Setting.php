<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Penyimpanan key-value sederhana untuk info kost (namaKost, hargaSewa, alamat)
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function ambil(string $key, $default = null)
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    public static function simpan(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
