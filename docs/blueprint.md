# Blueprint Sistem Bimbel Nazwa

## 1. Gambaran Umum

Bimbel Nazwa adalah aplikasi administrasi berbasis web untuk membantu pengelolaan operasional bimbingan belajar. Sistem saat ini menyediakan:

- autentikasi pengguna;
- dashboard navigasi;
- pengelolaan siswa;
- pengelolaan orang tua/wali;
- pengelolaan kelas bimbel;
- pengelolaan jadwal belajar;
- pencatatan pembayaran siswa.

Fitur-fitur tersebut sudah tersedia sebagai CRUD dasar. Belum seluruhnya terintegrasi menjadi satu proses bisnis end-to-end. Orang tua belum terhubung ke siswa, siswa belum direlasikan ke kelas, biaya kelas belum membentuk tagihan, dan pembayaran belum memiliki entitas tagihan atau riwayat audit.

## 2. Teknologi dan Lingkungan

| Komponen | Implementasi |
|---|---|
| Bahasa backend | PHP 8.3 |
| Framework | Laravel 13 |
| View | Blade |
| Database default | SQLite |
| Database alternatif | Konfigurasi tersedia untuk MySQL, MariaDB, PostgreSQL, dan SQL Server |
| Pengujian | PHPUnit dan Laravel Test |
| Frontend aset | Vite dan Tailwind CSS |
| Perlindungan form | CSRF Laravel |
| Autentikasi | Session file secara default dan `Illuminate\Support\Facades\Auth` |

Database default menggunakan `database/database.sqlite`. Konfigurasi dapat diganti melalui `.env`.

## 3. Aktor dan Hak Akses Aktual

| Aktor | Implementasi saat ini |
|---|---|
| Pengguna terautentikasi | Satu jenis pengguna dari model `User`; belum ada peran atau otorisasi berbasis role |
| Tamu | Hanya dapat membuka halaman login |
| Pengguna yang login | Dapat membuka dashboard dan seluruh route resource siswa, orang tua, kelas, jadwal, dan pembayaran |
| Admin/staf | Belum dibedakan sebagai entitas atau role; perilaku akses identik |
| Orang tua/wali | Dicatat sebagai data, belum memiliki akun |
| Pengajar | Hanya dicatat sebagai nama pada jadwal |

Seluruh route bisnis berada dalam middleware `auth`. Route login dan proses login berada dalam middleware `guest`. Route login dibatasi `throttle:5,1`. Root `/` mengarahkan ke `/dashboard`, sehingga pengguna belum login diarahkan oleh middleware autentikasi ke login.

## 4. Struktur Sistem

```text
Browser
  |
  | HTTP request
  v
Laravel Route
  |-- guest
  |    |-- /login
  |    '-- POST /login
  |
  '-- auth
       |-- /dashboard
       |-- /logout
       |-- /siswa
       |-- /orang-tua
       |-- /kelas
       |-- /jadwal
       '-- /pembayaran
                 |
                 v
            Controller
                 |
                 v
         Eloquent Model
                 |
                 v
         SQLite / Database
```

## 5. Routing dan Endpoint

Route login, dashboard, dan logout didefinisikan pada `routes/web.php`.

| Method | Route | Nama route | Fungsi |
|---|---|---|---|
| GET | `/login` | `login` | Menampilkan login |
| POST | `/login` | `login.process` | Memvalidasi dan memproses login |
| POST | `/logout` | `logout` | Mengakhiri sesi |
| GET | `/dashboard` | `dashboard` | Menampilkan dashboard |
| GET | `/` | - | Redirect ke dashboard |

Kelima modul memakai resource route penuh:

| Modul | Prefix | Operasi tersedia |
|---|---|---|
| Siswa | `/siswa` | index, create, store, show, edit, update, destroy |
| Orang tua | `/orang-tua` | index, create, store, show, edit, update, destroy |
| Kelas | `/kelas` | index, create, store, show, edit, update, destroy |
| Jadwal | `/jadwal` | index, create, store, show, edit, update, destroy |
| Pembayaran | `/pembayaran` | index, create, store, show, edit, update, destroy |

Walaupun route `show` tersedia oleh resource route, implementasi belum semua memiliki kebutuhan halaman detail dan alur pekerjaan utama menggunakan index, create, edit, dan destroy.

## 6. Autentikasi

### 6.1 Login

Pengguna memasukkan email dan password pada halaman login.

1. Route `/login` menampilkan `auth/login.blade.php`.
2. Form mengirim data ke `POST /login`.
3. `AuthController::login()` memvalidasi email dan password.
4. Laravel mencoba autentikasi melalui `Auth::attempt()`.
5. Checkbox `remember` diteruskan sebagai flag sesi bertahan.
6. Sesi diregenerasi jika berhasil.
7. Pengguna diarahkan ke `/dashboard`.
8. Jika gagal, pengguna kembali ke form dengan pesan “Email atau password salah” dan email lama.

### 6.2 Logout

1. Pengguna menekan tombol Logout.
2. Form mengirim `POST /logout`.
3. `Auth::logout()` mengakhiri autentikasi.
4. Sesi diinvalidate.
5. Token CSRF diregenerasi.
6. Pengguna diarahkan ke halaman login.

### 6.3 Batasan

- Tidak ada registrasi pengguna.
- Tidak ada reset password khusus pada route aplikasi.
- Tidak ada manajemen role atau permission.
- Tidak ada pembatasan operasi berdasarkan kelompok pengguna.
- Seeder membuat satu user contoh bernama `Test User` dengan email `test@example.com`.

## 7. Dashboard

Dashboard menampilkan:

- sambutan untuk Bimbel Nazwa;
- tautan Data Siswa;
- tautan Data Orang Tua;
- tautan Data Kelas Bimbel;
- tautan Jadwal Belajar;
- tautan Pembayaran.

Dashboard belum menampilkan angka ringkasan, grafik, status tagihan, jadwal mendatang, atau filter. Layout utama menyediakan navigasi Dashboard dan Data Siswa serta tombol Logout.

## 8. Proses Bisnis yang Berjalan

### 8.1 Alur Login dan Navigasi

```mermaid
flowchart TD
    A[Buka aplikasi] --> B{/ Path atau sesi}
    B -->|Belum login| C[Halaman login]
    B -->|Sudah login| D[Dashboard]
    C --> E[Kirim email dan password]
    E --> F{Kredensial valid?}
    F -->|Tidak| G[Kembali dengan pesan gagal]
    F -->|Ya| H[Regenerasi sesi]
    H --> D
    D --> I[Data Siswa]
    D --> J[Data Orang Tua]
    D --> K[Data Kelas]
    D --> L[Jadwal Belajar]
    D --> M[Pembayaran]
```

### 8.2 Alur Pengelolaan Siswa

1. Pengguna membuka daftar siswa.
2. Sistem mengambil data siswa terbaru.
3. Pengguna dapat mencari berdasarkan nama siswa, nama orang tua, kelas, atau nomor HP.
4. Hasil pencarian dipaginate sebanyak 10 data per halaman.
5. Pengguna menambah siswa dengan form create.
6. Server memvalidasi field profil.
7. Data valid disimpan ke tabel `siswas`.
8. Pengguna dapat mengubah atau menghapus record melalui form atau request DELETE.
9. Perubahan berhasil menampilkan notifikasi sesi.

```mermaid
sequenceDiagram
    actor Pengguna
    participant UI as Form/Daftar Siswa
    participant Controller as SiswaController
    participant DB as tabel siswas
    Pengguna->>UI: Buka /siswa atau submit form
    UI->>Controller: HTTP request
    Controller->>Controller: Validasi dan pencarian
    alt Tambah atau ubah
        Controller->>DB: Create/update siswa
        DB-->>Controller: Selesai
        Controller-->>Pengguna: Redirect + notifikasi
    else Hapus
        Controller->>DB: DELETE siswa
        DB-->>Controller: Selesai
        Controller-->>Pengguna: Redirect + notifikasi
    else Pencarian
        Controller->>DB: Query nama/wali/kelas/HP
        DB-->>Pengguna: Pagination hasil
    end
```

### 8.3 Alur Pengelolaan Orang Tua

1. Pengguna membuka daftar orang tua.
2. Pengguna membuat profil dengan nama, nomor HP, pekerjaan, dan alamat.
3. Server memvalidasi field wajib dan panjang data.
4. Profil disimpan di tabel `orang_tuas`.
5. Pengguna dapat mengubah atau menghapus profil.

Modul ini berdiri sendiri. Tidak ada foreign key atau sinkronisasi dari profil ini ke profil siswa.

### 8.4 Alur Pengelolaan Kelas

1. Pengguna membuka daftar kelas.
2. Pengguna mengisi nama kelas, tingkat, mata pelajaran, biaya bulanan, dan keterangan.
3. Server memvalidasi nilai biaya agar numerik dan tidak negatif.
4. Data disimpan ke tabel `kelas_bimbels`.
5. Pengguna dapat mengubah atau menghapus kelas.

Kelas tidak memiliki kapasitas, status aktif, pengajar tetap, atau daftar siswa.

### 8.5 Alur Pengelolaan Jadwal

1. Pengguna membuka daftar jadwal.
2. Sistem memuat jadwal beserta relasi kelas.
3. Form create memuat seluruh kelas.
4. Pengguna memilih kelas, hari, jam mulai, jam selesai, dan nama pengajar.
5. Server memastikan kelas ada dan jam selesai setelah jam mulai.
6. Jadwal disimpan ke tabel `jadwal_belajars`.
7. Pengguna dapat mengubah atau menghapus jadwal.

Jika belum ada kelas, form create menampilkan pesan agar pengguna menambahkan kelas terlebih dahulu.

### 8.6 Alur Pengelolaan Pembayaran

1. Pengguna membuka daftar pembayaran beserta relasi siswa.
2. Form create memuat seluruh siswa.
3. Pengguna memilih siswa, bulan, tahun, tanggal pembayaran, jumlah, status, dan metode pembayaran.
4. Server memvalidasi siswa, tahun, jumlah, status, dan panjang metode.
5. Pembayaran disimpan ke tabel `pembayarans`.
6. Pengguna dapat mengubah atau menghapus pembayaran.

Jika belum ada siswa, form create meminta pengguna menambahkan siswa terlebih dahulu.

## 9. Entitas dan Skema Aktual

### 9.1 Model User

User menggunakan Laravel Authenticatable.

Data utama:

- `id`;
- `name`;
- `email`;
- `email_verified_at`;
- `password`;
- `remember_token`;
- timestamps.

Migration bawaan menyediakan tabel `users`, `password_reset_tokens`, dan `sessions`.

### 9.2 Tabel Siswa

Tabel: `siswas`

| Kolom | Aturan |
|---|---|
| `id` | Primary key |
| `nama_siswa` | String, wajib |
| `nama_orang_tua` | String, wajib |
| `jenis_kelamin` | String, harus `Laki-laki` atau `Perempuan` |
| `umur` | Integer, wajib, minimal 1 |
| `kelas` | String, hanya TK dan SD Kelas 1–6 pada form/rule |
| `no_hp` | String, wajib, maksimal 20 |
| `alamat` | Text, wajib |
| timestamps | Waktu create/update |

Siswa memiliki factory dan seeder contoh. Seeder siswa hanya membuat 10 data jika tabel masih kosong.

### 9.3 Tabel Orang Tua

Tabel: `orang_tuas`

| Kolom | Aturan |
|---|---|
| `nama_orang_tua` | String, wajib, maksimal 255 |
| `no_hp` | String, wajib, maksimal 20 |
| `pekerjaan` | String, wajib, maksimal 255 |
| `alamat` | Text, wajib |
| timestamps | Waktu create/update |

Belum ada kolom `siswa_id`, maupun relasi banyak-ke-banyak.

### 9.4 Tabel Kelas

Tabel: `kelas_bimbels`

| Kolom | Aturan |
|---|---|
| `nama_kelas` | String, wajib, maksimal 255 |
| `tingkat` | String, wajib, maksimal 100 |
| `mata_pelajaran` | String, wajib, maksimal 255 |
| `biaya_bulanan` | Decimal(12,2), wajib, minimal 0 |
| `keterangan` | Text, nullable |
| timestamps | Waktu create/update |

Belum ada relasi ke siswa dan belum ada konsep roster atau kapasitas.

### 9.5 Tabel Jadwal

Tabel: `jadwal_belajars`

| Kolom | Aturan |
|---|---|
| `kelas_bimbel_id` | Foreign key ke `kelas_bimbels` |
| `hari` | String, wajib |
| `jam_mulai` | Time, wajib |
| `jam_selesai` | Time, wajib dan lebih akhir dari mulai |
| `nama_pengajar` | String, wajib |
| timestamps | Waktu create/update |

Foreign key menggunakan `cascadeOnDelete`. Menghapus kelas menghapus jadwal yang terkait.

### 9.6 Tabel Pembayaran

Tabel: `pembayarans`

| Kolom | Aturan |
|---|---|
| `siswa_id` | Foreign key ke `siswas` |
| `bulan` | String, wajib |
| `tahun` | Year, integer, 2020–2100 |
| `tanggal_bayar` | Date, nullable |
| `jumlah` | Decimal(12,2), wajib, minimal 0 |
| `status` | `Lunas` atau `Belum Lunas` |
| `metode_pembayaran` | String, nullable, maksimal 100 |
| timestamps | Waktu create/update |

Foreign key menggunakan `cascadeOnDelete`. Menghapus siswa menghapus pembayaran terkait.

Tidak ada `tagihan_id`, unique periode siswa/bulan/tahun, saldo, bukti pembayaran, atau audit.

## 10. UML Domain Aktual

```mermaid
classDiagram
    class User {
        +id
        +name
        +email
        +password
        +remember_token
    }

    class Siswa {
        +id
        +nama_siswa
        +nama_orang_tua
        +jenis_kelamin
        +umur
        +kelas
        +no_hp
        +alamat
    }

    class OrangTua {
        +id
        +nama_orang_tua
        +no_hp
        +pekerjaan
        +alamat
    }

    class KelasBimbel {
        +id
        +nama_kelas
        +tingkat
        +mata_pelajaran
        +biaya_bulanan
        +keterangan
    }

    class JadwalBelajar {
        +id
        +kelas_bimbel_id
        +hari
        +jam_mulai
        +jam_selesai
        +nama_pengajar
    }

    class Pembayaran {
        +id
        +siswa_id
        +bulan
        +tahun
        +tanggal_bayar
        +jumlah
        +status
        +metode_pembayaran
    }

    KelasBimbel "1" --> "0..*" JadwalBelajar : cascade delete
    Siswa "1" --> "0..*" Pembayaran : cascade delete
```

Relasi yang belum terbentuk:

- `OrangTua` — `Siswa`;
- `Siswa` — `KelasBimbel`;
- `KelasBimbel` — `Pembayaran`;
- `KelasBimbel` — data pengajar sebagai entitas;
- `Siswa` — tagihan.

## 11. UML Workflow Utama

```mermaid
flowchart LR
    Guest[Pengguna belum login] --> Login[POST /login]
    Login -->|Berhasil| Session[Sesi autentikasi]
    Session --> Dashboard
    Dashboard --> Siswa
    Dashboard --> OrangTua[Orang tua]
    Dashboard --> Kelas[Kelas]
    Dashboard --> Jadwal
    Dashboard --> Pembayaran
    Kelas --> Jadwal
    Siswa --> Pembayaran
    OrangTua -. belum terhubung .-> Siswa
    Kelas -. belum terhubung .-> Siswa
    Kelas -. biaya belum membentuk tagihan .-> Pembayaran
```

## 12. Batasan Implementasi Saat Ini

### 12.1 Integrasi

- Tidak ada pendaftaran siswa ke kelas.
- Tidak ada daftar siswa dalam kelas.
- Tidak ada relasi orang tua dan siswa.
- Tidak ada perhitungan tagihan berdasarkan `biaya_bulanan`.
- Pembayaran hanya merupakan record pembayaran/status manual.
- Tidak ada laporan pembayaran atau piutang.
- Tidak ada dashboard operasional dengan data agregat.

### 12.2 Validasi

- Hari jadwal hanya divalidasi sebagai string; form membatasi pilihan Senin–Minggu.
- Bulan pembayaran hanya divalidasi sebagai string; form membatasi pilihan Januari–Desember.
- Metode pembayaran hanya divalidasi sebagai string, dengan opsi form Tunai, Transfer, atau E-Wallet.
- Tingkat kelas adalah string bebas.
- Kode pembayaran tidak memiliki unique constraint per siswa dan periode.

### 12.3 Penghapusan dan Audit

- Penghapusan siswa dan kelas memiliki efek cascade pada pembayaran dan jadwal.
- Penghapusan record modul lain bersifat hard delete.
- Tidak ada soft delete.
- Tidak ada log perubahan harga, pembayaran, jadwal, atau data siswa.
- Tidak ada riwayat koreksi pembayaran.

### 12.4 Autentikasi

- Semua data administrasi hanya dibedakan oleh login, bukan role.
- Tidak ada registrasi atau reset password UI.
- Tidak ada pengelolaan akun melalui dashboard.

## 13. Sumber Data dan Seeder

| Sumber | Status |
|---|---|
| `DatabaseSeeder` | Membuat satu user contoh dan memanggil `SiswaSeeder` |
| `UserFactory` | Membuat user Laravel contoh |
| `SiswaFactory` | Membuat data siswa acak |
| `SiswaSeeder` | Membuat 10 siswa jika tabel siswa kosong |
| Seeder orang tua | Belum tersedia |
| Seeder kelas | Belum tersedia |
| Seeder jadwal | Belum tersedia |
| Seeder pembayaran | Belum tersedia |

`composer test` dapat digunakan untuk menjalankan suite pengujian. Saat ini tersedia pengujian CRUD, pencarian, pagination, validasi pilihan siswa, dan seeder siswa.

## 14. Manual Penggunaan Ringkas

### 14.1 Masuk

1. Buka `/login`.
2. Masukkan email dan password.
3. Centang Ingat saya bila diperlukan.
4. Tekan Login.

### 14.2 Kelola Siswa

1. Buka Data Siswa dari dashboard.
2. Gunakan pencarian untuk nama siswa, orang tua, kelas, atau nomor HP.
3. Tekan Tambah Siswa dan lengkapi formulir.
4. Gunakan Edit untuk memperbarui.
5. Gunakan Hapus dan konfirmasi dialog browser untuk menghapus.

### 14.3 Kelola Orang Tua

1. Buka Data Orang Tua.
2. Tambah atau ubah nama, nomor HP, pekerjaan, dan alamat.
3. Gunakan tombol Hapus untuk menghapus data.

### 14.4 Kelola Kelas

1. Buka Data Kelas Bimbel.
2. Isi nama, tingkat, mata pelajaran, biaya bulanan, dan keterangan.
3. Simpan, edit, atau hapus kelas.
4. Ingat bahwa menghapus kelas menghapus jadwal terkait.

### 14.5 Kelola Jadwal

1. Pastikan minimal satu kelas tersedia.
2. Buka Jadwal Belajar.
3. Pilih kelas, hari, jam mulai, jam selesai, dan pengajar.
4. Simpan perubahan atau hapus jadwal.

### 14.6 Kelola Pembayaran

1. Pastikan minimal satu siswa tersedia.
2. Buka Pembayaran.
3. Pilih siswa, bulan, tahun, tanggal, jumlah, status, dan metode.
4. Simpan atau perbarui record.
5. Gunakan Hapus bila record perlu dihapus.

## 15. Keputusan Bisnis yang Belum Ditentukan

Pertanyaan berikut belum memiliki jawaban yang diterapkan dalam implementasi:

- apakah satu siswa dapat mengikuti lebih dari satu kelas;
- apakah kelas memiliki kapasitas dan status aktif;
- apakah orang tua dan siswa berelasi satu-ke-banyak atau banyak-ke-banyak;
- sumber data utama untuk nama dan nomor orang tua;
- apakah jadwal berbasis hari berulang atau tanggal spesifik;
- apakah sistem harus mendeteksi konflik pengajar atau ruang;
- apakah pembayaran berkaitan dengan tagihan atau hanya pencatatan transaksi;
- apakah pembayaran dapat dicicil atau dibayar sebagian;
- apakah perlu bukti transfer atau bukti pembayaran;
- bagaimana diskon, pengembalian dana, jatuh tempo, dan koreksi dihitung;
- apakah role admin dan staf perlu dibedakan;
- apakah pengajar perlu memiliki akun dan hak akses.

## 16. Target Arsitektur Data

Rancangan berikut adalah proposal dan belum diimplementasikan.

```mermaid
classDiagram
    class User
    class Role
    class Siswa
    class OrangTua
    class PendaftaranKelas
    class KelasBimbel
    class JadwalBelajar
    class Tagihan
    class Pembayaran

    User "0..*" -- "0..*" Role : role
    OrangTua "1..*" -- "0..*" Siswa : wali
    Siswa "1" --> "0..*" PendaftaranKelas
    KelasBimbel "1" --> "0..*" PendaftaranKelas
    KelasBimbel "1" --> "0..*" JadwalBelajar
    Siswa "1" --> "0..*" Tagihan
    Tagihan "1" --> "0..*" Pembayaran
```

Sebelum implementasi, keputusan kardinalitas dan migrasi data lama harus disetujui.

## 17. Workflow Rencana Lintas Modul

```mermaid
flowchart TD
    A[Login dengan role] --> B[Kelola master data]
    B --> C[Daftarkan siswa]
    C --> D[Hubungkan wali]
    D --> E[Pilih kelas]
    E --> F{Kapasitas dan tingkat valid?}
    F -->|Tidak| E
    F -->|Ya| G[Daftarkan ke kelas]
    G --> H[Buat jadwal]
    H --> I{Konflik jadwal?}
    I -->|Ya| H
    I -->|Tidak| J[Publikasikan jadwal]
    J --> K[Buat tagihan]
    K --> L[Catat pembayaran]
    L --> M[Perbarui status tagihan]
    M --> N[Dashboard dan laporan]
```

Tahapan ini merupakan target pengembangan, bukan perilaku aplikasi saat ini.

## 18. Milestone Pengembangan

| Milestone | Status | Pekerjaan utama | Kriteria selesai |
|---|---|---|---|
| M0 — Fondasi aplikasi | Selesai sebatas implementasi awal | Laravel, SQLite, layout, CRUD dasar | Aplikasi dapat dijalankan dan modul CRUD dapat diakses |
| M1 — Penguatan siswa | Selesai | Pencarian, pagination, validasi pilihan, factory, seeder, pengujian | CRUD siswa, pencarian, pagination, dan validasi teruji |
| M2 — Autentikasi | Selesai | Login, logout, remember me, throttle, middleware auth/guest | Semua route bisnis terlindungi sesi dan logout menghapus sesi |
| M3 — Integrasi wali dan siswa | Belum | Relasi orang tua-siswa, deduplikasi, migrasi data lama | Kardinalitas disetujui dan sinkronisasi teruji |
| M4 — Pendaftaran dan kelas | Belum | Pendaftaran siswa, roster, kapasitas, status, biaya kelas | Siswa dapat ditautkan ke kelas dengan aturan valid |
| M5 — Penguatan jadwal | Belum | Hari/waktu terstandar, tanggal atau pola berulang, konflik, status | Bentrok tidak tersimpan dan jadwal dapat dikelola konsisten |
| M6 — Tagihan dan pembayaran | Belum | Tagihan, periode, pembayaran sebagian, koreksi, bukti, audit | Saldo dan status tagihan dapat dihitung secara konsisten |
| M7 — Role dan operasional | Belum | Role, izin, dashboard metrik, laporan, backup | Akses dibatasi oleh role dan dashboard menunjukkan data valid |
| M8 — Kesiapan rilis | Belum | Uji regresi, privasi, backup/restore, konfigurasi produksi | Prosedur operasi dan pemulihan telah diuji |

Urutan M3–M8 adalah rencana. Tidak boleh dianggap selesai hanya karena menu atau tabel terkait sudah terlihat.

## 19. Pekerjaan Dokumentasi dan Aturan Agent

Setiap agent yang mengubah modul wajib:

1. Membaca blueprint ini sebelum bekerja.
2. Membaca dokumen modul terkait di `docs/modules/`.
3. Memeriksa implementasi aktual, bukan hanya dokumentasi lama.
4. Membuat atau memperbarui `docs/modules/{nama-module}.md` setelah mengubah modul.
5. Menulis manual penggunaan yang sesuai implementasi.
6. Menambahkan UML flow, sequence, atau class yang relevan.
7. Memperbarui blueprint bila perubahan mengubah workflow lintas modul, milestone, relasi, atau status implementasi.
8. Menandai fitur rencana dengan jelas sebagai rencana.
9. Tidak mengarang keputusan bisnis yang belum disetujui.
10. Menjalankan pengujian atau menyebut alasan bila pengujian tidak diperlukan.

## 20. Indeks Dokumentasi Modul

| Modul | Dokumen |
|---|---|
| Dashboard | `docs/modules/dashboard.md` |
| Siswa | `docs/modules/siswa.md` |
| Orang tua | `docs/modules/orang-tua.md` |
| Kelas | `docs/modules/kelas.md` |
| Jadwal | `docs/modules/jadwal.md` |
| Pembayaran | `docs/modules/pembayaran.md` |
| Autentikasi | `docs/modules/autentikasi.md` |

Dokumen modul harus mencerminkan implementasi aktual dan status rencana.

## 21. Operasi Pengembangan

Migrasi:

```bash
php artisan migrate
```

Seeder:

```bash
php artisan db:seed
```

Untuk hosting produksi, pasang `APP_KEY`, matikan `APP_DEBUG`, isi `APP_URL` dan database yang benar, pastikan direktori sesi dapat ditulis, lalu jalankan `php artisan migrate --force`. Jangan gunakan akun contoh seeder di produksi. Lihat [panduan autentikasi](./modules/autentikasi.md) untuk checklist login dan sesi.

Pengujian:

```bash
composer test
```

Server pengembangan:

```bash
composer run dev
```

## 22. Keamanan dan Privasi

- Semua route administrasi wajib tetap berada dalam middleware `auth`.
- Gunakan rate limiting pada endpoint login.
- Lindungi form dengan CSRF.
- HTTPS wajib digunakan pada domain produksi, termasuk halaman login dan sesi.
- Jangan menyimpan password dalam teks biasa.
- Sesi harus diregenerasi setelah login.
- Batasi akses ekspor atau laporan pada implementasi yang akan datang.
- Data siswa dan wali merupakan data pribadi.
- Jangan memasukkan data pribadi nyata dalam factory, seeder, screenshot, atau dokumentasi.
- Tentukan kebijakan retensi, koreksi, dan penghapusan data sebelum produksi.
- Buat backup database dan uji pemulihan sebelum menyimpan data operasional penting.
