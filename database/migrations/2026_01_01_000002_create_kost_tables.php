<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel inti Kost Eka: kamar, penghuni, pembayaran, pengeluaran.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->id();
            $table->string('nomor', 10);
            $table->string('lantai', 20);
            $table->string('tipe', 20)->default('Standar');
            $table->unsignedInteger('harga');
            $table->text('fasilitas')->nullable();
            $table->string('status', 20)->default('Kosong'); // Terisi, Kosong, Maintenance
            $table->timestamps();

            $table->unique(['nomor', 'lantai']);
        });

        Schema::create('penghuni', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('hp', 15)->unique();
            $table->string('nik', 16)->nullable()->unique();
            $table->string('kerja', 100)->nullable();
            $table->foreignId('kamar_id')->nullable()->constrained('kamar')->nullOnDelete();
            $table->date('masuk');
            $table->string('status', 10)->default('Aktif'); // Aktif, Keluar
            $table->text('catatan')->nullable();
            $table->string('foto_ktp')->nullable(); // path di storage privat
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained('penghuni')->cascadeOnDelete();
            $table->char('bulan', 7); // format YYYY-MM
            $table->unsignedInteger('jumlah');
            $table->date('tanggal')->nullable();
            $table->string('metode', 20)->default('Tunai'); // Tunai, Transfer, E-Wallet
            $table->string('status', 20)->default('Belum Lunas'); // Lunas, Belum Lunas
            $table->text('ket')->nullable();
            $table->timestamps();

            $table->index('bulan');
        });

        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('kategori', 30);
            $table->unsignedInteger('jumlah');
            $table->text('ket')->nullable();
            $table->timestamps();

            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluaran');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('penghuni');
        Schema::dropIfExists('kamar');
    }
};
