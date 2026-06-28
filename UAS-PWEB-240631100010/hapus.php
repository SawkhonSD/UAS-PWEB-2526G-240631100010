<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    alertAndRedirect('ID tidak valid.', 'daftar.php');
}

$query = "DELETE FROM transaksi WHERE id={$id}";
if (mysqli_query($conn, $query)) {
    alertAndRedirect('Data berhasil dihapus.', 'daftar.php');
} else {
    alertAndRedirect('Gagal menghapus data: ' . mysqli_error($conn), 'daftar.php');
}
