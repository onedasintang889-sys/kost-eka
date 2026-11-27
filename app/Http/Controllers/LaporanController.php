<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);
        [$pemasukan, $pengeluaran] = $this->ambil($dari, $sampai);

        $totalMasuk = (int) $pemasukan->sum('jumlah');
        $totalKeluar = (int) $pengeluaran->sum('jumlah');

        // Rekap per bulan (pemasukan berdasarkan bulan tagihan, pengeluaran berdasarkan tanggal)
        $rekap = [];
        foreach ($pemasukan as $b) {
            $rekap[$b->bulan]['pemasukan'] = ($rekap[$b->bulan]['pemasukan'] ?? 0) + $b->jumlah;
            $rekap[$b->bulan]['transaksi'] = ($rekap[$b->bulan]['transaksi'] ?? 0) + 1;
        }
        foreach ($pengeluaran as $p) {
            $bln = $p->tanggal->format('Y-m');
            $rekap[$bln]['pengeluaran'] = ($rekap[$bln]['pengeluaran'] ?? 0) + $p->jumlah;
            $rekap[$bln]['transaksi'] = ($rekap[$bln]['transaksi'] ?? 0) + 1;
        }
        krsort($rekap);

        $perKategori = $pengeluaran->groupBy('kategori')->map->sum('jumlah')->sortDesc();
        $jumlahTransaksi = $pemasukan->count() + $pengeluaran->count();

        return view('laporan.index', compact(
            'dari', 'sampai', 'totalMasuk', 'totalKeluar', 'rekap', 'perKategori', 'jumlahTransaksi'
        ));
    }

    public function csv(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);
        [$pemasukan, $pengeluaran] = $this->ambil($dari, $sampai);

        $nama = 'laporan_kost_eka_'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($pemasukan, $pengeluaran) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
            fputcsv($out, ['Tipe', 'Tanggal/Bulan', 'Keterangan', 'Jumlah', 'Status']);
            foreach ($pemasukan as $b) {
                fputcsv($out, ['Pemasukan', $b->bulan, $b->penghuni->nama ?? '', $b->jumlah, $b->status]);
            }
            foreach ($pengeluaran as $p) {
                fputcsv($out, ['Pengeluaran', $p->tanggal->format('Y-m-d'), $p->kategori.' - '.($p->ket ?? ''), $p->jumlah, '-']);
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function periode(Request $request): array
    {
        $valid = fn ($v) => is_string($v) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $v) ? $v : '';

        return [$valid($request->query('dari')), $valid($request->query('sampai'))];
    }

    private function ambil(string $dari, string $sampai): array
    {
        $pemasukan = Pembayaran::with('penghuni')->where('status', 'Lunas')
            ->when($dari, fn ($q) => $q->where('bulan', '>=', $dari))
            ->when($sampai, fn ($q) => $q->where('bulan', '<=', $sampai))
            ->orderBy('bulan')->orderBy('id')->get();

        $pengeluaran = Pengeluaran::antaraBulan($dari ?: null, $sampai ?: null)
            ->orderBy('tanggal')->orderBy('id')->get();

        return [$pemasukan, $pengeluaran];
    }
}
