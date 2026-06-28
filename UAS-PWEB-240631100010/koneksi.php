<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'keuangan';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}

function sanitize_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function alertAndRedirect($message, $location) {
    echo "<script>alert('" . addslashes($message) . "'); window.location.href='" . $location . "';</script>";
    exit;
}
