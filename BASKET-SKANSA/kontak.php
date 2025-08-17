<?php
// Koneksi ke database
include('koneksi.php');

// Cek apakah sudah ada pesan terkirim dan apakah sudah 30 detik berlalu
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    session_start();
    if (isset($_SESSION['last_sent']) && (time() - $_SESSION['last_sent']) < 30) {
        // Jika belum 30 detik, beri peringatan
        $_SESSION['error_message'] = "Tunggu 30 detik sebelum mengirim pesan lagi.";
        header("Location: index.php?page=kontak");
            exit();
    } else {
        // Validasi input
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

        // Menyimpan pesan ke database dengan tanggal otomatis
        $query = "INSERT INTO pesan (nama, email, pesan, tanggal) VALUES ('$nama', '$email', '$pesan', NOW())";
        if (mysqli_query($koneksi, $query)) {
            // Set sesi waktu pengiriman pesan
            $_SESSION['last_sent'] = time();
            // Redirect ke halaman index?page=kontak setelah sukses
            header("Location: index.php?page=kontak&success=true");
            exit();
        } else {
            // Tampilkan pesan error
            $error_message = "Terjadi kesalahan, pesan tidak dapat dikirim.";
            header("Location: index.php?page=kontak");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Rubik&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- LOCAL CSS -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/index.css" rel="stylesheet">
    <style>
        .tabel {
            padding-bottom: 35px;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <div class="mb-5 text-center">
            <h3 class="text-primary text-uppercase">Kontak kami</h3>
        </div>

        <?php
        if (isset($_GET['success']) && $_GET['success'] == 'true') {
            echo '<div class="alert alert-success" role="alert">Pesan Anda berhasil dikirim! Tunggu balasan lewat email anda</div>';
        }

        if (isset($error_message)) {
            echo '<div class="alert alert-danger" role="alert">' . $error_message . '</div>';
        }
        ?>

        <!-- Form Kontak -->
        <form action="kontak.php" method="POST" class="tabel">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Anda</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Anda</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="pesan" class="form-label">Pesan Anda</label>
                <textarea class="form-control" id="pesan" name="pesan" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
