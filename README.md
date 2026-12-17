# Merch Kampus: Starter Kit Laravel 13

Proyek contoh untuk praktikum **Pemrograman Web**. Berisi landing page, katalog produk, panel admin, dan halaman panduan desain. Semua data fiktif.

Pada praktikum CRUD, mahasiswa melengkapi bagian **Create, Update, dan Delete** di panel admin. Bagian lain sudah tersedia sebagai referensi.

## Prasyarat

| Kebutuhan | Versi | Cek |
|---|---|---|
| PHP | 8.3 atau lebih baru (dosen memakai 8.5) | `php -v` |
| Composer | 2.x | `composer -V` |
| MySQL / MariaDB | XAMPP, Laragon, atau sejenisnya | MySQL harus berstatus *running* |
| Git | terbaru | `git --version` |

Node.js **tidak diperlukan**. Tampilan memakai Bootstrap lewat CDN, jadi komputer harus terhubung internet saat membuka halaman.

> Penting: Laravel 13 butuh PHP 8.3+. Bawaan XAMPP lama (PHP 8.2) tidak cukup. Cek `php -v` lebih dulu.

## Langkah setup

```bash
# 1. Ambil proyek
git clone <URL-REPO> merch-kampus
cd merch-kampus

# 2. Pasang dependensi PHP
composer install

# 3. Salin berkas pengaturan
cp .env.example .env          # Windows CMD: copy .env.example .env

# 4. Buat kunci aplikasi
php artisan key:generate
```

**5. Buat database kosong** bernama `merch_kampus` (utf8mb4_unicode_ci), lewat phpMyAdmin atau:

```bash
mysql -u root -e "CREATE DATABASE merch_kampus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

**6. Periksa `.env`.** Nilai bawaan cocok untuk XAMPP dan Laragon:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=merch_kampus
DB_USERNAME=root
DB_PASSWORD=
```

Jika MySQL Anda memakai password, isi `DB_PASSWORD`.

```bash
# 7. Buat tabel dan isi data awal
php artisan migrate --seed

# 8. Jalankan server
php artisan serve
```

Buka <http://127.0.0.1:8000>.

**Akun admin:** `admin@merch.test` / `password`

## Migrate dan seeding

| Perintah | Fungsi |
|---|---|
| `php artisan migrate` | Menjalankan migration yang belum pernah dijalankan (membuat tabel) |
| `php artisan migrate:status` | Melihat migration mana yang sudah berjalan |
| `php artisan db:seed` | Menjalankan seeder (mengisi data) |
| `php artisan migrate --seed` | Migrate lalu seed sekaligus |
| `php artisan migrate:fresh --seed` | **Menghapus semua tabel**, membuat ulang, lalu seed. Pakai untuk mengulang dari awal |
| `php artisan migrate:rollback` | Membatalkan batch migration terakhir |

Aturan praktis: jika data berantakan atau seeding terjadi dua kali, jalankan `php artisan migrate:fresh --seed`.

## Titik periksa (semua harus cocok sebelum lanjut)

1. `php artisan tinker` lalu `App\Models\Product::count()` menghasilkan **12**. Keluar dengan `exit`.
2. Halaman `/` menampilkan 4 produk unggulan.
3. Halaman `/products` memiliki 2 halaman pagination.
4. Masuk lewat `/login`; dashboard menampilkan **Total produk 12**, **Total stok 355**, **Stok menipis 3**, dan **Nilai persediaan Rp 25.068.000**.

## Halaman yang tersedia

| URL | Keterangan |
|---|---|
| `/` | Landing page |
| `/products` | Katalog, filter `?category=Drinkware` |
| `/products/{slug}` | Detail produk |
| `/styleguide` | Panduan desain (warna, komponen) |
| `/login` | Masuk admin |
| `/admin` | Dashboard |
| `/admin/products` | Daftar produk (Read). Tombol Tambah, Ubah, dan Hapus dibuat di kelas |

## Struktur yang perlu dipahami

```
app/Http/Controllers/
    HomeController.php, ShopController.php, LoginController.php
    Admin/DashboardController.php, Admin/ProductController.php   <- dikembangkan di kelas
app/Models/Product.php                                           <- $fillable ditambahkan di kelas
database/migrations/..._create_products_table.php
database/seeders/ProductSeeder.php, DatabaseSeeder.php
resources/views/
    layouts/app.blade.php, layouts/admin.blade.php
    components/product-card.blade.php, stock-badge.blade.php
    home, shop/, admin/, auth/, styleguide.blade.php
routes/web.php                                                   <- Route::resource ditambahkan di kelas
public/css/merch.css, public/js/app.js
```

## Pemecahan masalah

| Pesan / gejala | Penyebab dan solusi |
|---|---|
| `Your requirements could not be resolved ... php ^8.3` | Versi PHP terlalu lama. Pasang PHP 8.3 atau lebih baru |
| `could not find driver` | Aktifkan `extension=pdo_mysql` di `php.ini`, lalu restart terminal dan server |
| `SQLSTATE[HY000] [1049] Unknown database` | Database `merch_kampus` belum dibuat (langkah 5) |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL belum menyala, atau `DB_HOST`/`DB_PORT` salah |
| `SQLSTATE[HY000] [1045] Access denied` | `DB_USERNAME`/`DB_PASSWORD` di `.env` tidak cocok |
| `No application encryption key has been specified` | Jalankan `php artisan key:generate` |
| Mengubah `.env` tetapi tidak berpengaruh | Jalankan `php artisan config:clear`, lalu restart `serve` |
| `Base table or view already exists` | Jalankan `php artisan migrate:fresh --seed` |
| `Duplicate entry ... for key 'products_slug_unique'` | Seeder dijalankan dua kali. Jalankan `php artisan migrate:fresh --seed` |
| `Table '...sessions' doesn't exist` | Migration belum dijalankan. Jalankan `php artisan migrate` |
| Tampilan polos tanpa gaya | Komputer tidak terhubung internet (Bootstrap dimuat dari CDN) |
| Port 8000 sudah dipakai | `php artisan serve --port=8001` |

## Uji otomatis (opsional)

```bash
php artisan test
```

Pengujian memakai database SQLite dalam memori, sehingga ekstensi `pdo_sqlite` harus aktif di PHP.

## Catatan

- `composer install` mengambil versi terbaru Laravel 13.x yang cocok.
- Folder `resources/css` dan `resources/js` serta `package.json` bawaan Laravel tidak dipakai pada proyek ini.
# SouvenirParmad
# parmadsouvenir
