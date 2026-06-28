CREATE DATABASE IF NOT EXISTS keuangan;
USE keuangan;

CREATE TABLE IF NOT EXISTS transaksi (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    keterangan VARCHAR(255) NOT NULL,
    jenis ENUM('Pemasukan', 'Pengeluaran') NOT NULL,
    jumlah INT UNSIGNED NOT NULL
);

INSERT INTO transaksi (tanggal, keterangan, jenis, jumlah) VALUES
('2026-06-01', 'Gaji bulan Juni', 'Pemasukan', 5000000),
('2026-06-05', 'Belanja bulanan', 'Pengeluaran', 1200000),
('2026-06-10', 'Bayar listrik', 'Pengeluaran', 450000),
('2026-06-15', 'Uang jajan', 'Pengeluaran', 250000),
('2026-06-20', 'Pendapatan tambahan', 'Pemasukan', 750000);
