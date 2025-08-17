<?php
// Menghubungkan ke database
include 'koneksi.php';

// Mengambil NIS dari URL
if (isset($_GET['id'])) {
    $nis = $_GET['id'];

    // Query untuk menghapus data pendaftar berdasarkan NIS
    $deleteQuery = "DELETE FROM pendaftaran_perempuan WHERE nis='$nis'";

    if (mysqli_query($koneksi, $deleteQuery)) {
        echo "<script>alert('Data pendaftar berhasil dihapus!'); window.location.href='index.php?page=pendaftaranperempuan';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($koneksi) . "'); window.location.href='index.php?page=pendaftaranperempuan';</script>";
    }
} else {
    echo "<script>alert('NIS tidak ditemukan!'); window.location.href='index.php?page=pendaftaranperempuan';</script>";
    exit;
}
?>
