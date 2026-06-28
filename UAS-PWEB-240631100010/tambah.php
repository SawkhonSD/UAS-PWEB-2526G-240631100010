<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = sanitize_input($_POST['tanggal'] ?? '');
    $keterangan = sanitize_input($_POST['keterangan'] ?? '');
    $jenis = sanitize_input($_POST['jenis'] ?? '');
    $jumlah = sanitize_input($_POST['jumlah'] ?? '');

    if (!$tanggal || !$keterangan || !$jenis || !$jumlah) {
        alertAndRedirect('Semua kolom wajib diisi.', 'tambah.php');
    }

    if (!in_array($jenis, ['Pemasukan', 'Pengeluaran'])) {
        alertAndRedirect('Jenis transaksi tidak valid.', 'tambah.php');
    }

    $jumlah = (int)$jumlah;
    if ($jumlah <= 0) {
        alertAndRedirect('Jumlah harus lebih dari nol.', 'tambah.php');
    }

    $query = "INSERT INTO transaksi (tanggal, keterangan, jenis, jumlah) VALUES ('{$tanggal}', '{$keterangan}', '{$jenis}', {$jumlah})";
    if (mysqli_query($conn, $query)) {
        alertAndRedirect('Data berhasil ditambahkan.', 'daftar.php');
    } else {
        alertAndRedirect('Gagal menambahkan data: ' . mysqli_error($conn), 'tambah.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data - Sistem Catatan Keuangan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Tambah Data</h1>
            <nav>
                <a href="index.php">Beranda</a>
                <a href="tambah.php">Tambah Data</a>
                <a href="daftar.php">Daftar Data</a>
            </nav>
        </div>
    </header>
    <main class="container">
        <section class="card form-card">
            <h2>Form Tambah Transaksi</h2>
            <form action="" method="post">
                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" required>

                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan" placeholder="Contoh: Gaji bulanan" required>

                <label for="jenis">Jenis</label>
                <select id="jenis" name="jenis" required>
                    <option value="">-- Pilih jenis --</option>
                    <option value="Pemasukan">Pemasukan</option>
                    <option value="Pengeluaran">Pengeluaran</option>
                </select>

                <label for="jumlah">Jumlah (Rp)</label>
                <input type="number" id="jumlah" name="jumlah" placeholder="100000" required>

                <button type="submit">Simpan</button>
            </form>
        </section>
    </main>
</body>
</html>
