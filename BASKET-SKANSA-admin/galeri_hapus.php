<?php
// Menghubungkan ke database
include 'koneksi.php';

// Cek apakah ada ID yang diterima melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk mengambil data berdasarkan ID
    $sql = mysqli_query($koneksi, "SELECT * FROM galeri WHERE id = '$id'");
    $data = mysqli_fetch_array($sql);

    // Jika data tidak ditemukan, tampilkan pesan error
    if (!$data) {
        echo "Data tidak ditemukan!";
        exit;
    }

    // Hapus gambar dari folder Up_galeri jika ada
    $imgPath = $data['img'];
    if ($imgPath && file_exists($imgPath) && $imgPath != 'Up_galeri/default.jpg') {
        unlink($imgPath); // Menghapus file gambar
    }

    // Query untuk menghapus data dari database
    $deleteQuery = "DELETE FROM galeri WHERE id = '$id'";

    if (mysqli_query($koneksi, $deleteQuery)) {
        // Jika berhasil menghapus data, alihkan ke halaman galeri
        echo "<script>alert('Data berhasil dihapus!'); window.location.href = 'index.php?page=galeri';</script>";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    echo "ID tidak ditemukan!";
    exit;
}
?>
