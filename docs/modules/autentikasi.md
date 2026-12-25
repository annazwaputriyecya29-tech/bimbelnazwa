# Modul Autentikasi dan Pengguna

## Status

**Tersedia.** Login dan logout menggunakan Laravel session authentication. Semua route administrasi dilindungi middleware `auth`; route login hanya tersedia untuk tamu. Belum ada registrasi, reset password, manajemen akun, role, atau permission.

## Manual penggunaan

### Login dan logout

1. Buka `/login` atau kunjungi `/`, yang mengarahkan ke dashboard lalu halaman login bila belum terautentikasi.
2. Masukkan email dan password akun yang sudah ada, lalu tekan **LOGIN**. `Ingat saya` bersifat opsional.
3. Kredensial yang benar membuka dashboard. Kredensial yang salah menampilkan pesan kesalahan pada form.
4. Gunakan tombol logout di navigasi untuk mengakhiri sesi.

Tidak ada halaman pendaftaran atau pembuatan akun. Akun harus diprovisikan melalui proses administratif yang aman. Seeder membuat akun contoh `test@example.com` dengan password factory; akun tersebut hanya untuk pengembangan dan **tidak boleh digunakan di produksi**.

### Checklist konfigurasi hosting

- Atur `APP_KEY` pada environment hosting dengan menjalankan `php artisan key:generate` sekali pada instalasi tersebut. Jangan menyalin key dari instalasi lain atau menggantinya saat aplikasi sudah menyimpan sesi/data terenkripsi.
- Atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://bimbelnazwa.my.id`, serta kredensial database produksi yang valid. URL generator Laravel memaksa scheme HTTPS ketika aplikasi berjalan di produksi atau `APP_URL` sudah menggunakan HTTPS.
- Domain produksi `bimbelnazwa.my.id` dialihkan dari HTTP ke HTTPS oleh `public/.htaccess`; pastikan SSL domain aktif pada hosting. Buka `https://bimbelnazwa.my.id/login`.
- Jalankan `php artisan migrate --force` terhadap database produksi yang benar. Tabel `users` wajib tersedia dan berisi akun yang memang akan digunakan untuk login.
- Driver sesi default aplikasi adalah `file`; pastikan `storage/framework/sessions` dapat ditulis oleh PHP. Jika hosting menggunakan `SESSION_DRIVER=database`, migrasikan tabel `sessions` juga.
- Setelah mengubah environment atau konfigurasi, jalankan `php artisan config:clear` (atau bangun ulang cache konfigurasi setelah nilainya benar).
- Jika halaman login tetap error/kosong, periksa `storage/logs/laravel.log` di hosting. `No application encryption key has been specified` menunjukkan `APP_KEY` belum dipasang; error koneksi atau tabel database menunjukkan konfigurasi/migrasi hosting perlu dibetulkan.

Jangan mengunggah `.env` ke repository publik atau membagikan `APP_KEY` dan kredensial database.

## Alur bisnis aktual

1. `GET /login` menampilkan form Blade.
2. `POST /login` memvalidasi email/password dan memiliki batas 5 percobaan per menit.
3. Laravel memeriksa kredensial melalui `Auth::attempt()`.
4. Jika benar, sesi diregenerasi dan pengguna diarahkan ke dashboard.
5. Jika salah, pengguna dikembalikan ke form dengan pesan umum.
6. `POST /logout` mengakhiri autentikasi, menginvalidasi sesi, dan meregenerasi token CSRF.

## Aturan penting

- Semua route administrasi tetap harus berada dalam middleware `auth`.
- Form dilindungi CSRF; password disimpan menggunakan hash Laravel.
- Akses login produksi wajib menggunakan HTTPS agar kredensial dan cookie sesi tidak dikirim lewat koneksi biasa.
- Tidak ada self-registration, reset password, atau pembagian hak akses berdasarkan role.
- `APP_KEY` wajib tersedia pada hosting; login tidak dapat membuat sesi terenkripsi dengan benar bila key kosong.
- Driver sesi file menghindari ketergantungan awal pada tabel sesi. Hosting harus memberi izin tulis pada direktori sesi; deployment yang memilih driver database harus menjalankan migrasi tabel `sessions`.

## UML

```mermaid
sequenceDiagram
    actor Pengguna
    participant Route as Laravel Route
    participant Form as auth/login.blade.php
    participant Auth as Laravel Auth
    participant DB as Tabel users
    participant Dashboard
    Pengguna->>Route: GET /login
    Route->>Form: Render form
    Form-->>Pengguna: Form email dan password
    Pengguna->>Route: POST /login
    Route->>Auth: Validasi dan Auth::attempt
    Auth->>DB: Cari akun dan verifikasi hash
    alt Kredensial benar
        Auth-->>Route: Autentikasi berhasil
        Route->>Route: Regenerasi sesi
        Route->>Dashboard: Redirect
    else Kredensial salah
        Auth-->>Route: Tolak kredensial
        Route-->>Pengguna: Kembali dengan pesan error
    end
```

```mermaid
flowchart TD
    Guest[Tamu] --> Login[GET /login]
    Login --> Submit[POST /login]
    Submit --> Valid{Kredensial valid?}
    Valid -->|Ya| Session[Sesi diregenerasi]
    Session --> Dashboard[Dashboard terlindungi]
    Valid -->|Tidak| Error[Pesan validasi]
    Error --> Login
    Dashboard --> Logout[POST /logout]
    Logout --> Guest
```

## File terkait

- `app/Http/Controllers/AuthController.php`
- `app/Models/User.php`
- `routes/web.php`
- `resources/views/auth/login.blade.php`
- `config/auth.php`
- `config/session.php`
- `public/.htaccess`
- `database/migrations/0001_01_01_000000_create_users_table.php`
- `tests/Feature/AuthenticationTest.php`
