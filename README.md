# SISTEM INFORMASI KENDARAAN BERMOTOR (SAMSAT)

Aplikasi **PHP Native + MySQL** dengan antarmuka Bootstrap 5. Nama database yang digunakan adalah `samsat_db`.

## 1. Isi aplikasi
- Login dan pembagian role admin, petugas, dan masyarakat.
- Dashboard statistik dan grafik.
- CRUD data wajib pajak, kendaraan, jenis kendaraan, penetapan pajak, petugas loket, dan pembayaran.
- Portal masyarakat untuk melihat kendaraan dan status pajak.
- Laporan pembayaran, cetak halaman, dan ekspor CSV.
- Pengaturan profil dan ubah kata sandi.

## 2. Menjalankan secara lokal dengan XAMPP
1. Ekstrak folder `samsat` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Impor file `database/db_samsat.sql` ke phpMyAdmin. File tersebut membuat/menggunakan database `samsat_db`.
5. Pastikan konfigurasi lokal pada `config/database.php` memakai default `localhost`, database `samsat_db`, user `root`, dan password kosong (ubah jika MySQL kamu memakai password).
6. Buka `http://localhost/samsat/install.php` satu kali untuk membuat tabel `users` dan akun demo.
7. Login melalui `http://localhost/samsat/`.
8. Setelah akun berhasil dibuat, hapus atau ubah nama `install.php` demi keamanan.

## 3. Akun demo lokal
- Admin: `admin` / `admin123`
- Petugas: `rina01` / `rina123`
- Masyarakat: `vina` / `vina123`

Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.

## 4. Deployment ke Vercel
Proyek ini sudah dilengkapi `Dockerfile.vercel` berbasis PHP 8.3 + Apache + ekstensi `pdo_mysql`, serta `vercel.json` dengan preset container.

**Penting:** database MySQL di XAMPP pada laptop tidak dapat diakses oleh website publik di Vercel. Siapkan layanan MySQL online terlebih dahulu, lalu impor struktur dan data dari `database/db_samsat.sql` ke database online tersebut. Pastikan layanan database mengizinkan koneksi dari aplikasi Vercel dan memenuhi kebutuhan SSL jika diwajibkan oleh penyedia database.

Langkah deployment:
1. Buat database MySQL online dengan nama `samsat_db` (atau gunakan nama database yang diberikan penyedia dan sesuaikan `DB_NAME`).
2. Impor `database/db_samsat.sql` ke database online. Jika panel penyedia tidak mengizinkan `CREATE DATABASE`, hapus baris `CREATE DATABASE` dan `USE` dari file SQL sebelum impor; pilih database target terlebih dahulu.
3. Unggah seluruh isi folder proyek ini ke repository GitHub.
4. Di Vercel, pilih **Add New → Project**, lalu impor repository GitHub tersebut.
5. Pastikan proyek memakai Container framework. `vercel.json` sudah mengaturnya.
6. Pada **Project → Settings → Environment Variables**, tambahkan:
   - `DB_HOST` = hostname MySQL online
   - `DB_PORT` = port MySQL (biasanya `3306`)
   - `DB_NAME` = `samsat_db`
   - `DB_USER` = username database
   - `DB_PASS` = password database
7. Simpan variabel untuk Production (dan Preview bila diperlukan), lalu deploy ulang.
8. Setelah deployment berhasil, buka domain Vercel dan akses `/install.php` satu kali untuk membuat tabel `users` dan akun demo. Setelah berhasil, segera hapus `install.php` dari repository dan deploy ulang.
9. Uji login, dashboard, tambah/edit/hapus data, serta laporan menggunakan domain Vercel.

Vercel menjalankan PHP melalui container Docker pada konfigurasi ini. Data permanen harus disimpan di layanan database eksternal, bukan di filesystem container.

## 5. Relasi utama database
- `wajib_pajak` (1) — (N) `kendaraan_bermotor`
- `jenis_kendaraan` (1) — (N) `kendaraan_bermotor`
- `kendaraan_bermotor` (1) — (N) `penetapan_pajak`
- `penetapan_pajak` (1) — (N) `detail_penetapan`
- `jenis_pajak` (1) — (N) `detail_penetapan`
- `tarif_pajak` (1) — (N) `detail_penetapan`
- `penetapan_pajak` (1) — (N) `denda`
- `penetapan_pajak` (1) — (N) `pembayaran`
- `petugas_loket` (1) — (N) `pembayaran`
- `users` terhubung opsional ke `wajib_pajak` atau `petugas_loket`.

## 6. Catatan
Database sumber tidak memiliki beberapa atribut kendaraan tambahan (misalnya merek, tipe, warna, dan masa berlaku STNK), sehingga aplikasi tidak mengarang kolom tersebut. Ekspor laporan tersedia dalam CSV yang dapat dibuka dengan Excel. Ekspor PDF memerlukan library tambahan.

Data SQL contoh adalah data dummy. Jangan gunakan data identitas asli pada demo publik. Untuk penggunaan nyata, tambahkan CSRF token, pembatasan percobaan login, audit log, HTTPS, dan kebijakan privasi.
