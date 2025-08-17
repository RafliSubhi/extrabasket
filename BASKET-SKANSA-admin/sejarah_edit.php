<?php
session_start();

// Cek apakah pengguna sudah login, jika belum arahkan ke login.php
if (!isset($_SESSION['notelp'])) {
    header('Location: login.php');  // Arahkan ke login.php jika belum login
    exit();
}

// Menghubungkan ke database
include 'koneksi.php';

// Cek apakah ada ID yang diterima melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk mengambil data berdasarkan ID
    $sql = mysqli_query($koneksi, "SELECT * FROM sejarah WHERE id = '$id'");
    $data = mysqli_fetch_array($sql);

    // Jika data tidak ditemukan, redirect ke halaman utama atau tampilkan pesan error
    if (!$data) {
        echo "Data tidak ditemukan!";
        exit;
    }

    // Proses jika form disubmit
    if (isset($_POST['submit'])) {
        // Ambil nilai input dari form
        $text = mysqli_real_escape_string($koneksi, $_POST['text']);

        // Query untuk update data text saja
        $updateQuery = "UPDATE sejarah SET text = '$text' WHERE id = '$id'";

        if (mysqli_query($koneksi, $updateQuery)) {
            echo "<script>alert('Data berhasil diperbarui!'); window.location.href = 'index.php?page=profil';</script>";
        } else {
            echo "Gagal memperbarui data: " . mysqli_error($koneksi);
        }
    }
} else {
    echo "ID tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sejarah | Admin</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Data Sejarah</h2>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="text" class="form-label">Text</label>
                <textarea class="form-control" id="text" name="text" rows="4" required><?php echo htmlspecialchars($data['text']); ?></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-success">Update</button>
            <a href="index.php?page=profil" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
