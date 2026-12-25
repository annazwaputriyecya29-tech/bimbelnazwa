# Bimbel Nazwa

Aplikasi administrasi berbasis Laravel untuk membantu pengelolaan siswa, orang tua/wali, kelas bimbingan belajar, jadwal belajar, dan pembayaran.

## Status Fitur

| Modul | Status |
|---|---|
| Login dan logout | Tersedia |
| Dashboard | Tersedia sebagai navigasi |
| Data siswa | CRUD, pencarian, dan pagination |
| Data orang tua/wali | CRUD profil mandiri |
| Kelas bimbel | CRUD dasar |
| Jadwal belajar | CRUD terhubung ke kelas |
| Pembayaran | CRUD pencatatan pembayaran per siswa |

Fitur yang belum tersedia:

- role dan permission pengguna;
- registrasi dan reset password;
- relasi wali dengan siswa;
- pendaftaran siswa ke kelas;
- pengecekan konflik jadwal;
- tagihan otomatis dan saldo pembayaran;
- dashboard metrik dan laporan;
- audit perubahan data finansial.

Dokumentasi lengkap tersedia di [docs/blueprint.md](docs/blueprint.md).

## Teknologi

- PHP 8.3
- Laravel 13
- Blade
- SQLite sebagai database default
- PHPUnit
- Vite
- Tailwind CSS

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- Ekstensi PHP yang dibutuhkan Laravel
- SQLite atau database lain yang didukung Laravel

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run build
```

Untuk instalasi awal otomatis, Composer menyediakan:

```bash
composer run setup
```

Perintah setup akan menginstal dependency PHP dan npm, membuat `.env` bila belum ada, membuat application key, menjalankan migrasi, dan build aset.

## Menjalankan Aplikasi

Server pengembangan penuh:

```bash
composer run dev
```

Atau jalankan server Laravel dan Vite secara terpisah:

```bash
php artisan serve
npm run dev
```

Buka:

- `http://127.0.0.1:8000`
- `/` akan mengarahkan ke `/dashboard`
- Pengguna belum login akan diarahkan ke `/login`

## Akun Seeder

`DatabaseSeeder` membuat user contoh:

- Email: `test@example.com`
- Password: `password`

Akun tersebut berasal dari `UserFactory`. Jangan memakai akun atau kredensial contoh untuk produksi.

Seeder juga membuat 10 siswa contoh jika tabel siswa masih kosong.

## Struktur Modul

### Autentikasi

- Login dan logout.
- `remember me`.
- Pembatasan percobaan login 5 kali per menit.
- Seluruh route administrasi dilindungi middleware `auth`.
- Belum ada role, registrasi, atau reset password.

### Dashboard

- Sambutan sistem.
- Tautan ke siswa, orang tua, kelas, jadwal, dan pembayaran.
- Belum memiliki ringkasan atau laporan.

### Siswa

- CRUD profil siswa.
- Pencarian berdasarkan nama siswa, nama orang tua, kelas, dan nomor HP.
- Pagination 10 record per halaman.
- Pilihan jenis kelamin dibatasi `Laki-laki` atau `Perempuan`.
- Pilihan kelas dibatasi `TK` dan `SD Kelas 1` sampai `SD Kelas 6`.
- Penghapusan bersifat hard delete.

### Orang Tua

- CRUD nama orang tua, nomor HP, pekerjaan, dan alamat.
- Belum direlasikan ke record siswa.
- Penghapusan bersifat hard delete.

### Kelas Bimbel

- CRUD nama kelas, tingkat, mata pelajaran, biaya bulanan, dan keterangan.
- Belum memiliki kapasitas, status, pengajar tetap, atau roster siswa.
- Biaya bulanan belum menghasilkan tagihan atau menghitung pembayaran.

### Jadwal Belajar

- CRUD jadwal berdasarkan kelas.
- Berisi hari, jam mulai, jam selesai, dan nama pengajar.
- Jam selesai divalidasi harus setelah jam mulai.
- Belum melakukan pengecekan konflik jadwal.
- Menghapus kelas menghapus jadwal terkait melalui cascade delete.

### Pembayaran

- CRUD record pembayaran per siswa.
- Berisi bulan, tahun, tanggal bayar, jumlah, status, dan metode.
- Status didukung: `Lunas` dan `Belum Lunas`.
- Belum ada entitas tagihan, pembayaran sebagian, bukti, saldo, atau audit.
- Menghapus siswa menghapus pembayaran terkait melalui cascade delete.

## Struktur Route

Route utama:

```text
/                 Redirect ke /dashboard
/login            Halaman login
/dashboard        Dashboard
/logout           Logout
/siswa            Modul siswa
/orang-tua        Modul orang tua
/kelas            Modul kelas
/jadwal           Modul jadwal
/pembayaran       Modul pembayaran
```

Kelima modul memakai Laravel resource route, termasuk operasi index, create, store, show, edit, update, dan destroy.

## Struktur Database

Tabel utama:

- `users`;
- `siswas`;
- `orang_tuas`;
- `kelas_bimbels`;
- `jadwal_belajars`;
- `pembayarans`;
- `sessions`;
- `password_reset_tokens`;
- tabel cache dan queue bawaan Laravel.

Relasi database yang tersedia:

- `jadwal_belajars.kelas_bimbel_id` → `kelas_bimbels.id`;
- `pembayarans.siswa_id` → `siswas.id`.

Relasi orang tua-siswa, siswa-kelas, dan pembayaran-tagihan belum tersedia.

## Pengujian

Jalankan seluruh pengujian:

```bash
composer test
```

Atau:

```bash
php artisan test
```

Pengujian yang ada mencakup:

- halaman dasar berhasil diakses;
- CRUD siswa;
- pencarian dan pagination siswa;
- validasi jenis kelamin dan kelas;
- seeder siswa tidak menggandakan data.

## Kualitas Kode

Format PHP dengan Laravel Pint:

```bash
vendor/bin/pint
```

Periksa format tanpa mengubah file:

```bash
vendor/bin/pint --test
```

## Dokumentasi

- [Blueprint sistem](docs/blueprint.md)
- [Panduan agent](AGENTS.md)
- [Dokumentasi dashboard](docs/modules/dashboard.md)
- [Dokumentasi siswa](docs/modules/siswa.md)
- [Dokumentasi orang tua](docs/modules/orang-tua.md)
- [Dokumentasi kelas](docs/modules/kelas.md)
- [Dokumentasi jadwal](docs/modules/jadwal.md)
- [Dokumentasi pembayaran](docs/modules/pembayaran.md)
- [Dokumentasi autentikasi](docs/modules/autentikasi.md)

## Rencana Pengembangan

Urutan pengembangan berikutnya:

1. role dan pembatasan akses;
2. relasi orang tua dan siswa;
3. pendaftaran siswa ke kelas beserta kapasitas dan status;
4. pemeriksaan bentrok jadwal;
5. tagihan, pembayaran sebagian, koreksi, dan audit;
6. dashboard metrik dan laporan;
7. backup, restore, privasi, dan kesiapan produksi.

Detail keputusan dan milestone tersedia pada [docs/blueprint.md](docs/blueprint.md).
