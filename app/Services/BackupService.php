<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

// Backup dan restore data kost dalam bentuk file JSON (tabel users dan log tidak ikut).
class BackupService
{
    public const MAX_BACKUPS = 10;

    public const MAX_DAYS = 30;

    // Urutan induk ke anak, dipakai saat restore
    private const TABEL = ['settings', 'kamar', 'penghuni', 'pembayaran', 'pengeluaran'];

    private function disk()
    {
        return Storage::disk('local');
    }

    public function ekspor(): array
    {
        $data = [];
        foreach (self::TABEL as $tabel) {
            $data[$tabel] = DB::table($tabel)->get()->map(fn ($r) => (array) $r)->all();
        }

        return $data;
    }

    public function buat(string $prefix = 'manual'): string
    {
        $nama = 'backup_'.now()->format('Y-m-d_H-i-s').'_'.$prefix.'.json';
        $this->disk()->put('backups/'.$nama, json_encode($this->ekspor(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->bersihkan();

        return $nama;
    }

    // Satu backup otomatis per hari, dipanggil saat login
    public function otomatisHarian(): void
    {
        $hariIni = 'backups/backup_'.now()->format('Y-m-d').'_';
        foreach ($this->disk()->files('backups') as $f) {
            if (str_starts_with($f, $hariIni) && str_ends_with($f, '_auto.json')) {
                return;
            }
        }
        $this->buat('auto');
    }

    public function daftar(): array
    {
        $hasil = [];
        foreach ($this->disk()->files('backups') as $f) {
            if (! preg_match('/^backups\/backup_[A-Za-z0-9_\-]+\.json$/', $f)) {
                continue;
            }
            $hasil[] = [
                'nama' => basename($f),
                'ukuran' => $this->disk()->size($f),
                'waktu' => date('Y-m-d H:i:s', $this->disk()->lastModified($f)),
            ];
        }
        usort($hasil, fn ($a, $b) => strcmp($b['nama'], $a['nama']));

        return $hasil;
    }

    private function bersihkan(): void
    {
        $files = collect($this->disk()->files('backups'))->sort()->values();
        if ($files->count() > self::MAX_BACKUPS) {
            foreach ($files->take($files->count() - self::MAX_BACKUPS) as $f) {
                $this->disk()->delete($f);
            }
        }
        $batas = time() - self::MAX_DAYS * 86400;
        foreach ($this->disk()->files('backups') as $f) {
            if ($this->disk()->lastModified($f) < $batas) {
                $this->disk()->delete($f);
            }
        }
    }

    // Validasi struktur data sebelum dipulihkan. Mengembalikan pesan error atau null.
    public function validasi($data): ?string
    {
        if (! is_array($data)) {
            return 'Data bukan JSON yang valid';
        }
        foreach (['kamar', 'penghuni', 'pembayaran', 'pengeluaran'] as $kunci) {
            if (! isset($data[$kunci]) || ! is_array($data[$kunci])) {
                return "Field '$kunci' tidak valid";
            }
            if (count($data[$kunci]) > 10000) {
                return "Field '$kunci' terlalu banyak";
            }
        }

        return null;
    }

    // Foreign key dimatikan di luar transaksi (SQLite mengabaikan perintah ini di dalam transaksi).
    // Urutan hapus anak→induk dan isi induk→anak tetap dijaga agar data konsisten.
    public function pulihkanDariArray(array $data): void
    {
        Schema::disableForeignKeyConstraints();
        try {
            DB::transaction(function () use ($data) {
                foreach (array_reverse(self::TABEL) as $tabel) {
                    DB::table($tabel)->delete();
                }
                foreach (self::TABEL as $tabel) {
                    foreach (array_chunk($data[$tabel] ?? [], 200) as $baris) {
                        DB::table($tabel)->insert($baris);
                    }
                }
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }

    public function pulihkanDariFile(string $nama): bool
    {
        if (! preg_match('/^backup_[A-Za-z0-9_\-]+\.json$/', $nama)) {
            return false;
        }
        $path = 'backups/'.$nama;
        if (! $this->disk()->exists($path)) {
            return false;
        }
        $data = json_decode($this->disk()->get($path), true);
        if ($this->validasi($data) !== null) {
            return false;
        }
        $this->buat('before_restore');
        $this->pulihkanDariArray($data);

        return true;
    }

    // Kembali ke kondisi awal: hapus semua data lalu isi ulang kamar default
    public function reset(): void
    {
        $this->buat('before_reset');
        Schema::disableForeignKeyConstraints();
        try {
            foreach (['pembayaran', 'penghuni', 'pengeluaran', 'kamar'] as $tabel) {
                DB::table($tabel)->delete();
            }
        } finally {
            Schema::enableForeignKeyConstraints();
        }
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\KamarSeeder', '--force' => true]);
    }
}
