# Panduan: Sistem Manajemen Buku Perpustakaan (Laravel 12)

Acuan: Modul 8 (HMVC, Authorization, AJAX). Perbedaan dari modul sesuai soal:

| Modul 8 | Tugas ini |
|---|---|
| Auth manual | **Laravel Breeze** (controller & route Breeze, tampilan diganti Bootstrap) |
| Role admin / user | Role **admin / petugas** |
| AJAX pakai jQuery `$.ajax` | AJAX pakai **`fetch()`** (tanpa jQuery) |
| Modul Pendaftaran | Modul **Perpustakaan** (tabel `buku`) |

Tampilan tetap Bootstrap 5 via CDN seperti modul, jadi **tidak perlu `npm run dev`**.

---

## 1. Buat project & database

```bash
composer create-project laravel/laravel perpustakaan_hmvc
cd perpustakaan_hmvc
```

Buat database `db_perpustakaan` di phpMyAdmin, lalu ubah `.env`:

```env
APP_NAME="Perpustakaan Kampus"
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_perpustakaan
DB_USERNAME=root
DB_PASSWORD=
```

## 2. Pasang Laravel Breeze

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```

- Dark mode: **No**. Testing: **Pest**.
- Kalau di akhir muncul error `npm` (Node tidak terpasang), **abaikan saja**. Tampilan kita pakai Bootstrap CDN, bukan Tailwind/Vite.
- Breeze membuat: `app/Http/Controllers/Auth/*`, `app/Http/Requests/Auth/LoginRequest.php`, `routes/auth.php`, dan view `auth/*`.

## 3. Pasang nwidart/laravel-modules (HMVC)

```bash
composer config allow-plugins.wikimedia/composer-merge-plugin true
composer require nwidart/laravel-modules
php artisan vendor:publish --provider="Nwidart\Modules\LaravelModulesServiceProvider"
```

Tambahkan `merge-plugin` di bagian `extra` pada `composer.json`:

```json
"extra": {
    "laravel": {
        "dont-discover": []
    },
    "merge-plugin": {
        "include": [
            "Modules/*/composer.json"
        ]
    }
},
```

Buat modul Perpustakaan:

```bash
composer dump-autoload
php artisan module:make Perpustakaan
composer dump-autoload
php artisan module:list
```

## 4. Salin file kode

Salin **seluruh isi folder ZIP ini** (kecuali `PANDUAN.md`) ke root project, timpa jika ditanya.

Atau, kalau ingin membuat file lewat artisan dulu (bagus untuk dijelaskan saat demo), jalankan perintah di bawah lalu **ganti isinya** dengan file dari ZIP. Jangan lakukan keduanya untuk migration, nanti migration-nya dobel.

```bash
php artisan make:migration add_role_to_users_table --table=users
php artisan make:enum Enums/UserRole --string
php artisan make:middleware EnsureUserHasRole
php artisan make:controller DashboardController --invokable
php artisan module:make-model Buku Perpustakaan
php artisan module:make-migration create_buku_table Perpustakaan
php artisan module:make-request BukuRequest Perpustakaan
```

Daftar file dan fungsinya:

| File | Fungsi |
|---|---|
| `database/migrations/..._add_role_to_users_table.php` | Kolom `role` di tabel users (default `petugas`) |
| `app/Enums/UserRole.php` | Daftar role: admin, petugas |
| `app/Models/User.php` | Cast role ke enum, method `isAdmin()` dan `hasRole()` |
| `database/factories/UserFactory.php` | State `admin()` untuk seeder |
| `database/seeders/DatabaseSeeder.php` | Akun admin + petugas, memanggil seeder buku |
| `app/Http/Middleware/EnsureUserHasRole.php` | Middleware `role:...` (403 jika role tidak sesuai) |
| `bootstrap/app.php` | Daftar alias middleware `role` |
| `app/Http/Controllers/Auth/RegisteredUserController.php` | Controller Breeze, ditambah `'role' => UserRole::Petugas` |
| `app/Http/Controllers/DashboardController.php` | Hitung jumlah buku, total stok, stok habis |
| `routes/web.php` | Route dashboard + `require auth.php` |
| `routes/auth.php` | Route Breeze: register, login, logout |
| `public/css/theme.css` | CSS kustom (warna, hover, tabel, responsif) |
| `resources/views/layouts/*` | Layout Bootstrap (navbar, guest, partial head/scripts) |
| `resources/views/auth/login.blade.php`, `register.blade.php` | Form Breeze versi Bootstrap |
| `resources/views/dashboard.blade.php` | Nama, role, jumlah buku, navigasi |
| `Modules/Perpustakaan/database/migrations/..._create_buku_table.php` | Tabel `buku` sesuai soal |
| `Modules/Perpustakaan/app/Models/Buku.php` | Eloquent model, `$table = 'buku'` |
| `Modules/Perpustakaan/app/Http/Requests/BukuRequest.php` | Validasi (kode unik, stok ≥ 0) |
| `Modules/Perpustakaan/app/Http/Controllers/PerpustakaanController.php` | CRUD, semua respons JSON |
| `Modules/Perpustakaan/routes/web.php` | Route + middleware role |
| `Modules/Perpustakaan/routes/api.php` | Dikosongkan |
| `Modules/Perpustakaan/resources/views/index.blade.php` | Halaman Data Buku + JavaScript `fetch()` |
| `Modules/Perpustakaan/database/seeders/PerpustakaanDatabaseSeeder.php` | 10 data buku |

## 5. Bersihkan sisa Breeze yang tidak dipakai (opsional, tapi disarankan)

Route profile, lupa password, dan verifikasi email sudah dihapus dari `routes/web.php` dan `routes/auth.php`. File berikut boleh dihapus supaya rapi dan `php artisan test` tidak error:

- `app/Http/Controllers/ProfileController.php`
- `app/Http/Requests/ProfileUpdateRequest.php`
- `resources/views/profile/`
- `tests/Feature/ProfileTest.php`
- `tests/Feature/Auth/` (kecuali kalau mau menulis ulang tesnya)

## 6. Jalankan

```bash
composer dump-autoload
php artisan migrate:fresh --seed
php artisan serve
```

Buka http://127.0.0.1:8000

| Akun | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Petugas | petugas@example.com | password |

---

## 7. Skenario uji (sekaligus untuk screenshot & video)

1. Buka `/buku` sebelum login → diarahkan ke halaman Login (middleware `auth`).
2. **Register** akun baru → masuk ke dashboard sebagai **Petugas**.
3. **Dashboard** → tampil nama, badge role, jumlah buku, total stok, stok habis.
4. **Data Buku** (sebagai Petugas):
   - Tabel tampil 10 data (dimuat lewat `fetch`).
   - Tambah buku → modal tertutup, tabel ter-update, pesan hijau muncul, halaman tidak refresh.
   - Kolom Aksi berisi "Hanya lihat" (tidak ada tombol Edit/Hapus).
5. **Bukti otorisasi di server**: saat login Petugas, buka DevTools → Console, jalankan:
   ```js
   fetch('/buku/1', { method: 'DELETE', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' } }).then(r => console.log(r.status))
   ```
   Hasilnya **403**. Artinya walaupun tombol disembunyikan, server tetap menolak.
6. **Logout**, login sebagai **Admin** → tombol Edit dan Hapus muncul.
   - Edit → data terisi di modal, simpan → baris berubah tanpa refresh.
   - Hapus → modal konfirmasi → baris hilang tanpa refresh.
7. **Validasi**:
   - Simpan form kosong → error merah di bawah tiap input (status 422).
   - Kode buku sama dengan yang sudah ada (misal `BK-001`) → "Kode buku sudah digunakan."
   - Stok `-1` → "Stok tidak boleh negatif."
8. **Pencarian**: ketik di kotak cari → tabel tersaring langsung.
9. **Responsif**: DevTools → Toggle device toolbar (Ctrl+Shift+M) → pilih iPhone/Android, screenshot.
10. Tab **Network → Fetch/XHR** → terlihat request `data`, `buku`, `edit`, `DELETE` (bukti AJAX).

---

## 8. Penjelasan alur (persiapan demo)

**Autentikasi (Breeze)**
- `routes/auth.php` → route login/register hanya untuk `guest`, logout untuk `auth`.
- Login: `AuthenticatedSessionController@store` → `LoginRequest::authenticate()` (cek email+password, rate limit 5x) → `session()->regenerate()` → ke dashboard.
- Register: `RegisteredUserController@store` → validasi → `User::create` dengan role **petugas** → `Auth::login`.
- Logout: `Auth::guard('web')->logout()` → hapus session → token CSRF baru.

**HMVC**
- Modul `Modules/Perpustakaan` punya Controller, Model, Request, Migration, Seeder, Route, dan View sendiri.
- View dipanggil dengan namespace modul: `view('perpustakaan::index')`.
- `merge-plugin` menggabungkan `composer.json` modul agar class `Modules\Perpustakaan\...` ter-autoload.

**Database**
- Migration tabel `buku` ada di dalam modul, ikut jalan saat `php artisan migrate`.
- Model `Buku` memakai `$table = 'buku'` karena default Laravel adalah `bukus`.

**AJAX dengan fetch()**
- Halaman `/buku` hanya memuat kerangka. Data diambil `loadData()` → `GET /buku/data` → JSON → `renderTable()`.
- `kirimRequest()` membungkus `fetch()` dan selalu mengirim header `X-CSRF-TOKEN` (tanpa ini error 419) dan `Accept: application/json` (agar error validasi dikembalikan sebagai JSON 422).
- Create: `POST /buku` dengan `FormData`.
- Update: `POST /buku/{id}` + `_method=PUT` (method spoofing).
- Delete: `fetch(..., { method: 'DELETE' })`.
- Setelah berhasil, `loadData()` dipanggil lagi sehingga tabel ter-update otomatis.
- `escapeHtml()` mencegah XSS saat data dimasukkan ke tabel.

**Authorization**
- Middleware `role` (`EnsureUserHasRole`) didaftarkan di `bootstrap/app.php`.
- Route lihat & tambah: `role:admin,petugas`. Route edit, update, hapus: `role:admin`.
- Variabel `isAdmin` di JavaScript hanya untuk menyembunyikan tombol. Keamanan sebenarnya ada di middleware (server), dibuktikan dengan status 403.

**Validasi**
- `BukuRequest`: semua field wajib, `kode_buku` unik (`Rule::unique(...)->ignore($id)` agar saat edit tidak bentrok dengan dirinya sendiri), `stok` integer `min:0`, panjang sesuai kolom.

**CSS kustom** (`public/css/theme.css`), contoh aturan:
1. `.btn:hover` → tombol naik sedikit + bayangan.
2. `.table-hover tbody tr:hover > *` → warna baris saat hover.
3. `.stat-card:hover` → kartu dashboard terangkat.
4. `.badge-role.admin / .petugas` → warna badge role berbeda.
5. `.kode-buku` → font monospace untuk kode buku.
6. `.auth-page` → background gradien halaman login/register.
7. `@media (max-width: 576px)` → penyesuaian tampilan HP.

---

## 9. Checklist pengumpulan

- [ ] ZIP project **tanpa** `vendor/` dan `node_modules/`
- [ ] File migration: `..._add_role_to_users_table.php` dan `Modules/Perpustakaan/database/migrations/..._create_buku_table.php`
- [ ] Screenshot: Register, Login, Dashboard, Data Buku
- [ ] Screenshot tampilan responsif (mode HP)
- [ ] Video 3–5 menit: Login → CRUD AJAX (admin) → hak akses petugas (tombol hilang + 403) → Logout
- [ ] Minimal 10 data buku di MySQL (dari seeder)
