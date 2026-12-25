# Panduan Agent Project Bimbel Nazwa

## Wajib sebelum mulai bekerja

1. Baca `docs/blueprint.md` sebelum mengubah kode, database, alur bisnis, atau dokumentasi project.
2. Baca dokumen modul terkait di `docs/modules/` sebelum mengubah modul tersebut.
3. Periksa implementasi aktual; dokumentasi dan label fitur bisa tertinggal dari kode.
4. Bedakan dengan jelas fitur yang sudah berjalan dari rancangan atau rekomendasi. Jangan menulis fitur rencana seolah-olah sudah tersedia.

## Wajib setelah pekerjaan modul

1. Setiap pekerjaan yang menambah atau mengubah modul harus membuat atau memperbarui `docs/modules/{nama-module}.md`, termasuk modul yang kodenya sudah dibuat tetapi dokumentasinya belum ada atau tidak sesuai.
2. Dokumen modul harus berisi manual penggunaan yang sesuai dengan implementasi (atau label rancangan jika belum dibuat), alur bisnis, aturan penting, serta diagram UML yang relevan dalam sintaks Mermaid.
3. Perbarui `docs/blueprint.md` bila pekerjaan mengubah workflow lintas modul, milestone, arsitektur, status implementasi, atau aturan bisnis utama.
4. Tambahkan tautan dokumen modul baru ke bagian indeks dokumen modul di blueprint.
5. Jangan mengarang keputusan bisnis yang belum disetujui. Catat sebagai pertanyaan terbuka atau asumsi.

## Panduan perubahan

- Ikuti pola Laravel dan struktur project yang ada.
- Jangan mengubah data atau migrasi hanya untuk menyamakan dokumentasi; dokumentasikan kondisi aktual terlebih dahulu.
- Verifikasi kode dan dokumentasi setelah perubahan, lalu laporkan tes yang dijalankan atau alasan tes tidak diperlukan.
