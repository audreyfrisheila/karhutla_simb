<?php
// ==========================================================
// PROSES PENYIMPANAN LAPORAN MASYARAKAT
// File: proses_laporan.php
// Memproses data input formulir dari halaman laporan.php
// ==========================================================

include 'koneksi.php';

// Pastikan data dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = isset($_POST['nama']) ? mysqli_real_escape_string($koneksi, trim($_POST['nama'])) : '';
    $lokasi    = isset($_POST['lokasi']) ? mysqli_real_escape_string($koneksi, trim($_POST['lokasi'])) : '';
    $deskripsi = isset($_POST['deskripsi']) ? mysqli_real_escape_string($koneksi, trim($_POST['deskripsi'])) : '';
    $tanggal   = isset($_POST['tanggal']) && !empty($_POST['tanggal']) 
                    ? mysqli_real_escape_string($koneksi, trim($_POST['tanggal'])) 
                    : date('Y-m-d');

    // Validasi sederhana: pastikan field utama tidak kosong
    if (!empty($nama) && !empty($lokasi) && !empty($deskripsi)) {
        $status = "Menunggu"; // Status default laporan baru

        $query = "INSERT INTO laporan (nama, lokasi, deskripsi, tanggal, status) 
                  VALUES ('$nama', '$lokasi', '$deskripsi', '$tanggal', '$status')";

        if (mysqli_query($koneksi, $query)) {
            // Ambil ID laporan yang baru saja dibuat
            $id_laporan = mysqli_insert_id($koneksi);
            header("Location: laporan.php?pesan=sukses&id=" . $id_laporan . "#hasil-laporan");
            exit;
        } else {
            // Jika terjadi kesalahan saat eksekusi query
            header("Location: laporan.php?pesan=gagal#form-laporan");
            exit;
        }
    } else {
        // Jika ada input wajib yang kosong
        header("Location: laporan.php?pesan=kosong#form-laporan");
        exit;
    }
} else {
    // Jika diakses langsung tanpa POST, arahkan kembali ke formulir
    header("Location: laporan.php");
    exit;
}
?>
