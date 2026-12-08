# Sisimba.id — Website Jual Hewan Kurban

Projek UAS **Pemrograman Web** — website jual hewan kurban (kambing, domba, sapi)
dibuat dengan **Laravel 13**, **MySQL**, dan **Blade**.

## Fitur

- **Halaman publik**: Beranda, Katalog Hewan (search, filter jenis, pagination), Detail Hewan, Tentang Kami, Form Pesanan
- **Masuk / Daftar**: login pakai Nomor WhatsApp + password (session Laravel)
- **CRUD Hewan (admin)**: tambah, lihat, ubah, hapus hewan + upload foto — pakai `Route::resource()` sesuai materi Pertemuan 11
- **Data Pesanan (admin)**: lihat pesanan yang masuk
- **Validasi server-side**: `$request->validate()`, `@error`, `old()`, `@csrf`, `@method()`
- **Relasi Eloquent**: `Hewan hasMany Pesanan`, `Pesanan belongsTo Hewan` (materi Pertemuan 12)
- **Responsive**: tampilan mobile otomatis menyesuaikan (CSS media query)

## Cara Menjalankan (local)

1. **Kebutuhan**: PHP ≥ 8.2, Composer, dan MySQL (XAMPP/Laragon) sudah jalan.

2. **Buat database MySQL** (sekali saja):

   Buat database bernama `sisimba`. Lewat phpMyAdmin atau SQL:

   ```sql
   CREATE DATABASE IF NOT EXISTS sisimba CHARACTER SET utf8mb4;
   ```

   File `.env` sudah disiapkan untuk local:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sisimba
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Kalau password MySQL-mu ada, isi di `DB_PASSWORD=`.

3. **Install dependency + siapkan database:**

   ```bash
   composer install
   php artisan migrate --seed
   ```

4. **Jalankan server:**

   ```bash
   php artisan serve
   ```

   Lalu buka **http://localhost:8000**

## Akun untuk demo

| Role  | Nomor WhatsApp | Password |
|-------|----------------|----------|
| Admin | 081234567890   | admin123 |
| User  | 089876543210   | budi123  |

- Login admin → muncul tombol **Admin** di navbar untuk CRUD hewan & data pesanan.
- Login user biasa → bisa pesan hewan dari katalog.

## Struktur Kode (ikut materi MVC)

```
Route → Controller → Model (Eloquent) → Database → Blade
```

| Bagian                             | File                                                                 |
|------------------------------------|----------------------------------------------------------------------|
| Routes                             | `routes/web.php`                                                     |
| Halaman publik                     | `app/Http/Controllers/HomeController.php`, `HewanController.php`     |
| CRUD hewan (7 method resource)     | `app/Http/Controllers/Admin/HewanController.php`                     |
| Masuk / Daftar                     | `app/Http/Controllers/AuthController.php`                            |
| Pesanan                            | `app/Http/Controllers/PesananController.php`                         |
| Model + relasi                     | `app/Models/Hewan.php`, `Pesanan.php`, `User.php`                    |
| Migrasi database                   | `database/migrations/*`                                              |
| Data awal                          | `database/seeders/DatabaseSeeder.php`                                |
| Tampilan (Blade)                   | `resources/views/*`                                                  |
| Style                              | `public/css/style.css`                                               |

## Hosting via Cloudflare Tunnel (ciutat tanpa VPS)

Komputer sendiri yang jadi server, lalu dibagikan ke internet lewat tunnel Cloudflare.
Sudah disiapkan script `mulai-hosting.bat` — tinggal dobel klik.

Intinya ada 2 program yang jalan bareng:

```bash
php artisan serve --host=0.0.0.0 --port=8000        # server lokal
cloudflared tunnel --url http://localhost:8000      # biar bisa diakses publik
```

Tunnel (yang kedua) akan menampilkan alamat seperti:

```
https://xxxx-yyyy.trycloudflare.com
```

Alamat itu yang dibagikan — bisa dibuka siapa saja selama 2 program ini jalan.

Catatan:
- URL quick tunnel **berubah-ubah tiap restart** (acak) dan kadang kena rate limit
  (error 429) kalau terlalu sering dibuat — tunggu 1-2 menit lalu coba lagi.
- Sebelum demo, sebaiknya ubah di `.env`: `APP_DEBUG=false` biar error gak lekan ke orang lain.
- Konfigurasi `trustProxies` di `bootstrap/app.php` sudah disiin, jadi foto/aset/form
  otomatis pakai domain publik.

## Mau URL yang tetap (tidak berubah-ubah)?

Butuh akun Cloudflare (gratis) + domain yang terdaftar di Cloudflare:

```bash
cloudflared tunnel login                                   # buka browser, login
cloudflared tunnel create sisimba                          # buat tunnel bernama
cloudflared tunnel route dns sisimba demo.domainkamu.com   # sambungkan subdomain
cloudflared tunnel run sisimba                             # jalankan
```

Setelah itu website bisa diakses di `https://demo.domainkamu.com` secara permanen.

## Nanti saat mau hosting

1. Ubah di `.env`:

   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-kamu.com

   DB_HOST=host-database-dari-hosting
   DB_DATABASE=nama_db_hosting
   DB_USERNAME=user_db_hosting
   DB_PASSWORD=password_db_hosting
   ```

2. Jalankan `php artisan migrate --seed` di server (atau import SQL dari phpMyAdmin lokal).
3. Kalau pakai cPanel: upload semua file ke folder project, arahkan domain ke folder `public/`.
