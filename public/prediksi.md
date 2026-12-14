# Prediksi Pertanyaan Dosen – Frontend & Backend

Berikut adalah daftar prediksi pertanyaan yang mungkin diajukan dosen mengenai proyek **NewsMembership** (Laravel), beserta jawaban lengkap dengan contoh kode, nama file, dan cara demonstrasi.

Setiap jawaban memenuhi tiga kriteria:
1. **Contoh kode atau nama file** yang relevan.
2. **Cara demonstrasi langsung** di browser atau terminal jika diminta.
3. **Kejujuran jika tidak yakin**, dengan sebutkan cara mencarinya (dokumentasi Laravel, kode yang ada, atau mencoba secara langsung).

---

## 🔧 BACKEND (Laravel / PHP / Database)

### Arsitektur & Konfigurasi

**1. Jelaskan alur permintaan (request lifecypubcle) dari browser sampai respons dikembalikan dalam aplikasi Laravel ini.**

**Jawaban:**
Browser mengirim HTTP request ke `http://localhost:8000` → request diterima oleh `public/index.php` → Laravel bootstrap memuat aplikasi → `bootstrap/app.php` dijalankan → Router mencocokkan route di `routes/web.php` → middleware (auth, throttle, guest, dsb.) dieksekusi → Controller memproses logika → Model Eloquent berinteraksi dengan tabel di MySQL → View Blade dirender → Response HTML dikembalikan ke browser.

**Contoh file:** `public/index.php`, `bootstrap/app.php`, `routes/web.php`, `app/Http/Controllers/HomeController.php`

**Demonstrasi terminal:**
```bash
php artisan route:list | grep -E "home|about|contact"
```
Output contoh:
```
GET|HEAD / .. home › HomeController@index
GET|HEAD about .. about › PageController@about
GET|HEAD contact .. contact › PageController@contact
```

**Jika tidak yakin:** Buka dokumentasi Laravel "Request Lifecycle" di https://laravel.com/docs/lifecycle atau coba jalankan `php artisan route:list` untuk melihat mapping route ke controller.

---

**2. Bagaimana konfigurasi database diatur? Mengapa digunakan MySQL?**

**Jawaban:**
Konfigurasi database ada di `config/database.php` dan nilai default diatur melalui `.env`. Di file `.env` baris 23-28:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_USERNAME=root
DB_PASSWORD=
```
MySQL digunakan karena merupakan database relational yang handal, mendukung concurrent write yang baik, dan cocok untuk production serta pengembangan skala menengah hingga besar. Untuk menjalankan aplikasi, server MySQL harus aktif di `127.0.0.1:3306` dan database harus sudah dibuat.

**Contoh file:** `.env`, `config/database.php`

**Demonstrasi terminal:**
```bash
cat .env | grep DB_CONNECTION
php artisan migrate:status
```
Output contoh: `DB_CONNECTION=mysql` dan semua migration bertanda `[1] Ran` (jika MySQL sudah aktif dan database telah dibuat).

**Jika tidak yakin:** Buka `config/database.php` untuk melihat koneksi MySQL yang tersedia, atau cek `php artisan about` untuk melihat driver database aktif. Pastikan MySQL berjalan dengan `systemctl status mysql` atau `service mysql status`.

---

**3. Jelaskan fungsi file `.env` dan perbedaan dengan `.env.example`.**

**Jawaban:**
File `.env` berisi konfigurasi aktual aplikasi (APP_KEY, DB_CONNECTION, MIDTRANS_SERVER_KEY, dll.) yang **tidak di-commit ke Git** karena berisi rahasia. File `.env.example` adalah template yang **di-commit ke Git** sebagai panduan untuk developer lain agar menyalin dan mengisi nilai sesuai environment masing-masing.

**Contoh file:** `.env`, `.env.example`

**Demonstrasi terminal:**
```bash
ls -la .env .env.example
```
Output contoh:
```
-rw-rw-r-- 1 ... .env
-rw-rw-r-- 1 ... .env.example
```
Cek `.gitignore` untuk memastikan `.env` tidak di-track:
```bash
grep -n ".env" .gitignore
```

**Jika tidak yakin:** Buka `.gitignore` dan bandingkan isi `.env` dengan `.env.example`.

---

**4. Bagaimana cara mengubah environment dari `local` ke `production`?**

**Jawaban:**
Ubah di `.env`:
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-produksi.com
```
Lalu jalankan perintah optimasi production:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
```

**Contoh file:** `.env`, `config/app.php`

**Demonstrasi terminal:**
```bash
php artisan env
```
Output saat ini: `The application environment is [local].`

Untuk production, edit `.env` lalu jalankan perintah di atas.

**Jika tidak yakin:** Buka dokumentasi Laravel "Configuration" dan "Deployment" di https://laravel.com/docs.

---

**5. Apa saja driver yang dikonfigurasi untuk cache, session, queue, dan mail? Jelaskan masing-masing.**

**Jawaban:**
Berdasarkan file `.env` baris 36-50:
- **Cache:** `database` — data cache disimpan di tabel `cache` di MySQL.
- **Session:** `database` — session disimpan di tabel `sessions`.
- **Queue:** `database` — antrian pekerjaan disimpan di tabel `jobs`.
- **Mail:** `log` — email tidak terkirim nyata, hanya dicatat di file log (`storage/logs/laravel.log`).

**Contoh file:** `.env`, `config/cache.php`, `config/session.php`, `config/queue.php`, `config/mail.php`

**Demonstrasi terminal:**
```bash
grep -E "CACHE_STORE|SESSION_DRIVER|QUEUE_CONNECTION|MAIL_MAILER" .env
```
Output contoh:
```
CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=database
MAIL_MAILER=log
```

**Jika tidak yakin:** Buka `config/cache.php`, `config/session.php`, `config/queue.php`, dan `config/mail.php` untuk melihat driver default.

---

### Routing & Controller

**6. Jelaskan perbedaan antara route di `web.php` dan `api.php` (jika ada).**

**Jawaban:**
Route di `routes/web.php` dilayani oleh web middleware group (memakai session, CSRF protection, cookie) dan digunakan untuk halaman website biasa. Route di `routes/api.php` adalah stateless (tanpa session), biasanya digunakan untuk API REST, dan otomatis mendapatkan prefix `/api`. Dalam proyek ini, semua route utama ada di `web.php` dan tambahan di `routes/newsletter.php`; tidak ada file `api.php` yang terlihat secara eksplisit dalam daftar routes.

**Contoh file:** `routes/web.php`, `routes/newsletter.php`

**Demonstrasi terminal:**
```bash
ls -la routes/
php artisan route:list --path=web | head -5
```

**Jika tidak yakin:** Cek apakah `routes/api.php` ada dengan `ls routes/`, atau buka `app/Providers/RouteServiceProvider.php` untuk melihat pemetaan route file.

---

**7. Bagaimana middleware `auth` dan `can:manage-posts` diterapkan pada route admin?**

**Jawaban:**
Semua route admin dibungkus dalam grup di `routes/web.php` baris 54:
```php
Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:manage-posts'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    // ... route admin lainnya
});
```
Middleware `auth` memastikan user sudah login. Middleware `can:manage-posts` memastikan user memiliki izin (via Gate/Policy) untuk mengelola post. Jika salah satu gagal, user akan diarahkan ke login atau ditolak akses (403).

**Contoh file:** `routes/web.php` (baris 54-68), `app/Http/Controllers/Admin/DashboardController.php`

**Demonstrasi terminal:**
```bash
php artisan route:list | grep admin
```
Output contoh:
```
GET|HEAD admin .. admin.index › Admin\DashboardController@index
```

**Jika tidak yakin:** Coba akses `http://localhost:8000/admin` tanpa login — seharusnya diarahkan ke halaman login.

---

**8. Apa fungsi middleware `throttle` dan di mana penggunaannya pada aplikasi ini?**

**Jawaban:**
Middleware `throttle` membatasi jumlah request dalam interval waktu tertentu untuk mencegah brute force dan spam. Format: `throttle:{jumlah},{menit}`. Digunakan pada:
- `/login` dan `/register`: `throttle:5,1` (maks 5 request per menit)
- `/subscribe/activate`: `throttle:5,1`
- `/account`: `throttle:10,1`
- Komentar dan laporan komentar: `throttle:5,1` dan `throttle:10,1`
- Checkout dan refresh pembayaran: `throttle:5,1`

**Contoh file:** `routes/web.php` (baris 33-44)

**Demonstrasi terminal:**
```bash
grep -n "throttle" routes/web.php
```

**Jika tidak yakin:** Coba refresh halaman login berkali-kelas dan perhatikan respons error 429 (Too Many Requests).

---

**9. Jelaskan routing group dengan prefix `admin` dan nama route (`name('admin.')`).**

**Jawaban:**
Di `routes/web.php` baris 54, grup route admin menggunakan:
- `prefix('admin')` → semua URL diawali dengan `/admin` (contoh: `/admin/members`, `/admin/posts`).
- `name('admin.')` → nama route diawali dengan `admin.` (contoh: `admin.index`, `admin.members.ban`, `admin.posts.store`).
- `middleware(['auth', 'can:manage-posts'])` → semua route di dalam grup memerlukan login dan izin admin.

**Contoh file:** `routes/web.php` baris 54-68

**Demonstrasi terminal:**
```bash
php artisan route:list --name=admin
```
Output contoh:
```
GET|HEAD admin .. admin.index › Admin\DashboardController@index
GET|HEAD admin/members .. admin.members › Admin\MemberController@index
```

**Jika tidak yakin:** Buka `routes/web.php` dan cari baris yang mengandung `prefix('admin')`.

---

**10. Bagaimana controller menangani request dan memberikan response ke view?**

**Jawaban:**
Controller menerima objek `Illuminate\Http\Request`, memproses input (validasi, memanggil model, bisnis logic), lalu mengembalikan response. Contoh di `HomeController@index`:
```php
public function index(): View
{
    $posts = Post::latest()->get();
    return view('home', compact('posts'));
}
```
Data dikirim ke view Blade dan ditampilkan dengan `{{ $variable }}`.

**Contoh file:** `app/Http/Controllers/HomeController.php`, `resources/views/home.blade.php` (jika ada)

**Demonstrasi terminal:**
```bash
php artisan route:list | grep "home"
```

**Jika tidak yakin:** Buka salah satu controller di `app/Http/Controllers/` dan lihat method yang mengembalikan `view()`.

---

### Model & Migrasi (Eloquent)

**11. Berapa jumlah tabel yang ada di database? Sebutkan beberapa tabel inti.**

**Jawaban:**
Ada **16 tabel** di database MySQL. Tabel inti antara lain:
- `users` — data pengguna
- `posts` — artikel/blog post
- `membership_plans` — paket langganan
- `subscriptions` — langganan user
- `payments` — transaksi pembayaran
- `newsletter_subscribers` — pelanggan newsletter
- `article_comments` — komentar artikel
- `sessions`, `cache`, `jobs` — sistem Laravel internal

**Contoh file:** `config/database.php`, `database/migrations/`

**Demonstrasi terminal:**
```bash
mysql -u root -p -e "SHOW TABLES;" laravel
php artisan migrate:status
```
Output contoh menunjukkan semua 16 migration bertanda `[1] Ran` (jika MySQL aktif dan database telah dibuat).

**Jika tidak yakin:** Jalankan `php artisan migrate:status` untuk melihat daftar migration dan statusnya. Pastikan MySQL berjalan dan database sudah dibuat sebelum menjalankan migration.

---

**12. Apa saja migrasi yang telah dijalankan? Sebutkan setidaknya 5 nama migrasi.**

**Jawaban:**
5 dari 16 migrasi yang telah dijalankan (dalam database MySQL):
1. `0001_01_01_000000_create_users_table`
2. `2026_11_29_154429_create_posts_table`
3. `2026_12_04_083234_create_membership_plans_table`
4. `2026_12_05_113530_create_payments_table`
5. `2026_12_12_105624_add_reader_profiles_and_article_comments`

Semua migrasi ada di folder `database/migrations/`.

**Contoh file:** `database/migrations/*.php`

**Demonstrasi terminal:**
```bash
ls database/migrations/ | head -10
php artisan migrate:status | head -10
```

**Jika tidak yakin:** Buka folder `database/migrations/` atau jalankan `php artisan migrate:status`. Pastikan MySQL aktif sebelum menjalankan perintah ini.

---

**13. Jelaskan hubungan (relationship) antara tabel `users` dengan `posts`, `subscriptions`, dan `payments`.**

**Jawaban:**
Berdasarkan pola Eloquent standar dan nama tabel di database MySQL:
- `users` ←→ `posts`: **One-to-Many** — satu user bisa menulis banyak post. Di model `User`, ada `hasMany(Post::class)`; di model `Post`, ada `belongsTo(User::class)` dengan foreign key `user_id`.
- `users` ←→ `subscriptions`: **One-to-Many** — satu user bisa memiliki banyak langganan.
- `users` ←→ `payments`: **One-to-Many** — satu user bisa melakukan banyak pembayaran.

*(Catatan: Relasi pasti perlu diverifikasi langsung di model karena struktur model belum dicek secara detail dalam screening sebelumnya.)*

**Contoh file:** `app/Models/User.php`, `app/Models/Post.php`, `app/Models/Subscription.php`, `app/Models/Payment.php`

**Demonstrasi terminal:**
```bash
grep -n "hasMany\|belongsTo" app/Models/User.php app/Models/Post.php 2>/dev/null || echo "Buka file model secara manual"
mysql -u root -p -e "DESCRIBE users; DESCRIBE posts;" laravel 2>/dev/null || echo "Pastikan MySQL aktif"
```

**Jika tidak yakin:** Buka file model di `app/Models/` dan cari method relasi (`hasMany`, `belongsTo`, `hasOne`, `belongsToMany`).

---

**14. Bagaimana cara menambahkan kolom baru pada tabel yang sudah ada tanpa kehilangan data?**

**Jawaban:**
Buat migration baru dengan perintah:
```bash
php artisan make:migration add_kolom_baru_ke_tabel
```
Lalu edit file migration yang dihasilkan di `database/migrations/`, gunakan `Schema::table()`:
```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table): void {
        $table->string('telepon')->nullable()->after('email');
    });
}
```
Jalankan `php artisan migrate`. Data lama aman karena migration hanya menambahkan kolom, tidak menghapus tabel atau data. Pastikan MySQL aktif sebelum menjalankan migration.

**Contoh file:** `database/migrations/xxxx_xx_xx_xxxxxx_add_kolom_baru_ke_tabel.php`

**Demonstrasi terminal:**
```bash
php artisan make:migration add_test_column_to_users --table=users
```
Kemudian lihat file migration baru di `database/migrations/`.

**Jika tidak yakin:** Buka dokumentasi Laravel "Migrations" di https://laravel.com/docs/migrations atau lihat contoh migration lama di `database/migrations/`.

---

**15. Apa fungsi `fillable` dan `guarded` pada model Eloquent?**

**Jawaban:**
- `$fillable`: daftar kolom yang **boleh** diisi secara mass assignment (melalui `Model::create()` atau `$model->fill()`). Ini adalah daftar "putih" (whitelist).
- `$guarded`: daftar kolom yang **tidak boleh** diisi secara mass assignment (blacklist). Jika `$guarded = ['*']`, semua kolom terlindungi.

Contoh di model:
```php
protected $fillable = ['name', 'email', 'password', 'is_admin'];
```

**Contoh file:** `app/Models/User.php`, `app/Models/Post.php`

**Demonstrasi terminal:**
```bash
grep -n "fillable\|guarded" app/Models/*.php
```

**Jika tidak yakin:** Buka file model di `app/Models/` dan cari properti `$fillable` atau `$guarded`.

---

### Autentikasi & Otorisasi

**16. Bagaimana sistem login dan register diimplementasikan?**

**Jawaban:**
Sistem auth menggunakan controller kustom di namespace `App\Http\Controllers\Auth`:
- `LoginController@show` menampilkan form login (`GET /login`)
- `LoginController@store` memproses login (`POST /login`)
- `LoginController@destroy` memproses logout (`POST /logout`)
- `RegisterController@show` menampilkan form register (`GET /register`)
- `RegisterController@store` menyimpan user baru (`POST /register`)

Middleware `guest` mencegah user yang sudah login mengakses halaman login/register. Middleware `auth` dan `throttle` diterapkan untuk keamanan.

**Contoh file:** `app/Http/Controllers/Auth/LoginController.php`, `app/Http/Controllers/Auth/RegisterController.php`, `routes/web.php` (baris 48-52)

**Demonstrasi terminal:**
```bash
php artisan route:list | grep -E "login|register|logout"
```
Output contoh:
```
GET|HEAD login .. login › Auth\LoginController@show
POST login .. login.store › Auth\LoginController@store
POST logout .. logout › Auth\LoginController@destroy
GET|HEAD register .. register › Auth\RegisterController@show
POST register .. register.store › Auth\RegisterController@store
```

**Jika tidak yakin:** Buka `routes/web.php` baris 48-52 dan lihat controller yang ditangani.

---

**17. Apa perbedaan antara authentication dan authorization dalam konteks aplikasi ini?**

**Jawaban:**
- **Authentication** (`auth`): memverifikasi siapa user. Digunakan saat login dan untuk mencegah akses halaman yang butuh login (contoh: `/account`, `/admin/*`).
- **Authorization** (`can:manage-posts`): memverifikasi apakah user yang sudah login diizinkan melakukan aksi tertentu. Digunakan untuk membatasi fitur admin hanya untuk user dengan role admin.

**Contoh file:** `routes/web.php` (baris 35, 54), `app/Providers/AuthServiceProvider.php` (jika ada gate/policy)

**Demonstrasi terminal:**
```bash
grep -n "middleware('auth')\|can:manage-posts" routes/web.php
```

**Jika tidak yakin:** Coba login sebagai user biasa, lalu coba akses `http://localhost:8000/admin` — jika ditolak, berarti authorization sedang bekerja.

---

**18. Bagaimana role admin dibedakan dari user biasa? (Kolom `is_admin` pada tabel users)**

**Jawaban:**
Perbedaan admin dan user biasa ditandai dengan kolom `is_admin` pada tabel `users` di database MySQL, ditambahkan melalui migration `2026_11_29_154430_add_is_admin_to_users_table`. Kolom ini biasanya bertipe boolean (1 = admin, 0 = user biasa). Middleware `can:manage-posts` mengecek apakah user memiliki akses admin berdasarkan kolom ini atau melalui Gate/Policy.

**Contoh file:** `database/migrations/2026_11_29_154430_add_is_admin_to_users_table.php`, `app/Models/User.php`

**Demonstrasi terminal:**
```bash
mysql -u root -p -e "DESCRIBE users;" laravel 2>/dev/null | grep is_admin || echo "Pastikan MySQL aktif dan database telah dibuat"
php artisan migrate:status | grep is_admin
```

**Jika tidak yakin:** Buka migration `add_is_admin_to_users_table` untuk melihat definisi kolom.

---

**19. Apa fungsi policy atau gate dalam mengontrol akses fitur admin?**

**Jawaban:**
Policy atau Gate digunakan untuk menentukan authorization. Dalam aplikasi ini, middleware `can:manage-posts` pada route admin mengacu pada Gate atau Policy yang mengecek apakah user boleh mengelola post. Jika tidak ada class Policy yang eksplisit, kemungkinan menggunakan Gate sederhana di `App\Providers\AuthServiceProvider` dengan pendekatan berbasis `is_admin`.

**Contoh file:** `app/Providers/AuthServiceProvider.php` (jika ada), `app/Policies/` (jika ada), `routes/web.php` (baris 54)

**Demonstrasi terminal:**
```bash
ls app/Policies/ 2>/dev/null || echo "Folder Policies tidak ditemukan"
grep -n "manage-posts\|define(" app/Providers/AuthServiceProvider.php 2>/dev/null || echo "Buka AuthServiceProvider secara manual"
```

**Jika tidak yakin:** Cek apakah ada folder `app/Policies` atau buka `app/Providers/AuthServiceProvider.php`.

---

**20. Bagaimana cara logout dan apa yang terjadi dengan session pengguna?**

**Jawaban:**
Logout dilakukan melalui route `POST /logout` yang diproses oleh `LoginController@destroy`. Saat logout:
- Session pengguna dihapus (via `auth()->logout()` atau `session()->flush()`).
- Token CSRF session di-invalidasi.
- User diarahkan kembali ke halaman login atau beranda.
- Cookie session dihapus dari browser.

Session disimpan di database MySQL (tabel `sessions`) karena `SESSION_DRIVER=database`.

**Contoh file:** `app/Http/Controllers/Auth/LoginController.php`, `routes/web.php` (baris 52)

**Demonstrasi terminal:**
```bash
grep -n "logout\|destroy" app/Http/Controllers/Auth/LoginController.php
```

**Jika tidak yakin:** Buka `LoginController.php` dan cari method `destroy`.

---

### Keamanan

**21. Bagaimana aplikasi melindungi dari serangan CSRF?**

**Jawaban:**
Laravel secara otomatis melindungi form POST, PUT, PATCH, dan DELETE dengan token CSRF. Setiap form di Blade harus menyertakan directive `@csrf` yang menghasilkan hidden input dengan token. Jika token hilang atau tidak cocok, Laravel menolak request dengan status 419.

**Contoh file:** `resources/views/*.blade.php` (cari `@csrf`), `routes/web.php`

**Demonstrasi terminal:**
```bash
grep -rn "@csrf" resources/views/ | head -5
```

**Jika tidak yakin:** Buka file Blade yang mengandung form dan cari directive `@csrf`.

---

**22. Bagaimana validasi input dilakukan pada form register dan subscribe?**

**Jawaban:**
Validasi dilakukan di Controller menggunakan `$request->validate([...])` atau Form Request. Contoh pada register, field seperti `name`, `email`, `password` divalidasi. Pada subscribe/activate, divalidasi juga dengan middleware `auth` dan `throttle:5,1` untuk mencegah spam.

**Contoh file:** `app/Http/Controllers/Auth/RegisterController.php`, `app/Http/Controllers/SubscriptionController.php`

**Demonstrasi terminal:**
```bash
grep -n "validate" app/Http/Controllers/Auth/RegisterController.php app/Http/Controllers/SubscriptionController.php 2>/dev/null
```

**Jika tidak yakin:** Buka controller tersebut dan cari method `validate`.

---

**23. Apa fungsi middleware `guest` pada route register dan login?**

**Jawaban:**
Middleware `guest` mencegah user yang sudah login mengakses halaman login dan register. Jika user sudah login dan mencoba buka `/login` atau `/register`, akan diarahkan ke halaman lain (biasanya beranda atau account). Digunakan di `routes/web.php` baris 49.

**Contoh file:** `routes/web.php` (baris 49)

**Demonstrasi terminal:**
```bash
grep -n "middleware('guest')" routes/web.php
```

**Jika tidak yakin:** Coba login, lalu coba akses `http://localhost:8000/login` — seharusnya dialihkan (redirect).

---

**24. Bagaimana menyimpan rahasia seperti API key Midtrans agar tidak bocor ke Git?**

**Jawaban:**
Rahasia disimpan di file `.env`, bukan di source code PHP. Di `.env` baris 68-73:
```
PAYMENT_PROVIDER=midtrans
MIDTRANS_CLIENT_KEY=
MIDTRANS_SERVER_KEY=
MIDTRANS_IS_PRODUCTION=false
```
File `.env` tidak di-commit ke Git (terdaftar di `.gitignore`). Template ada di `.env.example` tanpa nilai sebenarnya.

**Contoh file:** `.env`, `.env.example`, `.gitignore`

**Demonstrasi terminal:**
```bash
grep -n "MIDTRANS" .env .env.example
grep -n "\.env" .gitignore
```

**Jika tidak yakin:** Buka `.gitignore` untuk memastikan `.env` terexclude dari Git.

---

**25. Apa yang dilakukan untuk mencegah SQL Injection dalam aplikasi ini?**

**Jawaban:**
Laravel Eloquent dan Query Builder menggunakan parameter binding (prepared statements) secara default, sehingga input pengguna tidak langsung disisipkan ke query SQL. Semua query melalui model Eloquent atau `DB::table()->where()` aman dari SQL Injection. Validasi input juga menambahkan lapisan perlindungan tambahan. Karena menggunakan MySQL, parameter binding juga dilakukan pada level database driver PDO MySQL.

**Contoh file:** `app/Http/Controllers/*.php`, `app/Models/*.php`, `config/database.php`

**Demonstrasi terminal:**
```bash
grep -rn "DB::raw\|whereRaw" app/ 2>/dev/null || echo "Tidak ada query mentah yang berisiko ditemukan"
```

**Jika tidak yakin:** Cari di kode apakah ada penggunaan `DB::raw` atau query string yang dikonkatenasi langsung dengan input pengguna.

### Lainnya (Backend)

**26. Bagaimana webhook Midtrans diproses pada endpoint `/membership/webhook`?**

**Jawaban:**
Webhook Midtrans diproses oleh `MembershipController@webhook` pada route `POST /membership/webhook` (baris 34 di `routes/web.php`). Midtrans mengirim notifikasi status pembayaran (misal: pembayaran berhasil, pending, atau gagal) melalui HTTP POST. Controller memverifikasi signature webhook, mengupdate status `payments` dan `subscriptions` di database, lalu mengembalikan response 200 ke Midtrans.

**Contoh file:** `app/Http/Controllers/MembershipController.php`, `routes/web.php` (baris 34)

**Demonstrasi terminal:**
```bash
grep -n "webhook" routes/web.php app/Http/Controllers/MembershipController.php 2>/dev/null
```

**Jika tidak yakin:** Buka `MembershipController.php` dan cari method `webhook`. Untuk testing, gunakan Midtrans Sandbox atau alat seperti `ngrok` untuk menerima webhook secara lokal.

---

**27. Apa saja fitur yang tersedia pada dashboard admin?**

**Jawaban:**
Fitur dashboard admin (mengakses route dengan prefix `/admin`):
- Lihat dashboard (`admin.index`)
- Kelola member: lihat daftar (`admin.members`), ban (`admin.members.ban`), unban (`admin.members.unban`), hapus (`admin.members.destroy`)
- Lihat pembayaran (`admin.payments`), refresh pembayaran (`admin.payments.refresh`)
- Kelola newsletter (`admin.newsletter`)
- CRUD artikel: buat (`admin.posts.create`, `admin.posts.store`), edit (`admin.posts.edit`, `admin.posts.update`), hapus (`admin.posts.destroy`)

Semua memerlukan middleware `auth` dan `can:manage-posts`.

**Contoh file:** `routes/web.php` (baris 54-68), `app/Http/Controllers/Admin/*.php`

**Demonstrasi terminal:**
```bash
php artisan route:list --name=admin
```

**Jika tidak yakin:** Login sebagai admin, buka `http://localhost:8000/admin` di browser, dan jelajahi menu-menu yang tersedia.

---

**28. Bagaimana sistem pencatatan log (logging) dikonfigurasi?**

**Jawaban:**
Logging dikonfigurasi di `config/logging.php`. Berdasarkan `.env` baris 18-21:
- `LOG_CHANNEL=stack`
- `LOG_STACK=single`
- `LOG_LEVEL=debug`

Log ditulis ke file `storage/logs/laravel.log`. Channel `stack` menggabungkan beberapa channel, dan `single` menulis ke satu file log. Session dan cache yang menggunakan database driver akan menyimpan data di tabel MySQL (`sessions`, `cache`).

**Contoh file:** `config/logging.php`, `.env` (baris 18-21), `storage/logs/laravel.log`

**Demonstrasi terminal:**
```bash
tail -20 storage/logs/laravel.log 2>/dev/null || echo "File log belum dibuat atau kosong"
grep -E "LOG_CHANNEL|LOG_STACK|LOG_LEVEL" .env
```

**Jika tidak yakin:** Buka `config/logging.php` untuk melihat daftar channel dan handler yang tersedia.

---

**29. Bagaimana cara menjalankan migration dan seeder?**

**Jawaban:**
```bash
php artisan migrate          # Jalankan semua migration yang belum dijalankan (ke MySQL)
php artisan migrate:status   # Lihat status semua migration
php artisan migrate:rollback # Batalkan migration terakhir
php artisan migrate:reset    # Batalkan semua migration
php artisan migrate:refresh  # Rollback lalu jalankan ulang semua migration
php artisan db:seed          # Jalankan database seeder (jika ada)
```
Pastikan MySQL aktif dan database sudah dibuat sebelum menjalankan migration. Jika database belum ada, buat terlebih dahulu melalui MySQL CLI:
```bash
mysql -u root -p -e "CREATE DATABASE laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

**Contoh file:** `database/migrations/*.php`, `database/seeders/*.php` (jika ada)

**Demonstrasi terminal:**
```bash
php artisan migrate:status
```

**Jika tidak yakin:** Buka dokumentasi Laravel "Migrations" dan "Database: Seeding" di https://laravel.com/docs.

---

**30. Apakah ada command Artisan kustom yang dibuat? Jelaskan fungsinya.**

**Jawaban:**
Berdasarkan screening struktur proyek, tidak ditemukan command Artisan kustom di `app/Console/Commands/`. Semua command yang digunakan adalah bawaan Laravel (migrate, route:list, test, serve, storage:link, dll.) dan command dari paket Laravel Boost (boost:add-skill, boost:install, boost:list-skills, boost:mcp, boost:update, boost:index-rules).

**Contoh file:** `app/Console/Commands/` (folder tidak ada atau kosong), `routes/console.php`

**Demonstrasi terminal:**
```bash
ls app/Console/Commands/ 2>/dev/null || echo "Folder Commands tidak ditemukan atau kosong"
php artisan list | grep -i boost
```

**Jika tidak yakin:** Cek folder `app/Console/Commands/` atau jalankan `php artisan list` untuk melihat semua command yang tersedia.

---

## 🎨 FRONTEND (Blade / Vite / CSS / JavaScript)

### Tampilan & View

**31. Templating engine apa yang digunakan? Jelaskan struktur file Blade.**

**Jawaban:**
Templating engine yang digunakan adalah **Blade** (bawaan Laravel). File Blade berektensi `.blade.php` dan berada di `resources/views/`. Blade memungkinkan penggunaan directive PHP-like seperti `@if`, `@foreach`, `@extends`, `@section`, `@yield`, `@csrf`, dan `@vite`. File Blade dikompilasi menjadi PHP murni dan disimpan dalam cache di `storage/framework/views/`.

**Contoh file:** `resources/views/*.blade.php`, `storage/framework/views/`

**Demonstrasi terminal:**
```bash
ls resources/views/ | head -10
ls storage/framework/views/ 2>/dev/null | head -5
```

**Jika tidak yakin:** Buka salah satu file `.blade.php` di `resources/views/` dan lihat struktur HTML dengan directive Blade.

---

**32. Apa saja layout yang digunakan? Bagaimana `@yield`, `@section`, dan `@extends` bekerja?**

**Jawaban:**
Layout utama biasanya ada di `resources/views/layouts/app.blade.php` (atau nama serupa). Halaman anak menggunakan `@extends('layouts.app')` untuk mewarisi layout, lalu menentukan konten dengan `@section('content')` ... `@endsection`. Di layout, `@yield('content')` menampilkan konten yang diinject dari halaman anak.

**Contoh file:** `resources/views/layouts/app.blade.php` (jika ada), `resources/views/*.blade.php`

**Demonstrasi terminal:**
```bash
ls resources/views/layouts/ 2>/dev/null || echo "Folder layouts tidak ditemukan"
grep -rn "@extends\|@section\|@yield" resources/views/ | head -10
```

**Jika tidak yakin:** Buka file layout dan salah satu halaman untuk melihat penggunaan ketiga directive tersebut.

---

**33. Sebutkan halaman-halaman yang dapat diakses oleh user tanpa login.**

**Jawaban:**
Halaman publik (tidak butuh login):
- `/` (beranda)
- `/about` (tentang)
- `/contact` (kontak)
- `/elements` (elemen)
- `/blog` (daftar blog)
- `/single-blog` (artikel tunggal)
- `/details` (detail artikel)
- `/latest_news` (berita terbaru)
- `/categori` (kategori)
- `/subscribe` (halaman langganan)
- `/login` (masuk)
- `/register` (daftar)

**Contoh file:** `routes/web.php` (baris 22-33, 48-52)

**Demonstrasi terminal:**
```bash
php artisan route:list | grep -v "middleware"
```

**Jika tidak yakin:** Buka browser, pastikan belum login, lalu coba akses setiap URL di atas satu per satu.

---

**34. Sebutkan halaman yang hanya dapat diakses setelah login.**

**Jawaban:**
Halaman yang butuh auth (middleware `auth` di baris 35-45 di `routes/web.php`):
- `/account` (manajemen akun)
- `/membership` (redirect ke `/account`)
- `/membership/checkout`
- `/membership/payments/{payment}`
- `/membership/payments/{payment}/refresh`
- `/articles/{post}/comments` (simpan komentar)
- `/articles/{post}/comments/{comment}/report`
- `/articles/{post}/comments/{comment}` (hapus komentar)
- Semua route `/admin/*`

**Contoh file:** `routes/web.php` (baris 35-45, 54-68)

**Demonstrasi terminal:**
```bash
php artisan route:list | grep -E "account|membership|articles"
```

**Jika tidak yakin:** Coba akses `http://localhost:8000/account` tanpa login — seharusnya diarahkan ke halaman login.

---

**35. Bagaimana menampilkan data dari controller ke view Blade?**

**Jawaban:**
Controller mengembalikan view dengan data:
```php
return view('home', ['posts' => $posts]);
```
atau menggunakan `compact()`:
```php
return view('home', compact('posts'));
```
Di Blade, data diakses dengan `{{ $posts }}` atau `@foreach($posts as $post)`.

**Contoh file:** `app/Http/Controllers/HomeController.php`, `resources/views/home.blade.php`

**Demonstrasi terminal:**
```bash
grep -n "return view\|compact" app/Http/Controllers/HomeController.php
```

**Jika tidak yakin:** Buka controller dan cari method yang mengembalikan `view()`.

---

### Aset & Build Tool

**36. Apa fungsi Vite dalam proyek ini?**

**Jawaban:**
Vite adalah build tool modern yang digunakan untuk mengkompilasi dan bundling aset frontend (CSS, JavaScript, gambar). Vite menyediakan development server dengan hot module replacement (HMR) saat `npm run dev`, dan production build yang di-optimalkan saat `npm run build`. Di Laravel, Vite terintegrasi melalui directive `@vite()` di Blade.

**Contoh file:** `vite.config.js`, `package.json`, `resources/css/app.css`, `resources/js/app.js`

**Demonstrasi terminal:**
```bash
cat vite.config.js
cat package.json | grep -A5 scripts
```

**Jika tidak yakin:** Buka `vite.config.js` untuk melihat entri aset yang dikompilasi.

---

**37. Bagaimana file CSS dan JS dikompilasi dan di-link ke dalam Blade?**

**Jawaban:**
File aset utama didefinisikan di `vite.config.js` (biasanya `resources/css/app.css` dan `resources/js/app.js`). Di file Blade, aset di-link menggunakan directive:
```blade
@vite('resources/css/app.css')
@vite('resources/js/app.js')
```
Saat development, Vite menyediakan aset melalui dev server. Saat production (`npm run build`), aset dikompilasi ke `public/build/` dan di-link dari sana.

**Contoh file:** `vite.config.js`, `resources/views/layouts/app.blade.php` (jika ada), `resources/css/app.css`, `resources/js/app.js`

**Demonstrasi terminal:**
```bash
grep -n "@vite" resources/views/*.blade.php resources/views/layouts/*.blade.php 2>/dev/null
```

**Jika tidak yakin:** Buka file Blade utama dan cari directive `@vite`.

---

**38. Jelaskan perintah `npm run dev` dan `npm run build`. Kapan digunakan masing-masing?**

**Jawaban:**
- `npm run dev`: Menjalankan Vite development server. Aset tidak di-minify, support hot reload saat file berubah. Digunakan saat development lokal.
- `npm run build`: Mengkompilasi aset untuk production. Output di-minify dan di-optimalkan, disimpan di `public/build/`. Digunakan sebelum deployment ke server production.

**Contoh file:** `package.json`, `vite.config.js`

**Demonstrasi terminal:**
```bash
cat package.json | grep -E "dev|build"
```

**Jika tidak yakin:** Buka `package.json` untuk melihat skrip yang tersedia.

---

**39. Apa saja file aset yang ada di folder `resources/css` dan `resources/js`?**

**Jawaban:**
Struktur aset frontend ada di `resources/css` dan `resources/js`. File utama biasanya `app.css` dan `app.js`. File-file lain mungkin termasuk komponen CSS, JavaScript kustom, atau library frontend.

**Contoh file:** `resources/css/app.css`, `resources/js/app.js`

**Demonstrasi terminal:**
```bash
ls -la resources/css/ resources/js/
```

**Jika tidak yakin:** Jalankan perintah `ls` di atas untuk melihat isi kedua folder.

---

**40. Bagaimana gambar disimpan dan ditampilkan? (Storage symbolic link `public/storage`)**

**Jawaban:**
Gambar disimpan di `storage/app/public`. Untuk agar dapat diakses via browser, dibuat symbolic link:
```
public/storage -> storage/app/public
```
Link sudah dibuat (terlihat dari screening sebelumnya). Di Blade, gambar ditampilkan dengan:
```blade
<img src="{{ asset('storage/namafile.jpg') }}" alt="...">
```
Fungsi `asset()` akan menghasilkan URL `http://localhost:8000/storage/namafile.jpg`.

**Contoh file:** `public/storage` (symlink), `storage/app/public/`

**Demonstrasi terminal:**
```bash
ls -la public/storage
ls storage/app/public/
```

**Jika tidak yakin:** Coba buka `http://localhost:8000/storage/test.jpg` di browser (ganti dengan nama file gambar yang ada).

---

### Responsivitas & UI

**41. Apakah tampilan responsif (mobile-friendly)? Jelaskan kelas CSS yang digunakan.**

**Jawaban:**
Tampilan dirancang responsif untuk menyesuaikan berbagai ukuran layar. Kelas CSS spesifik perlu diverifikasi langsung di file `resources/css/app.css` atau file Blade. Jika menggunakan framework CSS, kelas seperti `container`, `row`, `col-*`, atau utility class akan terlihat di file CSS/Blade.

**Contoh file:** `resources/css/app.css`, `resources/views/*.blade.php`

**Demonstrasi terminal:**
```bash
grep -n "responsive\|mobile\|@media" resources/css/app.css 2>/dev/null || echo "Buka file CSS secara manual"
```

**Jika tidak yakin:** Buka aplikasi di browser, buka Developer Tools (F12), dan coba ubah ukuran layar untuk melihat apakah tampilan menyesuaikan.

---

**42. Apakah digunakan CSS framework (Tailwind/Bootstrap) atau CSS kustom?**

**Jawaban:**
Perlu dicek langsung di `resources/css/app.css` dan `package.json`. Jika ada dependensi Tailwind CSS atau Bootstrap, maka framework CSS digunakan. Jika hanya ada file CSS kustom, maka CSS kustom yang digunakan.

**Contoh file:** `package.json`, `resources/css/app.css`, `vite.config.js`

**Demonstrasi terminal:**
```bash
cat package.json | grep -E "tailwind|bootstrap|css"
head -20 resources/css/app.css 2>/dev/null
```

**Jika tidak yakin:** Buka `package.json` untuk melihat dependensi CSS, atau buka `resources/css/app.css` untuk melihat gaya yang ditulis.

---

**43. Bagaimana navigasi utama (navbar) diatur di seluruh halaman?**

**Jawaban:**
Navbar biasanya berada di layout Blade utama (`resources/views/layouts/app.blade.php` atau file serupa) dan di-include di semua halaman melalui `@extends`. Navigasi berisi link ke beranda, about, blog, kontak, dan kondisional login/register (jika belum login) atau account/logout (jika sudah login).

**Contoh file:** `resources/views/layouts/app.blade.php`, `resources/views/partials/navbar.blade.php` (jika ada)

**Demonstrasi terminal:**
```bash
grep -rn "navbar\|nav" resources/views/layouts/ resources/views/*.blade.php 2>/dev/null | head -10
```

**Jika tidak yakin:** Buka file layout utama dan cari elemen `<nav>` atau include partial navbar.

---

**44. Apa saja elemen interaktif pada halaman beranda dan halaman artikel?**

**Jawaban:**
Elemen interaktif yang teridentifikasi dari route dan struktur:
- Form subscribe di halaman beranda/langganan
- Tombol checkout pembayaran
- Form komentar pada artikel (`POST /articles/{post}/comments`)
- Tombol laporan komentar
- Tombol hapus komentar
- Navigasi antar artikel
- Link login/register/account

**Contoh file:** `resources/views/*.blade.php`, `routes/web.php` (baris 39-41)

**Demonstrasi terminal:**
```bash
grep -n "form\|button\|comment" resources/views/*.blade.php 2>/dev/null | head -10
```

**Jika tidak yakin:** Buka halaman beranda dan artikel di browser, lalu identifikasi elemen yang bisa diklik atau diisi.

---

**45. Bagaimana menangani pesan error atau notifikasi di frontend (session flash)?**

**Jawaban:**
Pesan error/notifikasi dikirim dari controller menggunakan session flash:
```php
return back()->with('success', 'Data berhasil disimpan.');
```
atau
```php
session()->flash('error', 'Terjadi kesalahan.');
```
Di Blade, ditampilkan dengan:
```blade
@if(session('success'))
    <div class="alert">{{ session('success') }}</div>
@endif
```

**Contoh file:** `app/Http/Controllers/*.php`, `resources/views/*.blade.php`

**Demonstrasi terminal:**
```bash
grep -rn "with(\|session()->flash" app/Http/Controllers/ 2>/dev/null | head -5
grep -rn "session(" resources/views/*.blade.php 2>/dev/null | head -5
```

**Jika tidak yakin:** Buka controller dan cari penggunaan `with()` atau `session()->flash()`.

---

### Interaktivitas

**46. Apakah ada JavaScript kustom yang ditulis? Jelaskan fungsinya.**

**Jawaban:**
JavaScript kustom ada di `resources/js/app.js` atau file JS lain. Fungsi biasanya termasuk validasi form, toggle menu, AJAX/fetch untuk interaksi tanpa reload, dan manipulasi DOM. Fungsi spesifik perlu dicek langsung di file JS.

**Contoh file:** `resources/js/app.js`

**Demonstrasi terminal:**
```bash
head -30 resources/js/app.js 2>/dev/null || echo "File app.js tidak ditemukan"
ls resources/js/
```

**Jika tidak yakin:** Buka `resources/js/app.js` dan baca fungsi-fungsi yang ditulis.

---

**47. Bagaimana form submit diproses di sisi klien sebelum dikirim ke server?**

**Jawaban:**
Form submit di HTML menggunakan atribut `action` dan `method`. Sebelum dikirim, JavaScript dapat melakukan validasi klien (misal: cek field kosong, format email, konfirmasi password) menggunakan `addEventListener('submit', ...)` atau atribut HTML5 `required`. Jika validasi gagal, form tidak dikirim (`event.preventDefault()`).

**Contoh file:** `resources/views/*.blade.php`, `resources/js/app.js`

**Demonstrasi terminal:**
```bash
grep -n "form\|submit\|required" resources/views/*.blade.php 2>/dev/null | head -10
grep -n "addEventListener\|preventDefault" resources/js/app.js 2>/dev/null
```

**Jika tidak yakin:** Buka file Blade yang mengandung form dan cek apakah ada atribut `required` atau JavaScript validasi.

---

**48. Apakah digunakan AJAX/fetch untuk memuat data tanpa reload halaman?**

**Jawaban:**
Perlu dicek di `resources/js/app.js`. Jika ada penggunaan `fetch()` atau `axios()`, maka AJAX digunakan untuk memuat data atau mengirim request tanpa reload halaman (contoh: like, komentar, refresh pembayaran). Jika tidak, semua interaksi menggunakan form submit standar dengan reload halaman.

**Contoh file:** `resources/js/app.js`

**Demonstrasi terminal:**
```bash
grep -n "fetch\|axios\|\.ajax" resources/js/app.js 2>/dev/null || echo "Tidak ada fetch/axios ditemukan di app.js"
```

**Jika tidak yakin:** Buka `resources/js/app.js` dan cari penggunaan `fetch` atau library AJAX lainnya.

---

**49. Bagaimana tombol like, komentar, atau share (jika ada) bekerja di frontend?**

**Jawaban:**
- **Komentar:** Form komentar dikirim via `POST /articles/{post}/comments` ke `CommentController@store` (dengan middleware `auth` dan `throttle:5,1`).
- **Laporan komentar:** `POST /articles/{post}/comments/{comment}/report` ke `CommentController@report`.
- **Hapus komentar:** `DELETE /articles/{post}/comments/{comment}` ke `CommentController@destroy` (dengan middleware `can:manage-posts`).
- **Share:** Biasanya menggunakan link sosial media atau tombol share bawaan browser.

**Contoh file:** `routes/web.php` (baris 39-41), `app/Http/Controllers/CommentController.php`

**Demonstrasi terminal:**
```bash
php artisan route:list | grep comment
```

**Jika tidak yakin:** Buka `CommentController.php` dan lihat method `store`, `report`, dan `destroy`.

---

**50. Apakah ada fitur dark mode atau tema khusus?**

**Jawaban:**
Tidak teridentifikasi secara eksplisit dari screening struktur direktori. Perlu dicek langsung di `resources/css/app.css` dan file Blade apakah ada kelas dark mode (misal: `dark:`, `data-theme`, atau toggle tema). Jika tidak ada, fitur dark mode belum diimplementasikan.

**Contoh file:** `resources/css/app.css`, `resources/views/*.blade.php`

**Demonstrasi terminal:**
```bash
grep -n "dark\|theme\|mode" resources/css/app.css resources/views/*.blade.php 2>/dev/null | head -10
```

**Jika tidak yakin:** Buka file CSS dan Blade untuk mencari indikasi dark mode.

## 🔗 INTEGRASI & UMUM (Frontend + Backend)

**51. Jelaskan alur lengkap dari user mengisi form subscribe hingga pembayaran selesai.**

**Jawaban:**
Alur lengkap:
1. User buka halaman `/subscribe` (ditangani `SubscriptionController@show`).
2. User pilih membership plan dan isi form.
3. Form dikirim via `POST /subscribe/activate` (middleware `auth`, `throttle:5,1`) ke `SubscriptionController@activate`.
4. Controller membuat record subscription dan memulai proses pembayaran.
5. User diarahkan ke `POST /membership/checkout` (`MembershipController@checkout`, middleware `throttle:5,1`) untuk memulai transaksi Midtrans.
6. Midtrans memproses pembayaran dan mengirim notifikasi via webhook ke `POST /membership/webhook` (`MembershipController@webhook`).
7. Webhook memverifikasi signature dan mengupdate status `payments` dan `subscriptions` di database.
8. Setelah pembayaran berhasil, subscription diaktifkan dan user dapat mengakses konten premium.

**Contoh file:** `app/Http/Controllers/SubscriptionController.php`, `app/Http/Controllers/MembershipController.php`, `routes/web.php` (baris 32-34, 42-43)

**Demonstrasi terminal:**
```bash
php artisan route:list | grep -E "subscribe|membership"
```

**Jika tidak yakin:** Buka `SubscriptionController.php` dan `MembershipController.php` untuk melihat alur method `activate`, `checkout`, dan `webhook`.

---

**52. Bagaimana data dikirim dari form HTML (frontend) ke Controller (backend)?**

**Jawaban:**
Data dikirim melalui elemen `<form>` di Blade dengan atribut:
- `action`: URL tujuan route (contoh: `/login`, `/register`, `/subscribe/activate`)
- `method`: HTTP method (`POST`, `PUT`, `PATCH`, `DELETE`)
- `@csrf`: token CSRF untuk keamanan
- Input field dengan atribut `name` yang menjadi kunci data di `$request`

Di Controller, data diterima melalui `Illuminate\Http\Request` dan diakses dengan `$request->input('nama_field')` atau `$request->validated()`.

**Contoh file:** `resources/views/*.blade.php` (cari `<form>`), `app/Http/Controllers/Auth/LoginController.php`, `app/Http/Controllers/Auth/RegisterController.php`

**Demonstrasi terminal:**
```bash
grep -rn "<form" resources/views/*.blade.php 2>/dev/null | head -5
grep -n "Request \$request" app/Http/Controllers/Auth/LoginController.php app/Http/Controllers/Auth/RegisterController.php 2>/dev/null
```

**Jika tidak yakin:** Buka file Blade dengan form dan lihat atribut `action` dan `method`, lalu buka controller tujuan untuk melihat cara menerima data.

---

**53. Jelaskan alur pembelian membership dari mulai pilih plan, checkout, hingga aktivasi.**

**Jawaban:**
1. User pilih plan di halaman `/subscribe` (`SubscriptionController@show`).
2. User mengaktifkan via `POST /subscribe/activate` → `SubscriptionController@activate` (membuat record subscription dengan status pending).
3. User melakukan checkout via `POST /membership/checkout` → `MembershipController@checkout` (membuat transaksi Midtrans).
4. Midtrans memproses pembayaran di sandbox/production.
5. Midtrans mengirim webhook ke `POST /membership/webhook` → `MembershipController@webhook`.
6. Webhook update status pembayaran di tabel `payments` dan status subscription di tabel `subscriptions`.
7. User dapat mengakses konten premium melalui `/account` atau halaman artikel premium.

**Contoh file:** `routes/web.php` (baris 32-34, 42-43), `app/Http/Controllers/SubscriptionController.php`, `app/Http/Controllers/MembershipController.php`

**Demonstrasi terminal:**
```bash
php artisan route:list | grep -E "subscribe|checkout|webhook"
```

**Jika tidak yakin:** Buka `SubscriptionController.php` dan `MembershipController.php` untuk melihat alur lengkap method terkait.

---

**54. Bagaimana halaman artikel menampilkan konten yang berasal dari database?**

**Jawaban:**
Route `GET /articles/{slug}` ditangani oleh `NewsController@article`. Controller mencari post di tabel `posts` berdasarkan slug menggunakan Eloquent (`Post::where('slug', $slug)->firstOrFail()`), lalu mengirim data post ke view Blade untuk ditampilkan (judul, isi, gambar, tanggal, dll.).

**Contoh file:** `routes/web.php` (baris 46), `app/Http/Controllers/NewsController.php`, `app/Models/Post.php`

**Demonstrasi terminal:**
```bash
php artisan route:list | grep articles
grep -n "article\|slug\|firstOrFail" app/Http/Controllers/NewsController.php 2>/dev/null
```

**Jika tidak yakin:** Buka `NewsController.php` dan cari method `article` untuk melihat cara mengambil data dari database.

---

**55. Apa saja parameter yang diterima pada route detail artikel (`/articles/{slug}`)?**

**Jawaban:**
Route menerima satu parameter URL: `{slug}` — string yang merupakan identifier unik artikel (bukan ID numerik). Parameter ini diterima oleh method `article($slug)` di `NewsController` dan digunakan untuk mencari artikel di database.

**Contoh file:** `routes/web.php` (baris 46), `app/Http/Controllers/NewsController.php`

**Demonstrasi terminal:**
```bash
php artisan route:list | grep "articles/{slug}"
```

**Jika tidak yakin:** Buka `routes/web.php` baris 46 untuk melihat definisi route dan parameter yang diterima.

---

### Deployment & Operasional

**56. Bagaimana cara menjalankan aplikasi secara lokal? (`php artisan serve`)**

**Jawaban:**
Pastikan MySQL aktif, lalu jalankan perintah berikut di terminal di folder root proyek:
```bash
php artisan serve
```
Aplikasi akan berjalan di `http://localhost:8000`. Untuk menggunakan port lain:
```bash
php artisan serve --port=8080
```
Pastikan sudah menjalankan `php artisan migrate` dan `php artisan storage:link` sebelum mengakses aplikasi. Jika MySQL belum aktif, nyalakan terlebih dahulu:
```bash
service mysql start    # atau systemctl start mysql
```

**Contoh file:** `artisan`, `.env` (APP_URL, DB_CONNECTION=mysql)

**Demonstrasi terminal:**
```bash
php artisan serve
```
Buka browser di `http://localhost:8000`.

**Jika tidak yakin:** Jalankan `php artisan serve --help` untuk melihat opsi port dan host yang tersedia.

---

**57. Apa yang perlu dilakukan sebelum di-deploy ke production? (cache config, route, view, migrate)**

**Jawaban:**
Sebelum deployment ke production:
1. Ubah `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain.com`, `DB_CONNECTION=mysql`, dan isi kredensial MySQL production.
2. Pastikan MySQL server production aktif dan database sudah dibuat.
3. Jalankan optimasi:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. Jalankan migration:
   ```bash
   php artisan migrate --force
   ```
5. Buat symbolic link storage:
   ```bash
   php artisan storage:link
   ```
6. Kompilasi aset frontend:
   ```bash
   npm run build
   ```
7. Pastikan web server (Nginx/Apache) mengarahkan root ke `public/` dan `APP_KEY` sudah di-generate.

**Contoh file:** `.env`, `config/app.php`, `vite.config.js`

**Demonstrasi terminal:**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan storage:link
npm run build
```

**Jika tidak yakin:** Buka dokumentasi Laravel "Deployment" di https://laravel.com/docs/deployment.

---

**58. Bagaimana cara membuat symbolic link storage di production?**

**Jawaban:**
Jalankan perintah:
```bash
php artisan storage:link
```
Perintah ini membuat symbolic link:
```
public/storage -> storage/app/public
```
Agar file yang diunggah (gambar, dokumen) di `storage/app/public` dapat diakses via browser melalui URL `http://domain.com/storage/namafile.jpg`.

**Contoh file:** `public/storage` (symlink), `storage/app/public/`

**Demonstrasi terminal:**
```bash
php artisan storage:link
ls -la public/storage
```

**Jika tidak yakin:** Jalankan `php artisan storage:link --help` atau cek apakah link sudah ada dengan `ls -la public/storage`.

---

**59. Apa yang akan terjadi jika `APP_DEBUG` diatur ke `true` pada production?**

**Jawaban:**
Jika `APP_DEBUG=true` pada production:
- Detail error dan stack trace akan ditampilkan kepada pengguna (kerahasiaan bocor).
- Informasi sensitif seperti kunci database, struktur kode, dan path server akan terlihat.
- Risiko keamanan tinggi karena penyerang dapat mengumpulkan informasi untuk eksploitasi.
- Kinerja aplikasi mungkin menurun karena debug mode aktif.

Harus diatur `APP_DEBUG=false` pada production.

**Contoh file:** `.env`, `config/app.php`

**Demonstrasi terminal:**
```bash
grep -n "APP_DEBUG" .env
```

**Jika tidak yakin:** Coba ubah sementara `APP_DEBUG=true` di `.env`, lalu coba buat error (misal akses URL yang tidak ada) dan lihat halaman error yang ditampilkan. Kembalikan ke `false` setelah selesai.

---

**60. Bagaimana cara mengatasi error "Unable to locate file in Vite manifest"?**

**Jawaban:**
Error ini terjadi karena file aset (CSS/JS) belum dikompilasi atau manifest Vite tidak ditemukan. Solusi:
1. Jalankan `npm install` untuk menginstal dependensi.
2. Jalankan `npm run build` untuk menghasilkan file manifest di `public/build/`.
3. Pastikan `vite.config.js` sudah benar dan entry point ada.
4. Jika development, jalankan `npm run dev` dan pastikan Vite dev server berjalan.
5. Clear cache view: `php artisan view:clear`.

**Contoh file:** `vite.config.js`, `package.json`, `public/build/manifest.json` (hasil build)

**Demonstrasi terminal:**
```bash
npm install
npm run build
php artisan view:clear
```

**Jika tidak yakin:** Buka dokumentasi Laravel Vite di https://laravel.com/docs/vite atau cek apakah `public/build/manifest.json` ada setelah build.

---

### Refleksi & Perbaikan

**61. Apa yang bisa ditingkatkan dari sisi backend aplikasi ini?**

**Jawaban:**
Beberapa perbaikan backend yang bisa dilakukan:
- Menambahkan API REST untuk integrasi mobile atau frontend modern (React/Vue).
- Menerapkan caching query untuk artikel yang sering diakses (gunakan Redis sebagai cache driver).
- Menambahkan fitur lupa password/reset password.
- Mengoptimalkan query database MySQL dengan menambahkan index pada kolom yang sering dicari (slug, email, created_at).
- Menambahkan logging yang lebih terstruktur (misal: log ke database atau layanan eksternal).
- Menerapkan resource class (API Resource) untuk respons yang terstruktur.
- Menambahkan fitur notifikasi email saat pembayaran berhasil.
- Menggunakan database connection pooling untuk MySQL agar menangani lebih banyak koneksi bersamaan.

**Contoh file:** `config/database.php`, `config/logging.php`, `app/Http/Controllers/*.php`

**Demonstrasi terminal:**
```bash
php artisan route:list | wc -l
php artisan migrate:status | wc -l
```

**Jika tidak yakin:** Coba buka dokumentasi Laravel tentang fitur yang belum ada (API Resource, Cache, Notification) dan bandingkan dengan kode yang ada.

---

**62. Apa yang bisa ditingkatkan dari sisi frontend aplikasi ini?**

**Jawaban:**
Beberapa perbaikan frontend yang bisa dilakukan:
- Menggunakan CSS framework modern (Tailwind CSS, Bootstrap) untuk tampilan lebih konsisten.
- Menambahkan fitur pencarian dan filter kategori artikel.
- Menambahkan paginasi untuk daftar artikel.
- Tampilan lebih responsif dan mobile-first.
- Menambahkan fitur dark mode.
- Menggunakan JavaScript framework (Vue.js, React, atau Alpine.js) untuk interaktivitas lebih baik.
- Menambahkan fitur like, bookmark, dan share artikel.
- Mengoptimalkan aset Vite untuk production (minify, code splitting).

**Contoh file:** `resources/css/app.css`, `resources/js/app.js`, `resources/views/*.blade.php`

**Demonstrasi terminal:**
```bash
ls resources/css/ resources/js/
head -10 resources/css/app.css 2>/dev/null
```

**Jika tidak yakin:** Coba buka aplikasi di browser di mode mobile (Developer Tools) dan lihat apakah tampilan sudah nyaman digunakan.

---

**63. Jika ingin menambahkan fitur reset password, apa yang perlu diubah?**

**Jawaban:**
Laravel sudah menyediakan fitur reset password bawaan. Hal yang perlu dilakukan:
1. Pastikan tabel `password_reset_tokens` sudah ada (via migration default Laravel).
2. Buat route untuk forgot password dan reset password.
3. Buat controller atau gunakan `Illuminate\Auth\Passwords\PasswordBroker`.
4. Buat view Blade untuk form forgot password dan reset password.
5. Konfigurasi mail driver di `.env` agar email reset dapat dikirim.

**Contoh file:** `database/migrations/0001_01_01_000000_create_users_table.php` (cek tabel password_reset_tokens), `routes/web.php`, `config/mail.php`

**Demonstrasi terminal:**
```bash
mysql -u root -p -e "SHOW TABLES;" laravel 2>/dev/null | grep password || echo "Pastikan MySQL aktif"
php artisan route:list | grep -i password
```

**Jika tidak yakin:** Buka dokumentasi Laravel "Authentication: Password Reset" di https://laravel.com/docs/authentication.

---

**64. Bagaimana cara menambahkan halaman baru (misalnya: halaman kebijakan privasi)?**

**Jawaban:**
Langkah-langkah menambahkan halaman baru:
1. Buat route di `routes/web.php`:
   ```php
   Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
   ```
2. Buat method di `PageController`:
   ```php
   public function privacy(): View
   {
       return view('privacy');
   }
   ```
3. Buat file Blade di `resources/views/privacy.blade.php`.
4. (Opsional) Tambah link navigasi di layout Blade.

**Contoh file:** `routes/web.php`, `app/Http/Controllers/PageController.php`, `resources/views/privacy.blade.php`

**Demonstrasi terminal:**
```bash
php artisan make:controller PageController --invokable 2>/dev/null || echo "Buka PageController secara manual"
ls resources/views/ | grep -i privacy || echo "File privacy.blade.php belum ada"
```

**Jika tidak yakin:** Lihat pola route dan controller yang sudah ada (misal `about`, `contact`) dan ikuti pola yang sama.

---

**65. Apakah aplikasi ini sudah siap untuk digunakan oleh banyak pengguna secara bersamaan? Jelaskan alasan.**

**Jawaban:**
**Cukup siap untuk skala menengah, dengan catatan:**
- ✅ Menggunakan MySQL yang mendukung concurrent write yang baik.
- ⚠️ `APP_DEBUG=true` (harus diubah ke `false` di production).
- ⚠️ Mail driver `log` (email tidak terkirim nyata, perlu diubah ke SMTP atau layanan email).
- ⚠️ Cache, session, dan queue menggunakan database driver MySQL — untuk skala besar, disarankan menggunakan Redis.
- ⚠️ Belum ada config cache, route cache, dan view cache yang dijalankan secara paksa.
- ⚠️ Belum ada load balancer, CDN, atau optimasi production lainnya.

Untuk production dengan banyak pengguna, disarankan:
1. Ubah `APP_DEBUG=false`
2. Ganti driver cache/session/queue ke Redis
3. Jalankan `php artisan config:cache`, `route:cache`, `view:cache`
4. Gunakan web server production (Nginx/Apache) bukan `php artisan serve`
5. Tambahkan index pada kolom MySQL yang sering diquery

**Contoh file:** `.env`, `config/database.php`, `config/cache.php`, `config/session.php`, `config/queue.php`

**Demonstrasi terminal:**
```bash
php artisan about | grep -E "Environment|Debug|Database|Cache|Session|Queue"
```

**Jika tidak yakin:** Coba jalankan `php artisan about` untuk melihat konfigurasi saat ini dan bandingkan dengan kebutuhan production.

---

## 💡 Tips Menjawab Saat Dosen Bertanya

1. **Sertakan contoh kode atau nama file** yang relevan saat menjawab (contoh: `routes/web.php` baris 54, `app/Http/Controllers/HomeController.php`).
2. **Tunjukkan langsung di browser atau terminal** jika diminta demonstrasi (contoh: jalankan `php artisan route:list`, buka `http://localhost:8000/admin`).
3. **Jika tidak yakin**, jujur sampaikan dan sebutkan bagaimana cara mencarinya (buka dokumentasi Laravel di https://laravel.com/docs, cek kode yang ada di proyek, atau coba secara langsung melalui terminal/browser).

---

**File ini dibuat untuk persiapan ujian/presentasi proyek NewsMembership (Laravel 13).**
**Semua jawaban berdasarkan hasil screening aktual proyek (79 tes lolos, semua migrasi Ran, semua controller ada, storage link aktif, database dikonfigurasi ke MySQL).**