<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KamarController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'Semua');

        $query = Kamar::with('penghuniAktif');
        if (in_array($filter, Kamar::LANTAI, true)) {
            $query->where('lantai', $filter);
        } elseif (in_array($filter, Kamar::STATUS, true)) {
            $query->where('status', $filter);
        }

        $daftar = $query->orderBy('lantai')->orderBy('nomor')->get();

        return view('kamar.index', compact('daftar', 'filter'));
    }

    public function create(Request $request)
    {
        $lantai = in_array($request->query('lantai'), Kamar::LANTAI, true) ? $request->query('lantai') : 'Lantai 1';

        $kamar = new Kamar([
            'nomor' => Kamar::nomorBerikutnya($lantai),
            'lantai' => $lantai,
            'tipe' => 'Standar',
            'harga' => (int) Setting::ambil('hargaSewa', 550000),
            'fasilitas' => 'Kasur, Lemari, Kamar Mandi Dalam',
            'status' => 'Kosong',
        ]);

        return view('kamar.form', compact('kamar'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        if ($galat = $this->cekDuplikat($data)) {
            return back()->withInput()->withErrors(['nomor' => $galat]);
        }

        $kamar = Kamar::create($data);
        ActivityLog::catat('kamar_simpan', "Kamar {$kamar->nomor} ({$kamar->lantai}) ditambahkan");

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil ditambahkan!');
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.form', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $data = $this->validasi($request);
        if ($galat = $this->cekDuplikat($data, $kamar->id)) {
            return back()->withInput()->withErrors(['nomor' => $galat]);
        }

        $kamar->update($data);
        ActivityLog::catat('kamar_simpan', "Kamar {$kamar->nomor} ({$kamar->lantai}) diperbarui");

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil diupdate!');
    }

    public function destroy(Kamar $kamar)
    {
        if (Penghuni::where('kamar_id', $kamar->id)->where('status', 'Aktif')->exists()) {
            return back()->with('error', 'Kamar masih terisi, tidak bisa dihapus!');
        }

        $nomor = $kamar->nomor;
        $kamar->delete();
        ActivityLog::catat('kamar_hapus', "Kamar {$nomor} dihapus");

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil dihapus!');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nomor' => ['required', 'regex:/^[A-Za-z0-9-]{1,10}$/'],
            'lantai' => ['required', Rule::in(Kamar::LANTAI)],
            'tipe' => ['required', Rule::in(Kamar::TIPE)],
            'harga' => ['required', 'integer', 'min:1', 'max:100000000'],
            'fasilitas' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(Kamar::STATUS)],
        ], [
            'nomor.required' => 'Nomor kamar wajib diisi',
            'nomor.regex' => 'Hanya huruf, angka, tanda hubung (max 10)',
            'harga.min' => 'Harga harus lebih dari 0',
            'harga.max' => 'Harga terlalu besar',
        ]);

        $data['nomor'] = strtoupper(trim($data['nomor']));

        return $data;
    }

    private function cekDuplikat(array $data, ?int $abaikanId = null): ?string
    {
        $ada = Kamar::where('nomor', $data['nomor'])->where('lantai', $data['lantai'])
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))->exists();

        return $ada ? "Kamar {$data['nomor']} di {$data['lantai']} sudah ada!" : null;
    }
}
