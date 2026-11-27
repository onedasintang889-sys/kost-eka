<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

// Dipanggil saat server start (docker/start.sh). Aman dijalankan berulang:
// data awal hanya diisi bila belum ada user sama sekali.
Artisan::command('kost:siapkan', function () {
    if (User::query()->exists()) {
        $this->info('Data awal sudah ada, dilewati.');
    } else {
        $this->call('db:seed', ['--force' => true]);
    }

    // Lupa password admin: isi variabel ADMIN_RESET_PASSWORD di Railway, deploy ulang,
    // login, lalu HAPUS variabel itu (selama masih ada, password di-reset setiap server start).
    $baru = getenv('ADMIN_RESET_PASSWORD');
    if (is_string($baru) && $baru !== '') {
        User::updateOrCreate(
            ['username' => 'admin'],
            ['name' => 'Administrator', 'email' => 'admin@kosteka.local', 'role' => 'owner', 'password' => $baru]
        );
        $this->warn('Password admin direset dari ADMIN_RESET_PASSWORD. Hapus variabel ini setelah berhasil login.');
    }
})->purpose('Isi data awal (admin, pengaturan, kamar) jika database masih kosong');
