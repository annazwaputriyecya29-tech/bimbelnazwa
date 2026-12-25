# Modul Data Siswa

## Status

**Tersedia.** Mendukung daftar, tambah, ubah, hapus, pencarian, dan pagination profil siswa. Belum ada halaman detail, status aktif/nonaktif, atau relasi kelas.

## Manual penggunaan

### Melihat daftar

1. Buka **Data Siswa** atau route `/siswa`.
2. Daftar menampilkan data terbaru lebih dahulu, 10 siswa per halaman.
3. Isi kolom pencarian untuk mencari berdasarkan nama siswa, nama orang tua, kelas, atau nomor HP. Tekan **Cari**; tekan **Reset** untuk menghapus filter.
4. Navigasi halaman mempertahankan kata pencarian.
5. Kolom aksi menyediakan tombol **Edit** dan **Hapus**. Jika data atau hasil pencarian kosong, halaman menampilkan pesan yang sesuai.

### Menambah siswa

1. Tekan **Tambah Siswa** pada `/siswa`.
2. Isi nama siswa, nama orang tua, jenis kelamin, umur, kelas, nomor HP, dan alamat.
3. Tekan **Simpan Data**.
4. Jika data valid, aplikasi kembali ke daftar dan menampilkan notifikasi berhasil. Jika tidak, koreksi field yang menampilkan pesan validasi.

### Mengubah siswa

1. Tekan **Edit** pada baris siswa yang dimaksud.
2. Perbarui form, lalu tekan **Simpan Data**.
3. Aplikasi memvalidasi dan menyimpan perubahan, kemudian kembali ke daftar.

### Menghapus siswa

1. Tekan **Hapus** pada baris yang dimaksud.
2. Konfirmasi dialog browser.
3. Jika dikonfirmasi, data dihapus permanen (hard delete) dan daftar menampilkan notifikasi.

## Aturan yang berlaku

- Semua field profil wajib diisi; umur harus bilangan bulat minimal 1.
- Panjang nama dan nama orang tua maksimal 255 karakter; nomor HP maksimal 20 karakter.
- Pilihan jenis kelamin Laki-laki/Perempuan dan tingkat TK/SD kelas 1–6 dibatasi kembali di server saat membuat maupun mengubah data.
- Panjang pencarian maksimal 255 karakter.
- Nama dan nomor orang tua disimpan pada record siswa. Ada pula tabel profil `orang_tuas`, tetapi belum memiliki relasi/sinkronisasi dengan data siswa.
- Route detail `show` tidak aktif.
- Seeder `SiswaSeeder` membuat 10 record contoh hanya jika tabel siswa masih kosong; model dan migrasi siswa yang sudah ada tetap digunakan.

## Alur bisnis

Staf mengumpulkan data → mengisi formulir → aplikasi memvalidasi → data disimpan di `siswas` → profil muncul dalam daftar. Daftar dapat dicari dan dibagi menjadi halaman. Perubahan data mengulangi proses validasi; penghapusan saat ini langsung dan tidak dapat dipulihkan dari aplikasi.

## UML

```mermaid
classDiagram
    class Siswa {
      +id
      +nama_siswa
      +nama_orang_tua
      +jenis_kelamin
      +umur
      +kelas
      +no_hp
      +alamat
      +created_at
      +updated_at
    }
    class SiswaController {
      +index()
      +create()
      +store(request)
      +edit(siswa)
      +update(request, siswa)
      +destroy(siswa)
    }
    SiswaController ..> Siswa : CRUD
```

```mermaid
sequenceDiagram
    actor Staf
    participant Form as Blade Form
    participant Controller as SiswaController
    participant Model as Siswa / Eloquent
    participant DB as Tabel siswas
    Staf->>Form: Isi data dan submit
    Form->>Controller: POST /siswa
    Controller->>Controller: Validasi request
    alt Data valid
        Controller->>Model: create(data)
        Model->>DB: INSERT
        Controller-->>Staf: Redirect daftar + notifikasi
    else Data tidak valid
        Controller-->>Staf: Kembali ke form + error
    end
```

## File terkait

- `routes/web.php`
- `app/Http/Controllers/SiswaController.php`
- `app/Models/Siswa.php`
- `database/migrations/2026_11_20_135239_create_siswas_table.php`
- `database/factories/SiswaFactory.php`
- `database/seeders/SiswaSeeder.php`
- `database/seeders/DatabaseSeeder.php`
- `resources/views/siswa/`

## Pengembangan berikutnya

Validasi pilihan, pagination, dan pencarian sudah tersedia. Keputusan status siswa, label nomor HP, dan kebijakan pemulihan/penghapusan masih perlu ditetapkan sebelum mengubah skema.
