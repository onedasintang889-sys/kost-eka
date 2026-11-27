<?php

namespace App\Support;

use Carbon\Carbon;

// Helper format tampilan: rupiah, tanggal, bulan, dll.
class Fmt
{
    public static function rupiah($n): string
    {
        return 'Rp '.number_format((int) $n, 0, ',', '.');
    }

    public static function tanggal($d): string
    {
        return $d ? Carbon::parse($d)->translatedFormat('d M Y') : '-';
    }

    public static function tanggalLengkap($d): string
    {
        return $d ? Carbon::parse($d)->translatedFormat('d F Y') : '-';
    }

    // "2026-10" menjadi "Oktober 2026"
    public static function bulan(?string $ym): string
    {
        return $ym ? Carbon::createFromFormat('Y-m-d', $ym.'-01')->translatedFormat('F Y') : '-';
    }

    public static function inisial(?string $nama): string
    {
        $parts = preg_split('/\s+/', trim((string) $nama));
        $hasil = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $hasil .= mb_strtoupper(mb_substr($p, 0, 1));
        }

        return $hasil ?: '?';
    }

    public static function nomorKwitansi($id): string
    {
        return 'KW-'.str_pad((string) $id, 6, '0', STR_PAD_LEFT);
    }

    // 0812... menjadi 62812... untuk tautan wa.me
    public static function nomorWa(?string $hp): string
    {
        return preg_replace('/\D/', '', preg_replace('/^0/', '62', (string) $hp));
    }
}
