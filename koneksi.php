<?php
// ==========================================================
// KONEKSI DATABASE SEDERHANA
// File: koneksi.php
// Menghubungkan aplikasi web RIMBA ke database MySQL (XAMPP)
// ==========================================================

$host = "localhost";
$user = "root";
$pass = "";
$db   = "rimba_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
