<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT SUM(CASE WHEN jenis = 'Pemasukan' THEN jumlah ELSE 0 END) AS total_masuk, SUM(CASE WHEN jenis = 'Pengeluaran' THEN jumlah ELSE 0 END) AS total_keluar FROM transaksi");
$summary = mysqli_fetch_assoc($result);
$total_masuk = $summary['total_masuk'] ?: 0;
$total_keluar = $summary['total_keluar'] ?: 0;
$saldo = $total_masuk - $total_keluar;
$recent = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY tanggal DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Sistem Catatan Keuangan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Sistem Catatan Keuangan</h1>
            <nav>
                <a href="index.php">Beranda</a>
                <a href="tambah.php">Tambah Data</a>
                <a href="daftar.php">Daftar Data</a>
            </nav>
        </div>
    </header>
    <main class="container">
        <section class="card summary">
            <h2>Ringkasan Keuangan</h2>
            <div class="grid-3">
                <div class="box incoming">
                    <h3>Pemasukan</h3>
                    <p>Rp <?php echo number_format($total_masuk, 0, ',', '.'); ?></p>
                </div>
                <div class="box outgoing">
                    <h3>Pengeluaran</h3>
                    <p>Rp <?php echo number_format($total_keluar, 0, ',', '.'); ?></p>
                </div>
                <div class="box balance">
                    <h3>Saldo</h3>
                    <p>Rp <?php echo number_format($saldo, 0, ',', '.'); ?></p>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>Catatan Terbaru</h2>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($recent)): ?>
                    <tr>
                        <td><?php echo date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                        <td><?php echo htmlspecialchars($row['keterangan']); ?></td>
                        <td><?php echo $row['jenis']; ?></td>
                        <td>Rp <?php echo number_format($row['jumlah'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <p class="note">Gunakan menu Tambah Data untuk mencatat transaksi baru.</p>
        </section>
    </main>
</body>
</html>
