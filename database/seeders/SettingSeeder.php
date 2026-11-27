<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $default = [
            'namaKost' => 'Kost Eka',
            'hargaSewa' => '550000',
            'alamat' => 'Jl. Danau Sentarum, Kelurahan Sungai Bangkong, Kecamatan Pontianak Kota, Kota Pontianak, Kalimantan Barat, 78113.',
        ];

        foreach ($default as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
