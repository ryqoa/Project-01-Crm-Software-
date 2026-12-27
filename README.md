<<<<<<< HEAD
# Hotel CRM — Acquire MVP (Laravel 12 + MySQL)

## Fitur
- Website E-Mercure Tangerang Center: homepage, daftar kamar, dan promo.
- Customer menjelajah tanpa login, lalu login Google sebelum reservasi.
- Profil membership, preferensi, dan kategori tamu tersimpan di CRM.
- Promo pilihan, email ulang tahun, survei kepuasan, serta tindak lanjut keluhan.
- Kode reservasi, estimasi total harga, status awal `pending`.
- Dashboard admin: statistik database dan grafik reservasi, CRUD kamar dan promo, filter/detail reservasi, serta data tamu dan riwayat pemesanan.
- Struktur MVC dan business logic booking terpisah di `app/Services/BookingService.php`.

## Kebutuhan
PHP 8.2+, Composer 2, MySQL/MariaDB XAMPP. Tailwind CDN dan foto demo memerlukan internet. Node.js tidak wajib untuk menjalankan versi MVP ini.

## Instalasi Windows + XAMPP
1. Extract folder ini ke `C:\xampp\htdocs\hotel-crm`.
2. Start MySQL di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, buat database `hotel_crm` dengan collation `utf8mb4_unicode_ci`.
4. Buka terminal pada folder project, jalankan `composer install`.
5. Salin `.env.example` menjadi `.env`.
6. Pastikan `.env` berisi DB_DATABASE=hotel_crm, DB_USERNAME=root dan DB_PASSWORD= (sesuaikan dengan MySQL lokal).
7. Untuk login Google, buat OAuth Web Client di Google Cloud Console. Tambahkan callback `http://127.0.0.1:8000/login/google/callback`, lalu isi `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI` di `.env`.
8. Jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
9. Buka `http://127.0.0.1:8000`.

Jika `php` tidak dikenali, panggil executable XAMPP langsung:
`C:\xampp\php\php.exe artisan key:generate`
`C:\xampp\php\php.exe artisan migrate --seed`
`C:\xampp\php\php.exe artisan storage:link`
`C:\xampp\php\php.exe artisan serve`

Pastikan PHP CLI Composer adalah PHP 8.2+ dan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath` aktif.

## Login admin demo
URL: `http://127.0.0.1:8000/admin/login`
Email: `admin@hotelcrm.test`
Password: `Admin123!`
Ganti password demo sebelum aplikasi dipakai di luar localhost.

## Otomasi email
Atur SMTP pada `.env` untuk mengirim email sungguhan. Jalankan scheduler Laravel setiap menit agar ucapan ulang tahun dan promo tamu lama dikirim otomatis.

## Batasan MVP
- Promo tampil sebagai informasi; diskon belum diterapkan ke harga reservasi.
- Belum ada payment gateway, notifikasi email/WhatsApp, Retain, dan sinkronisasi inventory per nomor kamar.
- Ketersediaan dihitung berdasarkan jumlah reservasi `pending`/`confirmed` yang tanggalnya tumpang tindih dibandingkan jumlah unit kamar. Perlu penguatan concurrency dan pengujian sebelum penggunaan operasional.
- Data tamu digabung berdasarkan email. Tambahkan kebijakan privasi dan persetujuan penggunaan data sebelum deployment.
- Ini paket source code, folder `vendor` tidak disertakan; `composer install` wajib dilakukan setelah extract.
=======
# Project-01-Crm-Software-
>>>>>>> 835d30008bc638abfca8f7e7a978fcae5e49471f
