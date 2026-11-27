<?php

namespace Database\Seeders;

use App\Models\Kamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        if (Kamar::count() > 0) {
            return;
        }

        // Lantai 1: K001 sampai K002
        foreach (['K001', 'K002'] as $nomor) {
            Kamar::create([
                'nomor' => $nomor, 'lantai' => 'Lantai 1', 'tipe' => 'Standar', 'harga' => 550000,
                'fasilitas' => 'Kasur, Lemari, Kamar Mandi Dalam', 'status' => 'Kosong',
            ]);
        }

        // Lantai 2: K001 sampai K013 (penomoran mulai dari K001 lagi)
        for ($i = 1; $i <= 13; $i++) {
            Kamar::create([
                'nomor' => 'K'.str_pad($i, 3, '0', STR_PAD_LEFT), 'lantai' => 'Lantai 2',
                'tipe' => 'Standar', 'harga' => 550000,
                'fasilitas' => 'Kasur, Lemari, Kipas Angin, Rak Sepatu, Jemuran, Kulkas Bersama, Dapur Bersama',
                'status' => 'Kosong',
            ]);
        }
    }
}
