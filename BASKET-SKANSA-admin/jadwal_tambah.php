<?php
session_start();

// Cek apakah pengguna sudah login, jika belum arahkan ke login.php
if (!isset($_SESSION['notelp'])) {
    header('Location: login.php');  // Arahkan ke login.php jika belum login
    exit();
}

// Ambil data pengguna dari session
$role = $_SESSION['role'] ?? null;  // Menentukan role (admin/pemegang)
$notelp = $_SESSION['notelp'];  // Menyimpan no. telepon pengguna yang login

include 'koneksi.php'; // Include database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission
    $tempat = htmlspecialchars($_POST['tempat']);
    $lokasi = htmlspecialchars($_POST['lokasi']);
    $hari = htmlspecialchars($_POST['hari']);
    $waktu = htmlspecialchars($_POST['waktu']);
    $img = ''; // Placeholder for image path

    // Handle image upload
    if (isset($_FILES['img']) && $_FILES['img']['error'] === 0) {
        // Check file size (max 5 MB)
        $maxFileSize = 5 * 1024 * 1024; // 5 MB in bytes
        if ($_FILES['img']['size'] > $maxFileSize) {
            $errorMessage = "Ukuran file terlalu besar. Maksimum ukuran file adalah 5 MB.";
        } else {
            // Image upload to 'Up_jadwal/' folder
            $uploadDir = 'Up_jadwal/';
            $imageName = time() . '_' . basename($_FILES['img']['name']); // Generate unique name
            $imagePath = $uploadDir . $imageName;

            // Move the uploaded file to 'Up_jadwal/' folder
            if (move_uploaded_file($_FILES['img']['tmp_name'], $imagePath)) {
                // Prepare SQL query to insert data into the jadwal table
                $stmt = mysqli_prepare($koneksi, "INSERT INTO jadwal (tempat, lokasi, hari, waktu, img) VALUES (?, ?, ?, ?, ?)");

                // Check if the statement preparation is successful
                if ($stmt === false) {
                    $errorMessage = "Gagal menyiapkan query: " . mysqli_error($koneksi);
                } else {
                    // Bind parameters to the prepared statement
                    mysqli_stmt_bind_param($stmt, "sssss", $tempat, $lokasi, $hari, $waktu, $imagePath);

                    // Execute the prepared statement
                    if (mysqli_stmt_execute($stmt)) {
                        // Redirect to jadwal page after adding
                        header("Location: index.php?page=jadwal");
                        exit;
                    } else {
                        $errorMessage = "Gagal menambahkan data ke database: " . mysqli_stmt_error($stmt);
                    }

                    // Close statement after execution
                    mysqli_stmt_close($stmt);
                }
            } else {
                $errorMessage = "Terjadi kesalahan saat mengunggah file.";
            }
        }
    } else {
        if ($_FILES['img']['error'] != 0) {
            $errorMessage = "Terjadi kesalahan saat mengunggah gambar. Error: " . $_FILES['img']['error'];
        } else {
            $errorMessage = "Tidak ada file yang diunggah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal | Admin</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Tambah Jadwal</h2>

        <!-- Display error message if any -->
        <?php if (isset($errorMessage)) : ?>
            <div class="alert alert-danger">
                <?= $errorMessage; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="tempat" class="form-label">Tempat</label>
                <input type="text" class="form-control" name="tempat" required>
            </div>
            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi</label>
                <input type="text" class="form-control" name="lokasi" required>
            </div>
            <div class="mb-3">
                <label for="hari" class="form-label">Hari</label>
                <select class="form-select" name="hari" id="hari" required>
                    <option value="">Pilih Hari</option>
                    <option value="senin">Senin</option>
                    <option value="selasa">Selasa</option>
                    <option value="rabu">Rabu</option>
                    <option value="kamis">Kamis</option>
                    <option value="jum'at">Jum'at</option>
                    <option value="sabtu">Sabtu</option>
                    <option value="minggu">Minggu</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="waktu" class="form-label">Waktu</label>
                <input type="time" class="form-control" name="waktu" required>
            </div>
            <div class="mb-3">
                <label for="img" class="form-label">Img</label>
                <input type="file" class="form-control" name="img" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary">Tambah</button>
            <a href="index.php?page=jadwal" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
