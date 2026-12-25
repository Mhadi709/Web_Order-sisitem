# Lapis & Seduh

Aplikasi pemesanan kafe berbasis Laravel untuk Lapis & Seduh. Pelanggan dapat melihat menu minuman dan dessert, mengatur profil serta preferensi gula, memesan untuk diambil di outlet Senopati, dan melacak status pesanan dengan kode pengambilan. Admin dapat mengelola produk dan menyiapkan pesanan.

## Teknologi

- Laravel 13.49.0
- PHP 8.6.1
- MySQL 8+
- Composer 2

## Fitur sistem

- Halaman beranda dan katalog menu minuman serta dessert.
- Detail produk, kategori, stok, dan keranjang belanja.
- Registrasi, login, profil pelanggan, nomor telepon, serta preferensi gula.
- Login dan pendaftaran pelanggan melalui Google OAuth (memerlukan kredensial OAuth di `.env`).
- Checkout dengan pembayaran simulasi dan pilihan ambil di Outlet Senopati.
- Pelacakan pesanan dengan kode pengambilan; admin dapat memperbarui status pesanan.
- Halaman admin untuk mengelola produk dan pesanan.

Urutan status pesanan: menunggu pembayaran, diproses, siap diambil, lalu selesai. Pembayaran pada aplikasi ini hanya simulasi lokal.

Foto beranda, katalog, profil, dan detail produk berasal dari gambar yang tertanam pada desain referensi dan disimpan sebagai aset lokal di `public/images/design/`; tidak perlu memuat foto produk dari layanan eksternal. Untuk menyelaraskan katalog pada database yang sudah ada, jalankan `php artisan db:seed`. URL gambar khusus yang sudah Anda atur tetap dipertahankan. Foto produk dapat diatur dari halaman admin menggunakan URL publik atau path aset lokal, misalnya `/images/design/iced-uji-matcha-latte.jpg`.

## Menjalankan aplikasi

1. PHP 8.6.1 sudah disalin ke `C:\laragon\bin\php\php-8.6.1-Win32-vs18-x64`; Composer 2.11.4 tersedia sebagai `composer-latest.bat` di `C:\laragon\bin\composer`. Di PowerShell, pilih keduanya untuk sesi terminal:

   ```powershell
   $env:Path = "C:\laragon\bin\php\php-8.6.1-Win32-vs18-x64;C:\laragon\bin\composer;$env:Path"
   php -v
   composer-latest.bat --version
   ```

   PHP Laragon lama (8.1) tidak memenuhi syarat Laravel 13.
2. Pasang dependensi:

   ```powershell
   composer-latest.bat install
   ```

3. Salin `.env.example` menjadi `.env`, sesuaikan konfigurasi MySQL dan kredensial admin, lalu buat database:

   ```sql
   CREATE DATABASE laravel_order CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   Untuk login Google, buat OAuth Client ID tipe Web di Google Cloud Console. Masukkan `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` ke `.env`, lalu daftarkan URI yang sama dengan `GOOGLE_REDIRECT_URI` (secara default `${APP_URL}/auth/google/callback`) sebagai Authorized redirect URI. Pastikan host dan port sama dengan alamat yang digunakan saat membuka aplikasi.
4. Siapkan key, skema, dan data contoh:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   ```

5. Jalankan server lokal:

   ```powershell
   php artisan serve
   ```

6. Buka URL yang ditampilkan Artisan. Akun admin demo memakai `admin@example.com` dengan password `ChangeMe123!`, kecuali nilainya diganti di `.env`. Ganti password demo sebelum aplikasi dipakai di luar lingkungan lokal.

Pesanan pada demo ini menggunakan alur ambil di outlet Senopati. Pembayaran hanya simulasi lokal; aplikasi tidak memproses uang sungguhan atau terhubung ke payment gateway.

## Pengujian

```powershell
php artisan test
```

Pengujian menggunakan SQLite in-memory dan tidak memerlukan server MySQL.
