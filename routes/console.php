<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

// Dipanggil saat server start (docker/start.sh). Aman dijalankan berulang:
// data awal hanya diisi bila belum ada user sama sekali.
Artisan::command('kost:siapkan', function () {
    if (User::query()->exists()) {
        $this->info('Data awal sudah ada, dilewati.');

        return;
    }

    $this->call('db:seed', ['--force' => true]);
})->purpose('Isi data awal (admin, pengaturan, kamar) jika database masih kosong');
