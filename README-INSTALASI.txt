PANDUAN INSTALASI - VILA DANAU MATANO (LARAVEL 13 + LARAGON)

PERSYARATAN
- Laragon dengan PHP 8.3 atau lebih baru
- Composer
- MySQL
- Browser modern

LANGKAH 1 - EKSTRAK PROJECT
1. Ekstrak folder vila-danau-matano-laravel13 ke C:\laragon\www\
2. Pastikan hasilnya C:\laragon\www\vila-danau-matano-laravel13

LANGKAH 2 - BUAT DATABASE
1. Jalankan Laragon lalu klik Start All.
2. Buka HeidiSQL atau phpMyAdmin.
3. Buat database bernama vila_danau_matano (collation utf8mb4_unicode_ci).

LANGKAH 3 - INSTALL DEPENDENCIES
1. Buka Terminal Laragon.
2. Jalankan:
   cd C:\laragon\www\vila-danau-matano-laravel13
   composer install
3. Salin .env.example menjadi .env:
   copy .env.example .env
4. Sesuaikan DB_DATABASE, DB_USERNAME, DB_PASSWORD dengan MySQL Laragon.
5. Jalankan:
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link

LANGKAH 4 - JALANKAN WEBSITE
Jalankan:
   php artisan serve
Buka browser:
   http://127.0.0.1:8000

AKUN DEMO
Admin:
  Email    : admin@vilamatano.test
  Password : admin12345

Pengelola:
  Email    : pengelola@vilamatano.test
  Password : pengelola123

FITUR
- Halaman publik: beranda, daftar dan detail vila, pencarian/filter.
- Rekomendasi berbobot: harga 35%, fasilitas 35%, kedekatan danau 30%.
- Reservasi tanpa login, cek status menggunakan kode reservasi.
- Panel login, dashboard, CRUD vila, unit, kelola reservasi, pengguna (Admin).
- Vila baru berstatus Draft; Admin menerbitkan agar muncul di publik.
- Gambar vila disimpan pada storage/app/public/vila.

CATATAN PENTING
1. Data vila contoh pada seeder hanya data demonstrasi, bukan data penginapan yang telah diverifikasi di Sorowako. Ganti dengan data dan foto asli setelah memperoleh izin pemilik.
2. Fasilitas diisi melalui seeder sesuai rancangan.
3. Pembayaran daring, rating/ulasan, peta interaktif, notifikasi email/WhatsApp tidak termasuk rancangan tahap ini.
4. Implementasi ini merupakan starter project yang perlu diuji di komputer lokal. Jalankan php artisan route:list dan periksa halaman setelah instalasi.
5. Untuk produksi, ganti password demo, gunakan HTTPS, atur backup database, dan lakukan pengujian keamanan.
