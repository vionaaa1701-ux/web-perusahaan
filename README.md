# web-perusahaan

Aplikasi web manajemen pesan kontak perusahaan berbasis PHP & MySQL dengan autentikasi login, pengelolaan pesan, pengaturan profil, ekspor data (Excel/PDF), dan backup database.

## Struktur Folder Utama
- `index.php` — Halaman utama / dashboard pengelolaan pesan kontak
- `login.php` & `logout.php` — Autentikasi masuk dan keluar pengguna
- `profil.php` & `upload_profil/` — Pengelolaan profil dan foto profil
- `api/` — Endpoint API aplikasi
- `config/` — Konfigurasi koneksi database dan aplikasi
- `includes/` — Komponen/helper pendukung halaman
- `assets/` — Aset tampilan (CSS, JS, gambar)
- `database/db_perusahaan.sql` — File backup database SQL

## Alur Penggunaan Aplikasi
1. Pastikan layanan **Apache** dan **MySQL** sudah aktif di **XAMPP Control Panel**.
2. Buat database `db_perusahaan` (jika belum ada) dan import file `database/db_perusahaan.sql`.
3. Buka browser dan akses `http://localhost/web-perusahaan`.
4. Masuk melalui halaman `login.php` menggunakan akun yang terdaftar.
5. Kelola pesan masuk pada `index.php`, perbarui data/foto akun pada `profil.php`, dan gunakan fitur ekspor data (Excel/PDF) sesuai kebutuhan.
6. Klik `logout.php` setelah selesai menggunakan aplikasi.

## Manajemen Database (Backup & Restore)

### Backup Database (`mysqldump`)
Jalankan perintah berikut dari Command Prompt:

```cmd
C:\xampp\mysql\bin\mysqldump.exe -u root -p db_perusahaan > database\db_perusahaan.sql