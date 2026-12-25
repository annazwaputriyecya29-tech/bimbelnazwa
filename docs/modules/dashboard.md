# Modul Dashboard

## Status

**Tersedia, sederhana.** Dashboard adalah halaman Blade statis dengan sambutan dan tautan ke modul siswa, orang tua, kelas bimbel, jadwal, dan pembayaran. Dashboard tidak menampilkan metrik operasional.

## Manual penggunaan

1. Buka route `/` untuk melihat halaman dashboard.
2. Pilih salah satu tautan menu untuk membuka modul terkait.
3. Gunakan tautan Dashboard pada navigasi atas untuk kembali (layout saat ini hanya menampilkan tautan Dashboard dan Data Siswa).

Dashboard saat ini tidak memuat metrik, filter, laporan, atau informasi personalisasi pengguna. Semua resource dapat diakses tanpa login.

## Alur bisnis

Dashboard menjadi titik masuk sederhana untuk navigasi ke modul administrasi. Tautan menuju orang tua, kelas, jadwal, dan pembayaran kini aktif dan mengarah ke resource CRUD masing-masing. Modul-modul belum terhubung menjadi proses registrasi/tagihan end-to-end.

## UML

```mermaid
flowchart LR
    U[Pengguna] --> R[GET /]
    R --> D[Dashboard Blade]
    D --> S[CRUD siswa]
    D --> O[CRUD orang tua]
    D --> K[CRUD kelas]
    D --> J[CRUD jadwal]
    D --> P[CRUD pembayaran]
    K -. jadwal terkait kelas .-> J
    S -. pembayaran terkait siswa .-> P
```

```mermaid
sequenceDiagram
    actor Pengguna
    participant Route as Laravel Route
    participant View as Dashboard Blade
    Pengguna->>Route: GET /
    Route->>View: render dashboard
    View-->>Pengguna: halaman dan tautan ke lima modul
```

## File terkait

- `routes/web.php`
- `resources/views/dashboard.blade.php`
- `resources/views/layouts/app.blade.php`

## Pengembangan berikutnya

Ringkasan jumlah siswa aktif, kelas, jadwal mendatang, dan tagihan tertunggak adalah usulan. Pastikan metrik memiliki definisi, sumber data, dan pembatasan akses sebelum implementasi.
