# Sistem Catatan Keuangan

1. Nama : Moh. Habib Azka Alawi Saekhon D
2. NIM : 240631100010
3. Judul aplikasi : Sistem Catatan Keuangan Aestet1
4. Deskripsi singkat :
   Aplikasi web untuk mencatat transaksi pemasukan dan pengeluaran, menampilkan ringkasan saldo, serta mengelola data dengan fitur tambah, edit, dan hapus.

## Screenshot aplikasi
![Beranda ringkasan keuangan](img/beranda.png)
![Form tambah transaksi](img/tambah.png)
![Daftar transaksi](img/daftar.png)
![Halaman edit transaksi](img/edit.png)

## Struktur database
- Database: `keuangan`
- Tabel: `transaksi`
  - `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `tanggal` DATE NOT NULL
  - `keterangan` VARCHAR(255) NOT NULL
  - `jenis` ENUM('Pemasukan', 'Pengeluaran') NOT NULL
  - `jumlah` INT UNSIGNED NOT NULL

## Cara menjalankan aplikasi
1. Buka XAMPP / Laragon lalu jalankan Apache dan MySQL.
2. Import file `database.sql` ke MySQL.
3. Sesuaikan pengaturan koneksi di file `koneksi.php` jika perlu.
4. Letakkan folder proyek di root server web (misal `htdocs` atau `www`).
5. Akses aplikasi melalui browser ke `http://localhost/<nama-folder>`.
