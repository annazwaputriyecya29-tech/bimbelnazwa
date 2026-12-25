# Modul Data Orang Tua/Wali

## Status

**Tersedia sebagai CRUD profil mandiri.** Profil orang tua berisi nama, nomor HP, pekerjaan, dan alamat. Belum ada relasi ke siswa; siswa juga menyimpan nama orang tua dan nomor HP secara langsung. Tidak ada akun wali atau komunikasi/notifikasi.

## Manual penggunaan

### Manual penggunaan saat ini

1. Buka **Data Orang Tua** pada dashboard atau route `/orang-tua`.
2. Pilih **Tambah Orang Tua**, lalu isi nama orang tua, nomor HP, pekerjaan, dan alamat.
3. Simpan. Profil yang valid tampil pada daftar.
4. Gunakan **Edit** untuk memperbarui profil atau **Hapus** untuk menghapus permanen setelah konfirmasi.
5. Pesan validasi ditampilkan pada field yang bermasalah.

Semua field wajib diisi; nama dan pekerjaan maksimal 255 karakter; nomor HP maksimal 20 karakter. Daftar menampilkan semua record tanpa pagination/pencarian.

### Relasi yang belum tersedia

Record pada modul ini independen dari record siswa. Membuat/mengubah/menghapus profil orang tua tidak akan memperbarui field wali pada siswa. Menentukan relasi dan konsolidasi data merupakan pekerjaan lanjutan.

## UML

```mermaid
classDiagram
    class OrangTua {
      +id
      +nama_orang_tua
      +no_hp
      +pekerjaan
      +alamat
    }
    class Siswa {
      +id
      +nama_orang_tua
      +no_hp
    }
```

Tidak ada relasi antara `OrangTua` dan `Siswa` pada skema saat ini.

```mermaid
sequenceDiagram
    actor Staf
    participant UI as Form Orang Tua
    participant Controller as OrangTuaController
    participant DB as Tabel orang_tuas
    Staf->>UI: Isi nama, nomor HP, pekerjaan, alamat
    UI->>Controller: POST /orang-tua
    Controller->>Controller: Validasi request
    Controller->>DB: Simpan profil
    DB-->>Staf: Redirect ke daftar + notifikasi
```

## File terkait

- `routes/web.php`
- `app/Http/Controllers/OrangTuaController.php`
- `app/Models/OrangTua.php`
- `database/migrations/2026_11_21_064734_create_orang_tuas_table.php`
- `resources/views/orang_tua/`
- `app/Models/Siswa.php`

## Pengembangan berikutnya

Putuskan kardinalitas relasi wali-siswa, aturan sumber data utama, deduplikasi, dan migrasi nilai `nama_orang_tua`/`no_hp` yang sudah ada. Jangan menganggap profil orang tua yang berdiri sendiri otomatis terkait dengan siswa.
