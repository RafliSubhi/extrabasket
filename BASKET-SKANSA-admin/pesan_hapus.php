<?php
// Menyertakan file koneksi
include('koneksi.php');

// Cek apakah ada ID yang diberikan di URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);  // Pastikan ID yang diterima adalah integer
    
    // Query untuk menghapus pesan berdasarkan ID
    $sql = "DELETE FROM pesan WHERE id = ?";
    
    if ($stmt = $koneksi->prepare($sql)) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            // Jika berhasil, alihkan kembali ke halaman index.php
            header("Location: index.php?page=pesan");
            exit();
        } else {
            echo "Gagal menghapus data.";
        }
    } else {
        echo "Gagal mempersiapkan query.";
    }
}

// Tutup koneksi
$conn->close();
?>
