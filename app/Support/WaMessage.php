<?php

namespace App\Support;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\Setting;

// Template pesan WhatsApp (tagihan dan kwitansi), isinya mengikuti aplikasi asli
class WaMessage
{
    private const LINE = '━━━━━━━━━━━━━━━━━━━━';

    public static function tagihan(Penghuni $p, ?Kamar $k, ?Pembayaran $t): string
    {
        $kost = Setting::ambil('namaKost', 'Kost Eka');
        $bulan = Fmt::bulan($t?->bulan ?? now()->format('Y-m'));
        $jumlah = $t?->jumlah ?? ($k?->harga ?? (int) Setting::ambil('hargaSewa', 550000));
        $lunas = $t && $t->status === 'Lunas';
        $line = self::LINE;

        $m = "Assalamu'alaikum Warahmatullahi Wabarakatuh 🌙\n\n";
        $m .= "Halo *{$p->nama}*,\n\n";
        $m .= "Semoga Anda dalam keadaan sehat wal'afiat. Kami dari pengelola *{$kost}* ingin menyampaikan informasi mengenai tagihan sewa kamar Anda.\n\n";
        $m .= "{$line}\n📋 *DETAIL TAGIHAN*\n{$line}\n\n";
        $m .= "🏠 *Kost*        : {$kost}\n";
        $m .= '🚪 *Kamar*       : '.($k?->nomor ?? '-').' ('.($k?->lantai ?? '-').")\n";
        $m .= '⭐ *Tipe*        : '.($k?->tipe ?? '-')."\n";
        $m .= "📅 *Periode*     : {$bulan}\n";
        $m .= '💰 *Jumlah*      : '.Fmt::rupiah($jumlah)."\n";
        $m .= '📊 *Status*      : '.($lunas ? '✅ LUNAS' : '⏳ BELUM LUNAS')."\n";
        $m .= "\n{$line}\n\n";

        if ($lunas) {
            $m .= "✅ *Pembayaran Anda sudah LUNAS.*\n\nTerima kasih atas pembayaran tepat waktu Anda. 🙏\n\n";
        } else {
            $m .= "⏰ *Mohon segera melakukan pembayaran* sebelum tanggal jatuh tempo untuk menghindari denda keterlambatan.\n\n";
            $m .= "💳 *Metode Pembayaran:*\n   • Tunai (langsung ke pengelola)\n   • Transfer Bank\n   • E-Wallet (OVO/GoPay/Dana)\n\n";
            $m .= "📸 Setelah melakukan pembayaran, mohon kirim bukti transfer ke nomor ini untuk konfirmasi.\n\n";
        }

        $m .= "{$line}\n📞 *Kontak Pengelola:*\n   Hubungi kami jika ada pertanyaan\n{$line}\n\n";
        $m .= "Terima kasih atas perhatian dan kerja samanya. 🙏\n\n";
        $m .= "Wassalamu'alaikum Warahmatullahi Wabarakatuh 🌙\n\n";
        $m .= "_Pesan ini dikirim otomatis oleh Sistem Manajemen {$kost}_";

        return $m;
    }

    public static function kwitansi(Penghuni $p, ?Kamar $k, Pembayaran $b): string
    {
        $kost = Setting::ambil('namaKost', 'Kost Eka');
        $line = self::LINE;

        $m = "Assalamu'alaikum Warahmatullahi Wabarakatuh 🌙\n\n";
        $m .= "Halo *{$p->nama}*,\n\n";
        $m .= "Terima kasih atas pembayaran sewa kamar Anda. Berikut kami sampaikan bukti konfirmasi pembayaran:\n\n";
        $m .= "{$line}\n🧾 *BUKTI PEMBAYARAN*\n{$line}\n\n";
        $m .= '📄 *No. Kwitansi* : '.Fmt::nomorKwitansi($b->id)."\n";
        $m .= "🏠 *Kost*         : {$kost}\n";
        $m .= "👤 *Nama*         : {$p->nama}\n";
        $m .= '🚪 *Kamar*        : '.($k?->nomor ?? '-').' ('.($k?->lantai ?? '-').")\n";
        $m .= '⭐ *Tipe*         : '.($k?->tipe ?? '-')."\n";
        $m .= '📅 *Periode*      : '.Fmt::bulan($b->bulan)."\n";
        $m .= "💳 *Metode*       : {$b->metode}\n";
        $m .= '🗓️ *Tgl Bayar*    : '.Fmt::tanggalLengkap($b->tanggal)."\n";
        $m .= "\n{$line}\n";
        $m .= '💰 *TOTAL DIBAYAR* : *'.Fmt::rupiah($b->jumlah)."*\n";
        $m .= "{$line}\n\n";
        $m .= "✅ *PEMBAYARAN BERHASIL DICATAT*\n\n";
        $m .= "Pembayaran Anda telah kami terima dan tercatat dengan baik. Kwitansi resmi dapat diambil di kantor pengelola atau diminta melalui chat ini.\n\n";
        $m .= "{$line}\n📞 *Kontak Pengelola:*\n   Hubungi kami jika ada pertanyaan\n{$line}\n\n";
        $m .= "Terima kasih atas kepercayaan Anda. Semoga betah tinggal di *{$kost}*. 🏠✨\n\n";
        $m .= "Wassalamu'alaikum Warahmatullahi Wabarakatuh 🌙\n\n";
        $m .= "_Pesan ini dikirim otomatis oleh Sistem Manajemen {$kost}_";

        return $m;
    }
}
