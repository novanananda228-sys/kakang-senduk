APLIKASI VOTING KAKANG SENDUK PONOROGO
=======================================

PERSYARATAN
- XAMPP (Apache dan MySQL)
- PHP 8.0+ disarankan
- Browser modern
- Koneksi internet untuk memuat Bootstrap CDN dan Google Fonts

CARA INSTALASI
1. Ekstrak folder voting-kakang-senduk ke C:\xampp\htdocs\
2. Buka XAMPP, jalankan Apache dan MySQL.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, pilih file database.sql dari folder proyek, lalu klik Import.
   Alternatif: buka tab SQL dan jalankan seluruh isi database.sql.
5. Periksa config/koneksi.php. Pengaturan bawaan XAMPP: host localhost, user root,
   password kosong, database db_voting_kakang_senduk.
6. Buka http://localhost/voting-kakang-senduk/

MEMBUAT AKUN ADMIN
1. Daftar akun melalui http://localhost/voting-kakang-senduk/auth/register.php
2. Buka phpMyAdmin > database db_voting_kakang_senduk > tabel users > tab SQL.
3. Jalankan perintah berikut dengan email akun yang baru didaftarkan:
   UPDATE users SET role='admin' WHERE email='email-kamu@contoh.com';
4. Logout, lalu login kembali. Menu Panel Admin akan tersedia.
   Jangan membagikan akun admin kepada orang lain.

URUTAN PENGGUNAAN
1. Login sebagai admin.
2. Tambahkan kontestan Kakang dan Senduk di menu Kontestan.
3. Pemilih dapat membuka menu Voting kapan saja tanpa perlu membuat akun atau login.
4. Tekan tombol Vote berulang kali untuk menambahkan beberapa suara kepada
   kontestan mana pun. Setiap klik menambahkan satu suara.
5. Lihat hasil melalui menu Klasemen atau panel admin.

PEMBARUAN DATABASE UNTUK PROYEK YANG SUDAH TERPASANG
Untuk mengaktifkan voting berulang pada database lama, jalankan perintah berikut
di phpMyAdmin > database db_voting_kakang_senduk > tab SQL. Abaikan perintah DROP
INDEX jika indeks terkait memang tidak ada:
   ALTER TABLE voting DROP INDEX unik_voting_token_kategori;
   ALTER TABLE voting DROP INDEX unik_voting_user_kategori;

FITUR
- Registrasi dan login pemilih (password_hash/password_verify).
- Role admin dan pemilih.
- CRUD kontestan serta upload foto JPG/PNG/WEBP maksimal 3 MB.
- Voting terpisah Kakang dan Senduk.
- Voting berulang untuk setiap kontestan; satu klik menambahkan satu suara.
- Voting selalu tersedia dan tidak dibatasi periode.
- Klasemen dan persentase suara.
- Dashboard statistik, data pemilih, hasil voting, pengaturan periode.
- Prepared statements, escaping output, dan token CSRF pada form POST.

CATATAN PENTING UNTUK PROYEK SEKOLAH
- Ini adalah starter project pembelajaran, bukan sistem pemilihan resmi/produksi.
- Voting tanpa login dan tanpa batas dapat dimanipulasi dan digunakan untuk spam.
  Jangan gunakan sebagai hasil resmi tanpa autentikasi dan pembatasan suara.
- Untuk penggunaan publik nyata, perlu audit keamanan, HTTPS, proteksi spam/rate limit,
  kebijakan privasi, backup, logging, serta pengujian lebih lanjut.
- File upload perlu konfigurasi server yang aman. Jangan izinkan eksekusi PHP di folder uploads.
- Periode voting yang dikelola admin hanya menjadi informasi dan tidak membatasi voting.
- Pastikan folder uploads dapat ditulisi oleh Apache.
