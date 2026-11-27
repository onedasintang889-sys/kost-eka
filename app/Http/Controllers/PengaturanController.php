<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use App\Services\BackupService;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function __construct(private BackupService $backup) {}

    public function index(Request $request)
    {
        return view('pengaturan.index', [
            'namaKost' => Setting::ambil('namaKost', 'Kost Eka'),
            'hargaSewa' => Setting::ambil('hargaSewa', 550000),
            'alamat' => Setting::ambil('alamat', ''),
            'backups' => $request->user()->canWrite() ? $this->backup->daftar() : [],
        ]);
    }

    public function simpanInfo(Request $request)
    {
        $data = $request->validate([
            'namaKost' => ['required', 'string', 'max:100'],
            'hargaSewa' => ['required', 'integer', 'min:1', 'max:100000000'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($data as $key => $value) {
            Setting::simpan($key, $value);
        }
        ActivityLog::catat('info_kost', 'Info kost diperbarui');

        return back()->with('success', 'Info kost tersimpan');
    }

    public function gantiPassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password_baru' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password_lama.current_password' => 'Password lama salah',
            'password_baru.min' => 'Password minimal 6 karakter',
            'password_baru.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $request->user()->update(['password' => $data['password_baru']]);
        ActivityLog::catat('change_password', 'Password diubah');

        return back()->with('success', 'Password berhasil diubah');
    }

    public function backupSekarang()
    {
        $this->backup->buat('manual');
        ActivityLog::catat('backup_manual', 'Backup manual dibuat');

        return back()->with('success', 'Backup berhasil dibuat');
    }

    public function pulihkan(Request $request)
    {
        $request->validate(['filename' => ['required', 'string']]);

        if (! $this->backup->pulihkanDariFile($request->input('filename'))) {
            return back()->with('error', 'File backup tidak valid atau tidak ditemukan');
        }
        ActivityLog::catat('restore_backup', 'Restore dari '.$request->input('filename'));

        return back()->with('success', 'Backup berhasil direstore');
    }

    public function ekspor()
    {
        ActivityLog::catat('export', 'Database diexport');
        $json = json_encode($this->backup->ekspor(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return response()->streamDownload(
            fn () => print ($json),
            'kost-eka-backup-'.now()->format('Y-m-d').'.json',
            ['Content-Type' => 'application/json; charset=UTF-8']
        );
    }

    public function impor(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:json,txt', 'max:20480']]);

        $data = json_decode(file_get_contents($request->file('file')->getRealPath()), true);
        if ($galat = $this->backup->validasi($data)) {
            return back()->with('error', $galat);
        }

        $this->backup->buat('before_import');
        $this->backup->pulihkanDariArray($data);
        ActivityLog::catat('import', 'Database diimport');

        return back()->with('success', 'Data berhasil diimport');
    }

    // Khusus owner. Konfirmasi dengan mengetik RESET
    public function reset(Request $request)
    {
        if ($request->input('konfirmasi') !== 'RESET') {
            return back()->with('error', 'Ketik RESET untuk mengonfirmasi');
        }

        $this->backup->reset();
        ActivityLog::catat('reset', 'Database direset');

        return back()->with('success', 'Database direset ke kondisi awal');
    }
}
