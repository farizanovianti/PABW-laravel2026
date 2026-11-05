<?php
namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Buku\Models\Buku;
use Modules\Peminjaman\Models\Pinjam;
use Tests\TestCase;

class SiPustakaTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function user(): User
    {
        return User::factory()->create();
    }

    // ---------- Authentication ----------
    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get('/buku')->assertRedirect('/login');
        $this->get('/peminjaman')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_halaman_login_dan_register_tampil(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk');
        $this->get('/register')->assertOk()->assertSee('Buat Akun');
    }

    public function test_register_selalu_menjadi_user(): void
    {
        $this->post('/register', [
            'name' => 'Fariza', 'email' => 'fariza@example.com', 'role' => 'admin',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertSame(UserRole::User, User::where('email', 'fariza@example.com')->first()->role);
    }

    public function test_register_validasi_gagal(): void
    {
        User::factory()->create(['email' => 'ada@example.com']);
        $this->from('/register')->post('/register', [
            'name' => '', 'email' => 'ada@example.com', 'password' => '123', 'password_confirmation' => '456',
        ])->assertRedirect('/register')->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_login_salah_dan_benar(): void
    {
        $user = User::factory()->create(['email' => 'u@example.com']);
        $this->from('/login')->post('/login', ['email' => 'u@example.com', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'u@example.com', 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_dashboard_admin_dan_user(): void
    {
        $this->actingAs($this->admin())->get('/dashboard')->assertOk()->assertSee('Kelola User')->assertSee('Total User');
        $this->actingAs($this->user())->get('/dashboard')->assertOk()->assertDontSee('Kelola User');
    }

    // ---------- Authorization ----------
    public function test_user_mendapat_403_di_halaman_admin(): void
    {
        $user = $this->user();
        $buku = Buku::factory()->create();
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
        $this->actingAs($user)->get('/buku/create')->assertForbidden();
        $this->actingAs($user)->post('/buku', [])->assertForbidden();
        $this->actingAs($user)->get("/buku/{$buku->id}/edit")->assertForbidden();
        $this->actingAs($user)->delete("/buku/{$buku->id}")->assertForbidden();
        $this->assertDatabaseHas('bukus', ['id' => $buku->id]);
    }

    // ---------- Modul Buku ----------
    public function test_user_hanya_melihat_daftar_buku(): void
    {
        Buku::factory()->create(['judul' => 'Laskar Pelangi']);
        $this->actingAs($this->user())->get('/buku')->assertOk()
            ->assertSee('Laskar Pelangi')->assertDontSee('Tambah Buku')->assertDontSee('bi-trash');
    }

    public function test_pencarian_dan_pagination_buku(): void
    {
        Buku::factory()->count(12)->create();
        Buku::factory()->create(['judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya']);
        $admin = $this->admin();
        $this->actingAs($admin)->get('/buku')->assertOk()->assertSee('dari')->assertSee('13 buku');
        $this->actingAs($admin)->get('/buku?search=Pramoedya')->assertOk()->assertSee('Bumi Manusia');
        $this->actingAs($admin)->get('/buku?page=2')->assertOk();
    }

    public function test_admin_crud_buku(): void
    {
        $admin = $this->admin();
        $data = ['judul' => 'Basis Data', 'penulis' => 'Fathansyah', 'penerbit' => 'Informatika', 'tahun_terbit' => 2018, 'stok' => 3];

        $this->actingAs($admin)->get('/buku/create')->assertOk();
        $this->actingAs($admin)->post('/buku', $data)->assertRedirect('/buku')->assertSessionHas('success');
        $buku = Buku::where('judul', 'Basis Data')->firstOrFail();

        $this->actingAs($admin)->get("/buku/{$buku->id}/edit")->assertOk()->assertSee('Fathansyah');
        $this->actingAs($admin)->put("/buku/{$buku->id}", array_merge($data, ['stok' => 0]))->assertRedirect('/buku');
        $this->assertSame(0, $buku->fresh()->stok);
        $this->actingAs($admin)->get('/buku')->assertSee('Habis');

        $this->actingAs($admin)->delete("/buku/{$buku->id}")->assertRedirect('/buku');
        $this->assertDatabaseMissing('bukus', ['id' => $buku->id]);
    }

    public function test_validasi_buku(): void
    {
        $this->actingAs($this->admin())->from('/buku/create')->post('/buku', [
            'judul' => '', 'penulis' => '', 'penerbit' => '', 'tahun_terbit' => 3000, 'stok' => -1,
        ])->assertRedirect('/buku/create')->assertSessionHasErrors(['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok']);
    }

    // ---------- Modul UserManagement ----------
    public function test_admin_kelola_user(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Petugas', 'email' => 'petugas@example.com', 'role' => 'admin',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect('/admin/users');
        $baru = User::where('email', 'petugas@example.com')->firstOrFail();
        $this->assertTrue($baru->isAdmin());

        $this->actingAs($admin)->put("/admin/users/{$baru->id}", [
            'name' => 'Petugas', 'email' => 'petugas@example.com', 'role' => 'user',
        ])->assertRedirect('/admin/users');
        $this->assertFalse($baru->fresh()->isAdmin());

        $this->actingAs($admin)->delete("/admin/users/{$baru->id}")->assertRedirect('/admin/users');
        $this->assertDatabaseMissing('users', ['id' => $baru->id]);
    }

    public function test_admin_tidak_bisa_hapus_atau_turunkan_role_sendiri(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")->assertSessionHas('error');
        $this->actingAs($admin)->from("/admin/users/{$admin->id}/edit")->put("/admin/users/{$admin->id}", [
            'name' => $admin->name, 'email' => $admin->email, 'role' => 'user',
        ])->assertSessionHasErrors('role');
        $this->assertTrue($admin->fresh()->isAdmin());
    }

    // ---------- Modul Peminjaman (AJAX) ----------
    private function dataPinjam(array $override = []): array
    {
        Buku::firstOrCreate(['judul' => 'Laskar Pelangi'], ['penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang', 'tahun_terbit' => 2005, 'stok' => 5]);
        return array_merge([
            'nama_peminjam' => 'Fariza', 'judul_buku' => 'Laskar Pelangi',
            'tanggal_pinjam' => '2026-11-04', 'tanggal_kembali' => '2026-11-11', 'status' => 'Dipinjam',
        ], $override);
    }

    public function test_halaman_peminjaman_admin_dan_user(): void
    {
        Buku::factory()->create(['judul' => 'Filosofi Teras']);
        $this->actingAs($this->user())->get('/peminjaman')->assertOk()->assertSee('Filosofi Teras');
        $this->actingAs($this->admin())->get('/peminjaman')->assertOk();
    }

    public function test_peminjaman_validasi_422(): void
    {
        $this->actingAs($this->user())->postJson('/peminjaman', [
            'nama_peminjam' => '', 'judul_buku' => 'Buku Tidak Ada',
            'tanggal_pinjam' => '2026-11-10', 'tanggal_kembali' => '2026-11-01', 'status' => 'Hilang',
        ])->assertStatus(422)->assertJsonValidationErrors(['nama_peminjam', 'judul_buku', 'tanggal_kembali', 'status', 'bukti']);
    }

    public function test_peminjaman_tolak_file_tidak_sesuai(): void
    {
        Storage::fake('public');
        $user = $this->user();
        $this->actingAs($user)->postJson('/peminjaman', $this->dataPinjam(['bukti' => UploadedFile::fake()->create('a.zip', 10)]))
            ->assertStatus(422)->assertJsonValidationErrors('bukti');
        $this->actingAs($user)->postJson('/peminjaman', $this->dataPinjam(['bukti' => UploadedFile::fake()->create('a.pdf', 3000, 'application/pdf')]))
            ->assertStatus(422)->assertJsonValidationErrors('bukti');
    }

    public function test_peminjaman_crud_ajax_dengan_bukti(): void
    {
        Storage::fake('public');
        $user = $this->user();

        $this->actingAs($user)->postJson('/peminjaman', $this->dataPinjam(['bukti' => UploadedFile::fake()->image('bukti.jpg')]))
            ->assertOk()->assertJson(['success' => 'Data peminjaman berhasil disimpan.']);
        $pinjam = Pinjam::firstOrFail();
        Storage::disk('public')->assertExists($pinjam->bukti);
        $this->assertSame('bukti.jpg', $pinjam->nama_bukti);

        $this->actingAs($user)->getJson('/peminjaman/data')->assertOk()
            ->assertJsonPath('0.nama_peminjam', 'Fariza')->assertJsonPath('0.tanggal_pinjam', '2026-11-04')
            ->assertJsonPath('0.bukti_url', asset('storage/'.$pinjam->bukti));
        $this->actingAs($user)->getJson("/peminjaman/{$pinjam->id}/edit")->assertOk()->assertJsonPath('judul_buku', 'Laskar Pelangi');

        // edit tanpa file: bukti lama tetap
        $lama = $pinjam->bukti;
        $this->actingAs($user)->postJson("/peminjaman/{$pinjam->id}", $this->dataPinjam(['_method' => 'PUT', 'status' => 'Dikembalikan']))->assertOk();
        $this->assertSame('Dikembalikan', $pinjam->fresh()->status);
        $this->assertSame($lama, $pinjam->fresh()->bukti);

        // edit dengan file baru: bukti lama terhapus
        $this->actingAs($user)->postJson("/peminjaman/{$pinjam->id}", $this->dataPinjam(['_method' => 'PUT', 'bukti' => UploadedFile::fake()->create('baru.pdf', 100, 'application/pdf')]))->assertOk();
        Storage::disk('public')->assertMissing($lama);
        $baru = $pinjam->fresh()->bukti;
        Storage::disk('public')->assertExists($baru);

        // hapus: data dan file ikut terhapus
        $this->actingAs($user)->deleteJson("/peminjaman/{$pinjam->id}")->assertOk();
        $this->assertDatabaseMissing('pinjams', ['id' => $pinjam->id]);
        Storage::disk('public')->assertMissing($baru);
    }

    public function test_peminjaman_404_dan_csrf_route(): void
    {
        $this->actingAs($this->admin())->getJson('/peminjaman/999/edit')->assertNotFound();
    }
}
