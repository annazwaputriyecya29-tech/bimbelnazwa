# Modul Kelas dan Pendaftaran

## Status

**Tersedia sebagai CRUD dasar.** Kelas bimbel menyimpan nama kelas, tingkat, mata pelajaran, biaya bulanan, dan keterangan. Belum ada relasi pendaftaran siswa, kapasitas, status kelas, atau pengajar tetap. Field `kelas` pada profil siswa tetap merupakan teks terpisah.

## Manual penggunaan

### Manual penggunaan saat ini

1. Buka **Data Kelas Bimbel** pada dashboard atau route `/kelas`.
2. Pilih **Tambah Kelas**, lalu isi nama, tingkat, mata pelajaran, biaya bulanan, dan keterangan opsional.
3. Simpan; kelas yang valid akan tampil di daftar.
4. Gunakan **Edit** untuk memperbarui atau **Hapus** untuk menghapus permanen setelah konfirmasi.
5. Daftar menampilkan semua record tanpa pagination/pencarian.

Biaya harus numerik dan minimal 0; nama, tingkat, dan mata pelajaran wajib. Tingkat adalah teks bebas, tidak dibatasi daftar pilihan.

### Relasi dan konsekuensi

Kelas dapat dipilih saat membuat jadwal. Kelas tidak terhubung ke siswa atau pembayaran, dan biaya bulanan belum dipakai untuk menghitung biaya siswa. Jika kelas dihapus, jadwal kelas tersebut dihapus oleh foreign key cascade. Pendaftaran/roster belum tersedia.

## UML

```mermaid
classDiagram
    class Siswa {
      +id
      +nama_siswa
      +kelas: tingkat sekolah saat ini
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
    KelasBimbel "1" --> "0..*" JadwalBelajar : foreign key
```

Tidak ada relasi pendaftaran antara `KelasBimbel` dan `Siswa`.

```mermaid
sequenceDiagram
    actor Staf
    participant UI as Form kelas
    participant Controller as KelasBimbelController
    participant DB as Tabel kelas_bimbels
    Staf->>UI: Isi detail kelas dan biaya
    UI->>Controller: POST /kelas
    Controller->>Controller: Validasi input
    Controller->>DB: Simpan kelas
    DB-->>Staf: Redirect ke daftar + notifikasi
```

## File terkait

- `routes/web.php`
- `app/Http/Controllers/KelasBimbelController.php`
- `app/Models/KelasBimbel.php`
- `database/migrations/2026_11_21_071606_create_kelas_bimbels_table.php`
- `resources/views/kelas/`
- `app/Http/Controllers/JadwalBelajarController.php`
- `database/migrations/2026_11_21_071700_create_jadwal_belajars_table.php`

## Pengembangan berikutnya

Tentukan perbedaan tingkat sekolah dan kelompok bimbel, kardinalitas pendaftaran siswa-kelas, kapasitas, serta aturan bagaimana `biaya_bulanan` menjadi dasar tagihan. Jangan menganggap data kelas saat ini sudah memiliki siswa terdaftar.
