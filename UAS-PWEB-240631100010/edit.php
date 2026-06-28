<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    alertAndRedirect('ID tidak valid.', 'daftar.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = sanitize_input($_POST['tanggal'] ?? '');
    $keterangan = sanitize_input($_POST['keterangan'] ?? '');
    $jenis = sanitize_input($_POST['jenis'] ?? '');
    $jumlah = sanitize_input($_POST['jumlah'] ?? '');

    if (!$tanggal || !$keterangan || !$jenis || !$jumlah) {
        alertAndRedirect('Semua kolom wajib diisi.', 'edit.php?id=' . $id);
    }

    if (!in_array($jenis, ['Pemasukan', 'Pengeluaran'])) {
        alertAndRedirect('Jenis transaksi tidak valid.', 'edit.php?id=' . $id);
    }

    $jumlah = (int)$jumlah;
    if ($jumlah <= 0) {
        alertAndRedirect('Jumlah harus lebih dari nol.', 'edit.php?id=' . $id);
    }

    $query = "UPDATE transaksi SET tanggal='{$tanggal}', keterangan='{$keterangan}', jenis='{$jenis}', jumlah={$jumlah} WHERE id={$id}";
    if (mysqli_query($conn, $query)) {
        alertAndRedirect('Data berhasil diperbarui.', 'daftar.php');
    } else {
        alertAndRedirect('Gagal memperbarui data: ' . mysqli_error($conn), 'edit.php?id=' . $id);
    }
}

$result = mysqli_query($conn, "SELECT * FROM transaksi WHERE id={$id}");
$data = mysqli_fetch_assoc($result);
if (!$data) {
    alertAndRedirect('Data tidak ditemukan.', 'daftar.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - Sistem Catatan Keuangan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Edit Data</h1>
            <nav>
                <a href="index.php">Beranda</a>
                <a href="tambah.php">Tambah Data</a>
                <a href="daftar.php">Daftar Data</a>
            </nav>
        </div>
    </header>
    <main class="container">
        <section class="card form-card">
            <h2>Edit Transaksi</h2>
            <form action="" method="post">
                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" value="<?php echo $data['tanggal']; ?>" required>

                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan" value="<?php echo htmlspecialchars($data['keterangan']); ?>" required>

                <label for="jenis">Jenis</label>
                <select id="jenis" name="jenis" required>
                    <option value="">-- Pilih jenis --</option>
                    <option value="Pemasukan" <?php echo $data['jenis'] === 'Pemasukan' ? 'selected' : ''; ?>>Pemasukan</option>
                    <option value="Pengeluaran" <?php echo $data['jenis'] === 'Pengeluaran' ? 'selected' : ''; ?>>Pengeluaran</option>
                </select>

                <label for="jumlah">Jumlah (Rp)</label>
                <input type="number" id="jumlah" name="jumlah" value="<?php echo $data['jumlah']; ?>" required>

                <button type="submit">Perbarui</button>
            </form>
        </section>
    </main>
</body>
</html>
