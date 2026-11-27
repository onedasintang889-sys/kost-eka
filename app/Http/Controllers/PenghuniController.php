<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PenghuniController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $daftar = Penghuni::with('kamar')
            ->when($cari !== '', fn ($q) => $q->where(function ($w) use ($cari) {
                $w->where('nama', 'like', "%{$cari}%")
                    ->orWhere('hp', 'like', "%{$cari}%")
                    ->orWhere('nik', 'like', "%{$cari}%");
            }))
            ->when(in_array($status, ['Aktif', 'Keluar'], true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('penghuni.index', compact('daftar', 'cari', 'status'));
    }

    public function create()
    {
        $penghuni = new Penghuni(['masuk' => now()->toDateString(), 'status' => 'Aktif']);

        return view('penghuni.form', ['penghuni' => $penghuni, 'daftarKamar' => $this->daftarKamar()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        if ($galat = $this->cekKamarTerisi($data)) {
            return back()->withInput()->with('error', $galat);
        }

        $data['foto_ktp'] = $request->hasFile('foto_ktp') ? $request->file('foto_ktp')->store('ktp') : null;
        $penghuni = Penghuni::create($data);

        Kamar::sinkronStatus($penghuni->kamar_id);
        ActivityLog::catat('penghuni_simpan', "Penghuni {$penghuni->nama} ditambahkan");

        return redirect()->route('penghuni.index')->with('success', 'Penghuni berhasil ditambahkan!');
    }

    public function edit(Penghuni $penghuni)
    {
        return view('penghuni.form', ['penghuni' => $penghuni, 'daftarKamar' => $this->daftarKamar()]);
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $data = $this->validasi($request, $penghuni->id);
        if ($galat = $this->cekKamarTerisi($data, $penghuni->id)) {
            return back()->withInput()->with('error', $galat);
        }

        $kamarLama = $penghuni->kamar_id;

        if ($request->hasFile('foto_ktp')) {
            $this->hapusFoto($penghuni);
            $data['foto_ktp'] = $request->file('foto_ktp')->store('ktp');
        } elseif ($request->boolean('hapus_ktp')) {
            $this->hapusFoto($penghuni);
            $data['foto_ktp'] = null;
        } else {
            unset($data['foto_ktp']);
        }

        $penghuni->update($data);

        if ($kamarLama && $kamarLama != $penghuni->kamar_id) {
            Kamar::sinkronStatus($kamarLama);
        }
        Kamar::sinkronStatus($penghuni->kamar_id);
        ActivityLog::catat('penghuni_simpan', "Penghuni {$penghuni->nama} diperbarui");

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni diupdate!');
    }

    public function destroy(Penghuni $penghuni)
    {
        $this->hapusSatu($penghuni);

        return redirect()->route('penghuni.index')->with('success', 'Penghuni dihapus!');
    }

    public function hapusMassal(Request $request)
    {
        $ids = array_filter((array) $request->input('ids', []), 'is_numeric');
        if (! $ids) {
            return back()->with('error', 'Pilih penghuni yang akan dihapus');
        }

        $jumlah = 0;
        foreach (Penghuni::whereIn('id', $ids)->get() as $p) {
            $this->hapusSatu($p);
            $jumlah++;
        }

        return redirect()->route('penghuni.index')->with('success', "{$jumlah} penghuni dihapus!");
    }

    // Foto KTP disimpan di storage privat, hanya owner dan admin yang bisa melihat
    public function ktp(Penghuni $penghuni)
    {
        abort_unless($penghuni->foto_ktp && Storage::exists($penghuni->foto_ktp), 404);

        return Storage::response($penghuni->foto_ktp);
    }

    private function hapusSatu(Penghuni $penghuni): void
    {
        $nama = $penghuni->nama;
        $kamarId = $penghuni->kamar_id;
        $this->hapusFoto($penghuni);
        $penghuni->delete(); // pembayaran ikut terhapus (cascade)
        Kamar::sinkronStatus($kamarId);
        ActivityLog::catat('penghuni_hapus', "Penghuni {$nama} dihapus");
    }

    private function hapusFoto(Penghuni $penghuni): void
    {
        if ($penghuni->foto_ktp) {
            Storage::delete($penghuni->foto_ktp);
        }
    }

    // Kamar dengan status Maintenance tidak bisa dipilih
    private function daftarKamar()
    {
        return Kamar::with('penghuniAktif')->where('status', '!=', 'Maintenance')
            ->orderBy('lantai')->orderBy('nomor')->get();
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:100'],
            'hp' => ['required', 'regex:/^08\d{8,11}$/', Rule::unique('penghuni', 'hp')->ignore($id)],
            'nik' => ['nullable', 'digits:16', Rule::unique('penghuni', 'nik')->ignore($id)],
            'kerja' => ['nullable', 'string', 'max:100'],
            'kamar_id' => ['required', 'exists:kamar,id'],
            'masuk' => ['required', 'date', 'before_or_equal:today'],
            'status' => ['required', Rule::in(['Aktif', 'Keluar'])],
            'catatan' => ['nullable', 'string', 'max:500'],
            'foto_ktp' => ['nullable', 'image', 'max:2048'],
        ], [
            'nama.min' => 'Nama minimal 3 karakter',
            'hp.regex' => 'Format: 08xxxxxxxxxx (10-13 digit)',
            'hp.unique' => 'No. HP sudah terdaftar untuk penghuni lain',
            'nik.digits' => 'NIK harus 16 digit angka',
            'nik.unique' => 'NIK sudah terdaftar untuk penghuni lain',
            'kamar_id.required' => 'Pilih kamar',
            'masuk.before_or_equal' => 'Tanggal tidak boleh di masa depan',
            'foto_ktp.image' => 'File harus berupa gambar',
            'foto_ktp.max' => 'Ukuran file maksimal 2MB',
        ]);
    }

    private function cekKamarTerisi(array $data, ?int $abaikanId = null): ?string
    {
        if ($data['status'] !== 'Aktif') {
            return null;
        }

        $ada = Penghuni::where('kamar_id', $data['kamar_id'])->where('status', 'Aktif')
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))->first();

        return $ada ? "Kamar sudah terisi oleh {$ada->nama}!" : null;
    }
}
