<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Penghuni;

class DashboardController extends Controller
{
    public function index()
    {
        $bulanIni = now()->format('Y-m');

        $totalKamar = Kamar::count();
        $terisi = Kamar::where('status', 'Terisi')->count();
        $kosong = Kamar::where('status', 'Kosong')->count();
        $maintenance = Kamar::where('status', 'Maintenance')->count();
        $penghuniAktif = Penghuni::where('status', 'Aktif')->count();
        $okupansi = $totalKamar ? (int) round($terisi / $totalKamar * 100) : 0;

        $pemasukan = (int) Pembayaran::where('bulan', $bulanIni)->where('status', 'Lunas')->sum('jumlah');
        $pengeluaran = $this->pengeluaranBulan($bulanIni);
        $tunggakan = (int) Pembayaran::where('status', 'Belum Lunas')->sum('jumlah');
        $jumlahTunggakan = Pembayaran::where('status', 'Belum Lunas')->count();

        // Data grafik 6 bulan terakhir
        $label = $masuk = $keluar = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = now()->startOfMonth()->subMonths($i);
            $key = $d->format('Y-m');
            $label[] = $d->translatedFormat('M y');
            $masuk[] = (int) Pembayaran::where('bulan', $key)->where('status', 'Lunas')->sum('jumlah');
            $keluar[] = $this->pengeluaranBulan($key);
        }

        $daftarPenghuni = Penghuni::with('kamar')->where('status', 'Aktif')->orderByDesc('id')->get();

        return view('dashboard.index', compact(
            'totalKamar', 'terisi', 'kosong', 'maintenance', 'penghuniAktif', 'okupansi',
            'pemasukan', 'pengeluaran', 'tunggakan', 'jumlahTunggakan',
            'label', 'masuk', 'keluar', 'daftarPenghuni'
        ));
    }

    private function pengeluaranBulan(string $ym): int
    {
        return (int) Pengeluaran::antaraBulan($ym, $ym)->sum('jumlah');
    }
}
