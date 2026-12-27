# Ruang Barber — Sistem Informasi Internal

Aplikasi web internal barbershop **Ruang Barber** (Lhokseumawe, Aceh) berbasis Laravel 12 + MySQL + Blade + Bootstrap 5, mencakup landing page publik dan dashboard internal untuk Admin/Supervisor serta Kapster.

## Kebutuhan Sistem

- PHP >= 8.2 (disarankan 8.2.x) dengan ekstensi `pdo_mysql`, `gd`, `mbstring`, `openssl`, `fileinfo`
- MySQL 8.x
- Composer
- Node.js **tidak diperlukan** (seluruh aset Bootstrap 5.3.3, Bootstrap Icons 1.11.3, dan font sudah tersedia lokal di `public/vendor` dan `public/fonts`)

## Instalasi

```bash
composer install
cp .env.example .env          # jika .env belum ada
php artisan key:generate      # jika APP_KEY belum terisi
```

Sesuaikan konfigurasi database di `.env`:

```env
APP_URL=https://ruangbarber.test
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ruangbarber
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```

Buat database `ruangbarber` di MySQL, lalu jalankan migrasi + seeder:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Untuk pengembangan lokal, buka `http://127.0.0.1:8000` (server bawaan PHP belum melayani HTTPS). Di server produksi, arahkan `APP_URL` ke domain HTTPS Anda (mis. `https://ruangbarber.id`); saat `APP_ENV=production`, aplikasi otomatis memaksa seluruh URL yang dihasilkan memakai skema `https` melalui `URL::forceScheme('https')` di `AppServiceProvider`. Pastikan web server/proxy meneruskan header `X-Forwarded-Proto: https` dan pertimbangkan `SESSION_SECURE_COOKIE=true` di `.env` produksi.

## Akun Login (Hasil Seeder)

| Peran | Nama | Username | Password | Keterangan |
| --- | --- | --- | --- | --- |
| Admin / Supervisor (Super Admin & Head Capster) | **Dwi Maulana** | `admin` | `admin123` | Akses penuh seluruh modul |
| Kapster | Fajar Nugroho | `kapster` | `kapster123` | Terhubung ke data staf **Fajar Nugroho** (Kapster Senior) |

Owner Ruang Barber: **Ramses**. Nama owner dan head capster ditampilkan di section About dan footer landing page, serta dapat diubah melalui `config/ruangbarber.php` (`owner`, `head_capster`).

Password disimpan dalam bentuk hash (`bcrypt`) melalui cast `hashed` pada model `User`. Data contoh (6 staf, 3 pemasok, 8 barang operasional, 6 produk grooming beserta foto contoh) dibuat oleh seeder dan mudah dikenali sebagai data awal.

## Ringkasan Modul

| Modul | Peran | Ringkasan |
| --- | --- | --- |
| Landing Page (`/`) | Publik | Hero, About, Services (informasional), Products (katalog dari database, tanpa transaksi online), Gallery dengan lightbox, Contact & Location (peta), Footer. Tombol Book Now / Book an Appointment hanya mengarah ke WhatsApp — **tidak ada sistem booking online**. |
| Autentikasi | Publik | Login/logout berbasis session, rate limit 5 percobaan/menit, akun kapster otomatis ditolak bila data staf tidak aktif/dihapus. |
| Dashboard | Admin, Kapster | Statistik real-time dari database. Admin: ringkasan stok, produk, pengadaan, omzet, grafik penjualan 7 hari, kehadiran hari ini, stok menipis, aktivitas stok, pengadaan terbaru. Kapster: status check-in/check-out hari ini dan riwayat pemakaian sendiri. |
| Master Data | Admin | CRUD Barang Operasional, Produk Grooming (kategori, deskripsi, foto, harga beli/jual, status), Pemasok, dan Staf (opsional akun login kapster). Soft delete untuk menjaga riwayat. |
| Pengadaan Barang | Admin | Buat pengadaan multi-item dengan snapshot harga beli, lalu penerimaan barang sebagian atau penuh. Penerimaan menambah stok, mencatat `stock_movements` bertipe `masuk` dengan referensi `pengadaan`, dan mengisi `received_at` dalam satu transaksi database. |
| Manajemen Stok | Admin | Daftar stok dengan filter tipe/kategori/status (Normal, Menipis, Habis), detail barang, riwayat mutasi masuk/keluar/penjualan, dan notifikasi stok menipis di topbar. |
| Pemakaian Operasional | Admin, Kapster | Kapster mencatat pemakaian barang operasional (stok berkurang, mutasi `keluar` referensi `operasional`); kapster hanya melihat riwayat pemakaiannya sendiri. |
| Penjualan / POS | Admin | Katalog produk grooming, pencarian & filter kategori, keranjang, hitung subtotal/total/kembalian, pembayaran, simpan transaksi, struk cetak, dan riwayat penjualan. Stok berkurang dengan row lock (`lockForUpdate`) dan tidak pernah negatif. |
| Kehadiran | Admin | Monitoring kehadiran harian seluruh staf, riwayat absensi dengan filter, dan detail absensi. |
| Kehadiran Saya | Kapster | Check-in/check-out dengan timestamp server, satu catatan per staf per hari, check-out hanya setelah check-in, riwayat dan rekap bulanan pribadi. |
| Laporan | Admin | Laporan Stok, Penjualan, dan Kehadiran per bulan/tahun: pratinjau di layar dan unduh PDF (DomPDF, A4 landscape). |
| Pengaturan Akun | Admin, Kapster | Ubah nama lengkap/username dan ganti password dengan verifikasi password saat ini. |

## Struktur Database (11 Tabel Utama)

`roles`, `users`, `staff`, `suppliers`, `products`, `procurements`, `procurement_details`, `stock_movements`, `sales`, `sale_details`, `attendances`.

- Nama primary key mengikuti dokumen Design: `id_role`, `id_user`, `id_staff`, `id_supplier`, `id_product`, `id_procurement`, `id_procurement_detail`, `id_movement`, `id_sale`, `id_sale_detail`, `id_attendance`.
- Uang disimpan sebagai `DECIMAL(15,2)`; tipe data berulang menggunakan `ENUM`/`VARCHAR` dengan konstanta pada model.
- `products`, `staff`, `suppliers` menggunakan soft delete; riwayat transaksi, mutasi, dan absensi tetap tersimpan dan dapat menampilkan data yang sudah dihapus.
- Operasi stok (penerimaan, pemakaian operasional, penjualan) dibungkus `DB::transaction` + `lockForUpdate()` dan mencatat setiap perubahan ke `stock_movements`.

## Arsitektur

- **Models**: `app/Models` — relasi Eloquent, accessor label/tone/code, scope (`operational`, `grooming`, `active`, `lowStock`).
- **Controllers**: `app/Http/Controllers` — tipis, delegasi logika bisnis ke service.
- **Services**: `app/Services` — `ProcurementService`, `InventoryService`, `SalesService`, `AttendanceService`, `ReportService`.
- **Form Requests**: `app/Http/Requests` — validasi dan pesan berbahasa Indonesia.
- **Middleware**: `EnsureUserRole` (alias `role`) di `bootstrap/app.php` — otorisasi backend untuk rute `role:admin` dan `role:kapster`.
- **Views**: `resources/views` — layout `layouts/app` (dashboard) dan `layouts/landing` (publik), komponen Blade di `resources/views/components`, tampilan PDF DomPDF di `resources/views/pdf`.
- **Konfigurasi konten landing**: `config/ruangbarber.php` (nama brand, alamat, nomor WhatsApp, jam operasional, layanan, galeri, headline).

## Pengujian

Pengujian memakai database MySQL terpisah `ruangbarber_test` (diatur di `phpunit.xml`) sehingga database pengembangan `ruangbarber` tidak terhapus.

```bash
# buat sekali
mysql -uroot -e "CREATE DATABASE IF NOT EXISTS ruangbarber_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

vendor/bin/phpunit
```

Cakupan pengujian (80 test, 507 assertion): render landing page, autentikasi & rate limit, otorisasi role (kapster ditolak 403 di rute admin dan sebaliknya), CRUD master data, alur pengadaan & penerimaan sebagian/penuh, pemakaian operasional, POS (stok, pembayaran, snapshot harga), aturan absensi, laporan pratinjau + PDF, serta pengaturan akun.

## Asumsi dan Catatan Implementasi

1. **Landing page mengikuti master prompt** (Modern Urban Barbershop) menggunakan palet Deep Teal `#004C45`, font Manrope + Inter, dan tombol pemesanan yang hanya membuka WhatsApp. Layanan bersifat informasional; produk hanya katalog yang dibeli di outlet melalui POS.
2. **Nomor WhatsApp, alamat, jam operasional, link Google Maps (`https://maps.app.goo.gl/wg9FApjbnKwrDJni8`), owner (Ramses), head capster (Dwi Maulana), dan konten landing** diambil dari `config/ruangbarber.php` (dapat disesuaikan tanpa mengubah view). Peta di landing page memakai koordinat `5.2362573,97.0260679` (Ruang & Barbershop) agar pin embed sesuai dengan link Google Maps tersebut.
3. Semua tautan eksternal di aplikasi (WhatsApp, Instagram, Google Maps, font/aset lokal) menggunakan **HTTPS**; tidak ada tautan `http://` yang dihasilkan aplikasi.
4. **Status pengadaan** memiliki tiga nilai: `menunggu_penerimaan`, `diterima_sebagian` (penerimaan parsial), dan `diterima`. Dokumen Design hanya menyebut menunggu/diterima; status parsial ditambahkan agar penerimaan bertahap tercatat akurat.
5. **Kolom tambahan** yang tidak dirinci pada Design namun dibutuhkan Analisis: `category`, `description`, `photo`, `status` pada `products`; `payment_amount` dan `change_amount` pada `sales`; `received_at` pada `procurements`; `unit` untuk satuan barang.
6. **Laporan** memakai periode bulanan (bulan + tahun). Stok akhir periode dihitung mundur dari stok terkini dikurangi mutasi setelah akhir periode, lalu stok awal = stok akhir − masuk + keluar, sehingga angka laporan konsisten dengan stok terkini.
7. **Kapster** hanya melihat riwayat pemakaian operasional miliknya sendiri; admin melihat seluruh riwayat. Kapster tidak melihat harga beli barang operasional.
8. **Foto produk default** hasil seeder memakai file di `public/images/products`; foto yang diunggah admin disimpan di `storage/app/public/products`.
9. **Pengaturan akun** tersedia untuk kedua peran; kapster yang datanya dinonaktifkan/dihapus otomatis logout saat mengakses halaman ber-role.

## Lisensi

Proyek ini dibuat untuk keperluan akademik (RPL) Ruang Barber.
