<?php
include 'koneksi.php'; // Include database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission
    $title = htmlspecialchars($_POST['title']);
    $subtitle = htmlspecialchars($_POST['subtitle']);
    $img = '';

    // Handle image upload
    if (isset($_FILES['img']) && $_FILES['img']['error'] === 0) {
        // Check file size (max 5 MB)
        $maxFileSize = 5 * 1024 * 1024; // 5 MB in bytes
        if ($_FILES['img']['size'] > $maxFileSize) {
            $errorMessage = "Ukuran file terlalu besar. Maksimum ukuran file adalah 5 MB.";
        } else {
            // Image upload (this part remains unchanged)
            $uploadDir = 'img/';
            $image = $uploadDir . basename($_FILES['img']['name']);
            move_uploaded_file($_FILES['img']['tmp_name'], $image);

            // Insert into database
            $stmt = mysqli_prepare($koneksi, "INSERT INTO home3 (title, subtitle, img) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $title, $subtitle, $image);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            // Redirect to the gallery page after adding
            header("Location: index.php?page=home");
            exit;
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
    <title>Tambah Home | Admin</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Tambah Home</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" name="title" required>
            </div>
            <div class="mb-3">
                <label for="subtitle" class="form-label">Subtitle</label>
                <input type="text" class="form-control" name="subtitle" required>
            </div>
            <div class="mb-3">
                <label for="img" class="form-label">Img</label>
                <input type="file" class="form-control" name="img" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary">Tambah</button>
            <a href="index.php?page=home" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
