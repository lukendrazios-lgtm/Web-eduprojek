# EduProjex

EduProjex adalah aplikasi dashboard portal portofolio mahasiswa berbasis PHP dan MySQL. Aplikasi menyediakan sistem login, CRUD proyek, unggah lampiran, tanda tangan digital canvas, serta ekspor data ke CSV/JSON/PDF.

## Fitur Utama

- Sistem login sederhana dengan akun default dmin / dmin123
- Dashboard responsif menggunakan Tailwind CSS
- CRUD data proyek mahasiswa (tambah, ubah, hapus)
- Unggah lampiran multi-file (uploads/)
- Simpan tanda tangan digital dari canvas ke database
- Pencarian tabel, konversi mata uang (IDR / USD / EUR)
- Ekspor data ke CSV, JSON, dan PDF

## Struktur Proyek

- index.php - Tampilan utama aplikasi dan logika front-end
- proses.php - Backend controller untuk login, CRUD, upload, dan tanda tangan
- koneksi.php - Konfigurasi koneksi database MySQL
- database.sql - Contoh skema database
- uploads/ - Folder untuk menyimpan file lampiran yang diunggah

## Persyaratan

- PHP 7.x / 8.x dengan mysqli
- MySQL / MariaDB
- Web server lokal (Laragon, XAMPP, WampServer, dsb.)
- Koneksi internet untuk CDN Tailwind, FontAwesome, dan jsPDF

## Instalasi

1. Salin seluruh folder proyek ke root web server Anda, misalnya C:\laragon\www\ZiosProjex.
2. Pastikan folder uploads/ ada dan dapat ditulis oleh server web.
3. Sesuaikan konfigurasi database di koneksi.php:
   - host
   - user
   - pass
   - db
4. Buat database MySQL dan import skema dari database.sql.

> Catatan: database.sql berisi schema contoh dengan tabel proyek dan lampiran. Aplikasi saat ini menggunakan tabel proyek_zios_2440511002 dan lampiran_zios_2440511002. Jika Anda mengimpor database.sql, sesuaikan nama tabel di proses.php atau ubah SQL menjadi nama tabel tersebut.

## Penggunaan

1. Buka browser ke http://localhost/ZiosProjex/ (atau path server Anda).
2. Masuk dengan:
   - Username: dmin
   - Password: dmin123
3. Tambahkan proyek baru melalui tombol Proyek Baru.
4. Unggah lampiran pendukung dan simpan.
5. Gunakan modal tanda tangan untuk menyelesaikan validasi proyek.
6. Ekspor data menggunakan menu Ekspor.

## Penyesuaian

- Jika Anda ingin mengganti nama tabel atau database, ubah koneksi.php dan sesuaikan query di proses.php.
- Untuk menambah jenis lampiran, sesuaikan atribut ccept di field upload pada index.php.
- Untuk mengubah tarif konversi, ubah object exchangeRates di dalam index.php.

## Troubleshooting

- Jika terjadi error database, periksa koneksi.php dan pastikan MySQL berjalan.
- Jika file tidak bisa diunggah, pastikan folder uploads/ memiliki izin tulis.
- Jika login tidak berhasil, periksa bahwa session_start() berjalan di index.php dan proses.php.

## Lisensi

Proyek ini dibuat untuk tugas praktikum dan tidak memiliki lisensi khusus.
