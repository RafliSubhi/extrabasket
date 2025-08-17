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
?>
<?php
include 'koneksi.php'; // Include database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission
    $h6 = htmlspecialchars($_POST['h6']);
    $h4 = htmlspecialchars($_POST['h4']);
    $img = ''; // Placeholder for image path

    // Handle image upload
    if (isset($_FILES['img']) && $_FILES['img']['error'] === 0) {
        // Check file size (max 5 MB)
        $maxFileSize = 5 * 1024 * 1024; // 5 MB in bytes
        if ($_FILES['img']['size'] > $maxFileSize) {
            $errorMessage = "Ukuran file terlalu besar. Maksimum ukuran file adalah 5 MB.";
        } else {
            // Image upload to 'Up_galeri/' folder
            $uploadDir = 'Up_galeri/';
            $image = $uploadDir . basename($_FILES['img']['name']);

            // Move the uploaded file to 'Up_galeri/' folder
            if (move_uploaded_file($_FILES['img']['tmp_name'], $image)) {

                // Insert the data into the galeri table
                $stmt = mysqli_prepare($koneksi, "INSERT INTO galeri (h6, h4, img) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sss", $h6, $h4, $image);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                // Redirect to the gallery page after adding
                header("Location: index.php?page=galeri");
                exit;
            } else {
                $errorMessage = "Terjadi kesalahan saat mengunggah file.";
            }
        }
    } else {
        $errorMessage = "Tidak ada file yang diunggah atau terjadi kesalahan saat pengunggahan.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Galeri | Admin</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Tambah Galeri</h2>

        <!-- Display error message if any -->
        <?php if (isset($errorMessage)) : ?>
            <div class="alert alert-danger">
                <?= $errorMessage; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="h6" class="form-label">Tgl</label>
                <input type="date" class="form-control" name="h6" required>
            </div>
            <div class="mb-3">
                <label for="h4" class="form-label">Judul</label>
                <input type="text" class="form-control" name="h4" required>
            </div>
            <div class="mb-3">
                <label for="img" class="form-label">Img</label>
                <input type="file" class="form-control" name="img" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary">Tambah</button>
            <a href="index.php?page=galeri" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
