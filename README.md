# Kost Eka

Aplikasi web manajemen kos: kamar, penghuni, tagihan, pembayaran (kwitansi + WhatsApp),
pengeluaran, laporan, backup/restore, dan multi-user (owner / admin / viewer).

Dibuat dengan Laravel 12 + SQLite + Bootstrap 5. **Tidak butuh XAMPP atau MySQL.**

## Cara menjalankan

Klik dua kali **`jalankan.bat`**.

Browser akan terbuka di http://127.0.0.1:8000. Tutup jendela hitam (console) untuk mematikan aplikasi.

Login awal: **`admin` / `admin123`**. Segera ganti password di menu **Pengaturan**.

`jalankan.bat` otomatis:
1. memakai PHP portable di folder `php\` (atau `php` dari PATH jika folder itu tidak ada),
2. membuat `.env` dan database `database/database.sqlite` bila belum ada,
3. menjalankan migrasi database,
4. menyalakan server dan membuka browser.

## Lokasi data

| Data | Lokasi |
|---|---|
| Database | `database/database.sqlite` (satu file, cukup salin untuk memindahkan data) |
| Foto KTP | `storage/app/private/ktp/` |
| Backup otomatis/manual | `storage/app/private/backups/` |

## Struktur kode

| Folder | Isi |
|---|---|
| `routes/web.php` | Daftar URL dan hak akses per role |
| `app/Http/Controllers/` | Logika setiap menu |
| `app/Models/` | Tabel database (Kamar, Penghuni, Pembayaran, Pengeluaran, Setting, User, ActivityLog) |
| `app/Services/BackupService.php` | Backup, restore, reset |
| `app/Support/` | Format rupiah/tanggal (`Fmt`) dan template pesan WhatsApp (`WaMessage`) |
| `resources/views/` | Tampilan (Blade) |
| `database/migrations/` | Struktur tabel |
| `tests/Feature/` | Test otomatis |

## Hak akses

| Role | Akses |
|---|---|
| viewer | Hanya melihat |
| admin | Melihat + tambah/ubah/hapus data, backup/restore |
| owner | Semua, termasuk kelola user dan reset data |

## Hosting di Railway

File yang dipakai: `Dockerfile`, `docker/` (Apache, php.ini, skrip start), `railway.json`, `.dockerignore`.

1. Buat akun di https://railway.com.
2. Di terminal folder proyek:
   ```bat
   npx @railway/cli login
   npx @railway/cli init
   npx @railway/cli up
   ```
3. Di dashboard Railway, buka service aplikasi:
   - **Volume** (wajib, agar data tidak hilang saat deploy ulang): tambah volume dengan mount path
     `/var/www/html/storage`
   - **Variables**: `ADMIN_PASSWORD` = password admin yang kuat (dipakai saat database pertama kali dibuat)
   - **Settings → Networking → Generate Domain**, lalu isi variabel `APP_URL` dengan alamat itu (https://...)
4. Deploy ulang (`npx @railway/cli up` atau tombol **Redeploy**).

Saat container start, `docker/start.sh` otomatis membuat APP_KEY (disimpan di volume),
membuat database SQLite, menjalankan migrasi, dan mengisi data awal pada start pertama.

## Perintah berguna (dari folder proyek)

```bat
php\php.exe artisan test          :: jalankan test otomatis
php\php.exe vendor\bin\pint       :: rapikan format kode
php\php.exe artisan migrate       :: terapkan perubahan struktur database
```
