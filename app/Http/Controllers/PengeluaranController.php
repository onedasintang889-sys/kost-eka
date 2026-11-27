<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $kategori = $request->query('kategori', '');

        $daftar = Pengeluaran::query()
            ->when($cari !== '', fn ($q) => $q->where(function ($w) use ($cari) {
                $w->where('kategori', 'like', "%{$cari}%")->orWhere('ket', 'like', "%{$cari}%");
            }))
            ->when(in_array($kategori, Pengeluaran::KATEGORI, true), fn ($q) => $q->where('kategori', $kategori))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('pengeluaran.index', compact('daftar', 'cari', 'kategori'));
    }

    public function create()
    {
        return view('pengeluaran.form', [
            'pengeluaran' => new Pengeluaran(['tanggal' => now()->toDateString(), 'kategori' => 'Listrik']),
        ]);
    }

    public function store(Request $request)
    {
        $item = Pengeluaran::create($this->validasi($request));
        ActivityLog::catat('pengeluaran_simpan', "Pengeluaran {$item->kategori} ditambahkan");

        return redirect()->route('pengeluaran.index')->with('success', 'Pengeluaran ditambahkan!');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('pengeluaran.form', compact('pengeluaran'));
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $pengeluaran->update($this->validasi($request));
        ActivityLog::catat('pengeluaran_simpan', "Pengeluaran {$pengeluaran->kategori} diperbarui");

        return redirect()->route('pengeluaran.index')->with('success', 'Pengeluaran diupdate!');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();
        ActivityLog::catat('pengeluaran_hapus', 'Pengeluaran dihapus');

        return back()->with('success', 'Pengeluaran dihapus!');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', Rule::in(Pengeluaran::KATEGORI)],
            'jumlah' => ['required', 'integer', 'min:1'],
            'ket' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal.required' => 'Tanggal wajib diisi',
            'jumlah.min' => 'Jumlah harus lebih dari 0',
        ]);
    }
}
