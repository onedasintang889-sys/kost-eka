<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\Setting;
use App\Support\Fmt;
use App\Support\WaMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $bulan = $request->query('bulan', '');
        $status = $request->query('status', '');

        $daftar = Pembayaran::with('penghuni.kamar')
            ->when($cari !== '', fn ($q) => $q->whereHas('penghuni', fn ($p) => $p->where('nama', 'like', "%{$cari}%")))
            ->when($bulan !== '', fn ($q) => $q->where('bulan', $bulan))
            ->when(in_array($status, Pembayaran::STATUS, true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('bulan')->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $daftarBulan = Pembayaran::select('bulan')->distinct()->orderByDesc('bulan')->pluck('bulan');

        return view('pembayaran.index', compact('daftar', 'daftarBulan', 'cari', 'bulan', 'status'));
    }

    public function create(Request $request)
    {
        $pembayaran = new Pembayaran([
            'penghuni_id' => $request->query('penghuni_id'),
            'bulan' => now()->format('Y-m'),
            'jumlah' => (int) Setting::ambil('hargaSewa', 550000),
            'tanggal' => now()->toDateString(),
            'metode' => 'Tunai',
            'status' => 'Lunas',
        ]);

        return view('pembayaran.form', ['pembayaran' => $pembayaran, 'daftarPenghuni' => $this->daftarPenghuni()]);
    }

    public function store(Request $request)
    {
        $pembayaran = Pembayaran::create($this->validasi($request));
        ActivityLog::catat('pembayaran_simpan', 'Pembayaran #'.$pembayaran->id.' ditambahkan');

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran ditambahkan!');
    }

    public function edit(Pembayaran $pembayaran)
    {
        return view('pembayaran.form', [
            'pembayaran' => $pembayaran,
            'daftarPenghuni' => $this->daftarPenghuni($pembayaran->penghuni_id),
        ]);
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $pembayaran->update($this->validasi($request));
        ActivityLog::catat('pembayaran_simpan', 'Pembayaran #'.$pembayaran->id.' diperbarui');

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran diupdate!');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $id = $pembayaran->id;
        $pembayaran->delete();
        ActivityLog::catat('pembayaran_hapus', "Pembayaran #{$id} dihapus");

        return back()->with('success', 'Pembayaran dihapus!');
    }

    public function kwitansi(Pembayaran $pembayaran)
    {
        $pembayaran->load('penghuni.kamar');

        return view('pembayaran.kwitansi', compact('pembayaran'));
    }

    // Membuka WhatsApp dengan pesan kwitansi yang sudah terisi
    public function wa(Pembayaran $pembayaran)
    {
        $pembayaran->load('penghuni.kamar');
        $p = $pembayaran->penghuni;

        if (! $p || ! $p->hp) {
            return back()->with('error', 'Penghuni tidak punya No. HP');
        }

        $pesan = WaMessage::kwitansi($p, $p->kamar, $pembayaran);

        return redirect()->away('https://wa.me/'.Fmt::nomorWa($p->hp).'?text='.rawurlencode($pesan));
    }

    // Dropdown hanya berisi penghuni aktif (ditambah penghuni milik data yang sedang diedit)
    private function daftarPenghuni(?int $sertakanId = null)
    {
        return Penghuni::with('kamar')
            ->where(fn ($q) => $q->where('status', 'Aktif')->when($sertakanId, fn ($w) => $w->orWhere('id', $sertakanId)))
            ->orderBy('nama')->get();
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'penghuni_id' => ['required', 'exists:penghuni,id'],
            'bulan' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['nullable', 'date'],
            'metode' => ['required', Rule::in(Pembayaran::METODE)],
            'status' => ['required', Rule::in(Pembayaran::STATUS)],
            'ket' => ['nullable', 'string', 'max:500'],
        ], [
            'penghuni_id.required' => 'Pilih penghuni',
            'bulan.required' => 'Bulan tagihan wajib diisi',
            'bulan.regex' => 'Format bulan harus YYYY-MM',
            'jumlah.min' => 'Jumlah harus lebih dari 0',
        ]);

        return $data;
    }
}
