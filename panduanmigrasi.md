Di Windows Laragon
- Ekstrak proyek ke folder kerja Laragon
- Pastikan versi PHP Laragon sesuai dan ekstensi `pdo_sqlite` serta `sqlite3` aktif
- Buat `.env` lokal dari `.env.example`; nilai SQLite tetap `DB_CONNECTION=sqlite` dan `DB_DATABASE=database/database.sqlite`
- Pastikan file `database/database.sqlite` tersedia
- Jalankan: `composer install`, `php artisan key:generate`, `php artisan config:clear`, `php artisan migrate:status`, `php artisan migrate`, `php artisan route:list`, `php artisan test`
- Jangan menjalankan `key:generate` jika `APP_KEY` harus dipertahankan untuk lingkungan yang sama
- Jika virtual host, document root menunjuk ke folder `public` Laravel

Pemeriksaan setelah perpindahan
- Homepage, route bernama, CSS, JavaScript, gambar, dan font berhasil dimuat
- Tidak ada error akibat perbedaan kapitalisasi nama file atau namespace
- SQLite tersambung ke file `database/database.sqlite` dalam root proyek
- Migration berjalan dan status tabel sesuai
- Tidak ada path absolut (`/home/...`, `C:\...`) atau nama pengguna komputer di source code
- Jalankan `php artisan route:list` dan `php artisan test` di kedua lingkungan
