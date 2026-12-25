# Modul Jadwal Belajar

## Status

**Tersedia sebagai CRUD dasar.** Jadwal terhubung ke satu kelas bimbel dan berisi hari, jam mulai, jam selesai, serta nama pengajar.

## Manual penggunaan

### Manual penggunaan saat ini

1. Pastikan setidaknya satu kelas telah dibuat.
2. Buka **Jadwal Belajar** pada dashboard atau route `/jadwal`.
3. Pilih **Tambah Jadwal**, tentukan kelas, hari, waktu mulai/selesai, dan nama pengajar, lalu simpan.
4. Daftar menampilkan kelas, hari, jam, serta pengajar.
5. Gunakan **Edit** untuk memperbarui atau **Hapus** untuk menghapus jadwal permanen setelah konfirmasi.
6. Jika belum ada kelas, form menawarkan tautan untuk menambahkan kelas terlebih dahulu.

Semua field wajib; kelas harus ada di tabel `kelas_bimbels`; waktu selesai harus setelah waktu mulai. Form menawarkan hari Senin–Minggu, tetapi server hanya mewajibkan teks dan belum membatasi pilihan hari. Daftar tidak mendukung pencarian/pagination.

### Batasan implementasi

Jadwal adalah pola hari/jam tanpa tanggal spesifik, status, lokasi, atau pengulangan eksplisit. Server memvalidasi urutan jam, tetapi belum mendeteksi tumpang tindih jadwal kelas/pengajar. Foreign key menggunakan cascade: menghapus kelas menghapus jadwal kelas tersebut.

## UML

```mermaid
classDiagram
    class KelasBimbel {
      +id
      +nama_kelas
    }
    class JadwalBelajar {
      +id
      +kelas_bimbel_id
      +hari
      +waktu_mulai
      +waktu_selesai
      +nama_pengajar
    }
    KelasBimbel "1" --> "0..*" JadwalBelajar : foreign key, cascade delete
```

```mermaid
sequenceDiagram
    actor Staf
    participant UI as Form jadwal
    participant Controller as JadwalBelajarController
    participant DB as Database
    Staf->>UI: Pilih kelas, hari, waktu, pengajar
    UI->>Controller: POST /jadwal
    Controller->>Controller: Validasi kelas dan jam selesai
    Controller->>DB: INSERT jadwal_belajars
    DB-->>Staf: Redirect ke daftar + notifikasi
```

## Pengembangan berikutnya

Tentukan apakah jadwal adalah pola mingguan atau sesi bertanggal, lalu tetapkan zona waktu, aturan konflik, perubahan/pembatalan, dan notifikasi. Uji konflik batas waktu dan jadwal bersamaan sebelum mengandalkan jadwal untuk operasional.

## File terkait

- `routes/web.php`
- `app/Http/Controllers/JadwalBelajarController.php`
- `app/Models/JadwalBelajar.php`
- `database/migrations/2026_11_21_071700_create_jadwal_belajars_table.php`
- `resources/views/jadwal/`
