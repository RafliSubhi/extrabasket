<?php
// Menghubungkan ke database
include 'koneksi.php';

// Mengambil NIS dari URL
if (isset($_GET['id'])) {
    $nis = $_GET['id'];

    // Query untuk menghapus data anggota berdasarkan NIS
    $deleteQuery = "DELETE FROM anggota_perempuan WHERE nis='$nis'";

    if (mysqli_query($koneksi, $deleteQuery)) {
        echo "<script>alert('Data anggota berhasil dihapus!'); window.location.href='index.php?page=anggotaperempuan';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($koneksi) . "'); window.location.href='index.php?page=anggotaperempuan';</script>";
    }
} else {
    echo "<script>alert('NIS tidak ditemukan!'); window.location.href='index.php?page=anggotaperempuan';</script>";
    exit;
}
?>
