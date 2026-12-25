# Modul Autentikasi dan Pengguna

## Status

**Belum tersedia dalam alur aplikasi.** Model `User` dan migrasi tabel pengguna/reset password/sesi berasal dari kerangka Laravel. Route web saat ini tidak menyediakan login, logout, manajemen akun, atau middleware akses aplikasi.

## Manual penggunaan

### Penggunaan saat ini

Belum ada proses login atau penggunaan akun melalui antarmuka. Jangan menganggap keberadaan tabel `users` sebagai bukti autentikasi telah aktif.

### Prosedur target (belum diimplementasikan)

1. Admin membuat atau mengundang akun staf melalui alur yang disetujui.
2. Pengguna masuk dengan kredensial yang aman.
3. Aplikasi membuat sesi terautentikasi dan menerapkan hak akses sebelum membuka route administrasi.
4. Pengguna keluar; sesi berakhir dan akses ke route terlindungi ditolak.
5. Reset kredensial mengikuti proses verifikasi yang disepakati.

Prosedur akun, peran, pemulihan akun, masa sesi, dan kebijakan kata sandi masih perlu ditentukan.

## UML

```mermaid
classDiagram
    class User {
      +id
      +name
      +email
      +password
      +email_verified_at
    }
    class Role {
      <<proposed>>
      +id
      +name
    }
    User "0..*" -- "0..*" Role : proposed access
```

```mermaid
sequenceDiagram
    actor Pengguna
    participant Login as Login UI (rencana)
    participant Auth as Laravel Auth (rencana)
    participant Protected as Route terlindungi (rencana)
    Pengguna->>Login: Kirim kredensial
    Login->>Auth: Verifikasi kredensial
    alt Kredensial valid
        Auth-->>Pengguna: Buat sesi
        Pengguna->>Protected: Akses halaman
        Protected->>Auth: Periksa sesi dan izin
        Protected-->>Pengguna: Tampilkan halaman sesuai peran
    else Kredensial tidak valid
        Auth-->>Login: Tolak dan tampilkan pesan aman
    end
```

## File terkait

- `app/Models/User.php`
- `database/migrations/0001_01_01_000000_create_users_table.php`
- `routes/web.php`
- `config/auth.php`

## Pengembangan berikutnya

Tentukan peran (misalnya admin dan staf), strategi provisioning akun, kebijakan reset kata sandi, dan cakupan middleware. Uji akses anonim, akses sesuai peran, serta penolakan akses yang tidak berizin.
