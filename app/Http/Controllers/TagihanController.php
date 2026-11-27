<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\Setting;
use App\Support\Fmt;
use App\Support\WaMessage;

class TagihanController extends Controller
{
    public function index()
    {
        $bulanIni = now()->format('Y-m');

        $aktif = Penghuni::with('kamar')->where('status', 'Aktif')->orderBy('nama')->get();
        $tagihan = Pembayaran::where('bulan', $bulanIni)->get()->groupBy('penghuni_id');

        return view('tagihan.index', compact('aktif', 'tagihan', 'bulanIni'));
    }

    // Buat tagihan bulan ini untuk semua penghuni aktif yang belum punya tagihan
    public function generate()
    {
        $bulanIni = now()->format('Y-m');
        $sudahAda = Pembayaran::where('bulan', $bulanIni)->pluck('penghuni_id')->all();

        $akanDibuat = Penghuni::with('kamar')->where('status', 'Aktif')
            ->whereNotIn('id', $sudahAda)->get();

        if ($akanDibuat->isEmpty()) {
            return back()->with('error', 'Semua penghuni sudah memiliki tagihan bulan ini');
        }

        foreach ($akanDibuat as $p) {
            $this->buat($p, $bulanIni);
        }

        ActivityLog::catat('tagihan_generate', $akanDibuat->count().' tagihan dibuat untuk '.$bulanIni);

        return back()->with('success', $akanDibuat->count().' tagihan berhasil dibuat!');
    }

    public function buatSatu(Penghuni $penghuni)
    {
        $bulanIni = now()->format('Y-m');

        if ($penghuni->status !== 'Aktif') {
            return back()->with('error', 'Penghuni sudah tidak aktif');
        }
        if (Pembayaran::where('penghuni_id', $penghuni->id)->where('bulan', $bulanIni)->exists()) {
            return back()->with('error', "Tagihan {$penghuni->nama} bulan ini sudah ada");
        }

        $this->buat($penghuni->load('kamar'), $bulanIni);
        ActivityLog::catat('tagihan_generate', "Tagihan {$penghuni->nama} dibuat");

        return back()->with('success', 'Tagihan berhasil dibuat!');
    }

    // Membuka WhatsApp dengan pesan pengingat tagihan
    public function wa(Penghuni $penghuni)
    {
        if (! $penghuni->hp) {
            return back()->with('error', 'Penghuni tidak punya No. HP');
        }

        $penghuni->load('kamar');
        $tagihan = Pembayaran::where('penghuni_id', $penghuni->id)->where('bulan', now()->format('Y-m'))
            ->where('status', 'Belum Lunas')->first();

        $pesan = WaMessage::tagihan($penghuni, $penghuni->kamar, $tagihan);

        return redirect()->away('https://wa.me/'.Fmt::nomorWa($penghuni->hp).'?text='.rawurlencode($pesan));
    }

    private function buat(Penghuni $p, string $bulan): void
    {
        Pembayaran::create([
            'penghuni_id' => $p->id,
            'bulan' => $bulan,
            'jumlah' => $p->kamar?->harga ?? (int) Setting::ambil('hargaSewa', 550000),
            'tanggal' => now()->toDateString(),
            'metode' => 'Transfer',
            'status' => 'Belum Lunas',
            'ket' => 'Tagihan otomatis',
        ]);
    }
}
