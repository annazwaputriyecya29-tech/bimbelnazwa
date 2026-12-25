# Modul Tagihan dan Pembayaran

## Status

**Tersedia sebagai CRUD pencatatan pembayaran dasar.** Data dicatat per siswa dan bulan/tahun dengan jumlah, status, tanggal opsional, dan metode opsional. Modul belum membentuk tagihan otomatis atau rekonsiliasi terhadap biaya kelas.

## Manual penggunaan

### Manual penggunaan saat ini

1. Pastikan setidaknya satu siswa sudah tersedia.
2. Buka **Pembayaran** pada dashboard atau route `/pembayaran`.
3. Pilih **Tambah Pembayaran**, pilih siswa, bulan, dan tahun; isi jumlah dan status; tanggal dan metode dapat diisi bila tersedia.
4. Simpan. Daftar menampilkan nama siswa, periode, jumlah, dan status.
5. Gunakan **Edit** untuk memperbarui record atau **Hapus** untuk menghapus permanen setelah konfirmasi.
6. Jika belum ada siswa, form menyediakan tautan untuk menambah siswa terlebih dahulu.

Tahun dibatasi 2020–2100, jumlah harus numerik minimal 0, status harus `Lunas` atau `Belum Lunas`. Form menawarkan nama bulan dan metode Tunai, Transfer, atau E-Wallet; server hanya mewajibkan bulan sebagai teks dan menerima metode berupa teks opsional maksimal 100 karakter. Tanggal bayar dan metode bersifat opsional pada server. Daftar menampilkan semua record tanpa pagination/pencarian.

### Batasan dan konsekuensi

`biaya_bulanan` pada kelas tidak otomatis membentuk atau menentukan jumlah pembayaran. Tidak ada unique constraint agar satu siswa hanya punya satu record per bulan/tahun; status tidak dihitung dari transaksi; pembayaran sebagian tidak direpresentasikan sebagai saldo/tagihan. Penghapusan siswa menghapus pembayaran terkait melalui cascade, sementara pembayaran sendiri dapat diubah/dihapus tanpa audit.

## UML

```mermaid
classDiagram
    class Siswa {
      +id
      +nama_siswa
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
    class KelasBimbel {
      +id
      +biaya_bulanan
    }
    Siswa "1" --> "0..*" Pembayaran : foreign key, cascade delete
```

Tidak ada relasi antara `KelasBimbel` dan `Pembayaran`.

```mermaid
sequenceDiagram
    actor Staf
    participant UI as Form Pembayaran
    participant Payment as PembayaranController
    participant DB as Database
    Staf->>UI: Pilih siswa, bulan/tahun, jumlah, status
    UI->>Payment: POST /pembayaran
    Payment->>Payment: Validasi siswa, periode, jumlah, status
    Payment->>DB: Simpan record pembayaran
    DB-->>Staf: Redirect ke daftar + notifikasi
```

## Pengembangan berikutnya

Tentukan apakah pembayaran harus berasal dari tagihan kelas/pendaftaran, aturan jumlah dan periode, dukungan cicilan, koreksi, pengembalian dana, bukti, dan audit. Setelah keputusan disetujui, rencanakan migrasi dari record pembayaran yang ada.

## File terkait

- `routes/web.php`
- `app/Http/Controllers/PembayaranController.php`
- `app/Models/Pembayaran.php`
- `database/migrations/2026_11_21_071759_create_pembayarans_table.php`
- `resources/views/pembayaran/`
