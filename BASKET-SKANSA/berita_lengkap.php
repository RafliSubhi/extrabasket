<?php
// Menghubungkan ke database
include 'koneksi.php';

// Cek jika ada ID yang diterima melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk mengambil data berita berdasarkan ID
    $sql = mysqli_query($koneksi, "SELECT * FROM news WHERE id = '$id'");
    $data = mysqli_fetch_array($sql);

    // Jika data tidak ditemukan, tampilkan pesan error
    if (!$data) {
        echo "Berita tidak ditemukan!";
        exit;
    }
} else {
    echo "ID berita tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Lengkap | <?php echo htmlspecialchars($data['judul']); ?></title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        /* Mengatur latar belakang dan warna teks secara keseluruhan */
        body {
            background-color: #111; /* Latar belakang gelap */
            color: white; /* Teks putih untuk kontras */
            font-family: 'Arial', sans-serif;
        }

        /* Menyesuaikan tampilan gambar card */
        .card-img-top {
            width: 100%;
            height: 50vh;
            object-fit: cover;
            object-position: center;
        }

        /* Menambahkan sentuhan oranye pada bagian judul */
        .card-title {
            color: black; /* Warna oranye */
        }

        /* Menambahkan warna oranye pada tanggal */
        .card-subtitle mark {
            background-color: yellow; /* Latar belakang oranye pada tanggal */
            color: black; /* Teks putih agar lebih kontras */
        }

        /* Pengaturan teks untuk bagian konten */
        .card-text {
            color: #ddd; /* Warna abu-abu terang agar lebih nyaman dibaca */
        }

        /* Tombol dengan efek hover oranye */
        .btn-secondary {
            background-color: #FF6600; /* Tombol oranye */
            border-color: #FF6600; /* Border tombol oranye */
            color: white; /* Teks putih pada tombol */
        }

        .btn-secondary:hover {
            background-color: #e65c00; /* Sedikit lebih gelap saat di-hover */
            border-color: #e65c00;
        }

        /* Pengaturan footer card */
        .card-footer {
            background-color: #222; /* Latar belakang footer gelap */
            color: #ddd; /* Teks footer lebih terang */
        }
    </style>
</head>

<body>
    <div class="container mt-3">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <img src="../BASKET-SKANSA-admin/<?php echo htmlspecialchars($data['img']); ?>" class="card-img-top" alt="Image">
                    <div class="card-body">
                        <h1 class="card-title text-center"><?php echo htmlspecialchars($data['judul']); ?></h1>
                        <h6 class="card-subtitle mb-3 mt-2 text-center"><mark><?php echo htmlspecialchars($data['tgl']); ?></mark></h6>
                        <p class="card-text text-dark"><?php echo nl2br(htmlspecialchars($data['text'])); ?></p>
                    </div>
                    <div class="card-footer text-muted">
                        <a href="index.php?page=berita" class="btn btn-secondary">Kembali ke Berita</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
