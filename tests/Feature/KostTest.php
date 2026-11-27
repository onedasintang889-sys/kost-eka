<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Penghuni;
use App\Models\User;
use App\Services\BackupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Test alur utama aplikasi Kost Eka. Jalankan: php artisan test
class KostTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed();
    }

    private function owner(): User
    {
        return User::where('username', 'admin')->first();
    }

    private function buatPenghuni(array $ubah = []): Penghuni
    {
        return Penghuni::create(array_merge([
            'nama' => 'Budi Santoso',
            'hp' => '081234567890',
            'kamar_id' => Kamar::first()->id,
            'masuk' => now()->toDateString(),
            'status' => 'Aktif',
        ], $ubah));
    }

    public function test_login_berhasil_dan_gagal(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->post('/login', ['username' => 'admin', 'password' => 'admin123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->owner());
    }

    public function test_semua_halaman_terbuka_tanpa_error(): void
    {
        $p = $this->buatPenghuni();
        $bayar = Pembayaran::create(['penghuni_id' => $p->id, 'bulan' => now()->format('Y-m'), 'jumlah' => 550000,
            'tanggal' => now()->toDateString(), 'metode' => 'Tunai', 'status' => 'Lunas']);
        $keluar = Pengeluaran::create(['tanggal' => now()->toDateString(), 'kategori' => 'Listrik', 'jumlah' => 100000]);
        $kamar = Kamar::first();

        $this->actingAs($this->owner());

        $halaman = [
            '/', '/kamar', '/kamar/create', "/kamar/{$kamar->id}/edit",
            '/penghuni', '/penghuni/create', "/penghuni/{$p->id}/edit",
            '/pembayaran', '/pembayaran/create', "/pembayaran/{$bayar->id}/edit", "/pembayaran/{$bayar->id}/kwitansi",
            '/pengeluaran', '/pengeluaran/create', "/pengeluaran/{$keluar->id}/edit",
            '/tagihan', '/laporan', '/laporan?dari=2026-01&sampai=2026-12', '/pengaturan',
            '/users', '/users/create', "/users/{$this->owner()->id}/edit", '/aktivitas',
        ];
        foreach ($halaman as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/laporan/csv')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->get('/pengaturan/ekspor')->assertOk();
        $this->get("/pembayaran/{$bayar->id}/wa")->assertRedirectContains('https://wa.me/6281234567890');
        $this->get("/tagihan/{$p->id}/wa")->assertRedirectContains('https://wa.me/');
    }

    public function test_viewer_hanya_bisa_melihat(): void
    {
        $viewer = User::create(['name' => 'Tamu', 'username' => 'tamu', 'email' => 'tamu@kosteka.local',
            'password' => 'rahasia', 'role' => 'viewer']);

        $this->actingAs($viewer);
        $this->get('/kamar')->assertOk();
        $this->get('/kamar/create')->assertForbidden();
        $this->get('/users')->assertForbidden();
        $this->post('/tagihan/generate')->assertForbidden();
    }

    public function test_tambah_penghuni_mengisi_kamar_dan_menolak_kamar_ganda(): void
    {
        $kamar = Kamar::first();
        $this->actingAs($this->owner());

        $this->post('/penghuni', [
            'nama' => 'Siti Aminah', 'hp' => '081111111111', 'kamar_id' => $kamar->id,
            'masuk' => now()->toDateString(), 'status' => 'Aktif',
            'foto_ktp' => UploadedFile::fake()->create('ktp.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('penghuni.index'));

        $this->assertSame('Terisi', $kamar->fresh()->status);
        $this->assertNotNull(Penghuni::first()->foto_ktp);

        $this->post('/penghuni', [
            'nama' => 'Joko', 'hp' => '082222222222', 'kamar_id' => $kamar->id,
            'masuk' => now()->toDateString(), 'status' => 'Aktif',
        ])->assertSessionHas('error');
        $this->assertSame(1, Penghuni::count());

        // Penghuni dihapus: kamar kembali kosong
        $this->delete('/penghuni/'.Penghuni::first()->id)->assertRedirect();
        $this->assertSame('Kosong', $kamar->fresh()->status);
    }

    public function test_tagihan_tidak_dobel(): void
    {
        $p = $this->buatPenghuni();
        $this->actingAs($this->owner());

        $this->post('/tagihan/generate')->assertSessionHas('success');
        $this->assertSame(1, Pembayaran::where('penghuni_id', $p->id)->count());

        $this->post('/tagihan/generate')->assertSessionHas('error');
        $this->post("/tagihan/{$p->id}/buat")->assertSessionHas('error');
        $this->assertSame(1, Pembayaran::where('penghuni_id', $p->id)->count());
    }

    public function test_pengeluaran_tanggal_terakhir_bulan_ikut_terhitung(): void
    {
        $akhir = now()->endOfMonth()->toDateString();
        Pengeluaran::create(['tanggal' => now()->startOfMonth()->toDateString(), 'kategori' => 'Air', 'jumlah' => 1000]);
        Pengeluaran::create(['tanggal' => $akhir, 'kategori' => 'Listrik', 'jumlah' => 2000]);
        Pengeluaran::create(['tanggal' => now()->addMonthNoOverflow()->startOfMonth()->toDateString(), 'kategori' => 'Air', 'jumlah' => 9000]);

        $this->actingAs($this->owner());
        $this->get('/')->assertViewHas('pengeluaran', 3000);

        $bulan = now()->format('Y-m');
        $this->get("/laporan?dari={$bulan}&sampai={$bulan}")->assertViewHas('totalKeluar', 3000);
    }

    public function test_backup_dan_restore(): void
    {
        $this->buatPenghuni();
        $backup = app(BackupService::class);
        $nama = $backup->buat('manual');

        Penghuni::query()->delete();
        $this->assertSame(0, Penghuni::count());

        $this->actingAs($this->owner())
            ->post('/pengaturan/pulihkan', ['filename' => $nama])
            ->assertSessionHas('success');
        $this->assertSame(1, Penghuni::count());
    }

    public function test_owner_tidak_bisa_menurunkan_role_sendiri(): void
    {
        $owner = $this->owner();
        $this->actingAs($owner)
            ->put("/users/{$owner->id}", ['name' => 'Admin', 'username' => 'admin', 'role' => 'viewer'])
            ->assertSessionHasErrors('role');
        $this->assertSame('owner', $owner->fresh()->role);
    }
}
