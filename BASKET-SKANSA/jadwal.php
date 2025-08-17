<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESKUL | BASKET | SKANSA</title>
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
</head>

<style>
    header {
        padding: 30px;
    }
    .content {
        padding-bottom:60px;
    }

    .team-item {
        background-color: #222;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
        height: 380px; /* Tinggi kartu */
        margin-bottom: 2px;
        transition: all 0.3s ease;
    }

    /* Efek shadow untuk kontainer */
    .team-item:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    /* Styling untuk elemen teks */
    .team-item .text-light {
        color: #f8f9fa;
    }

    .team-item .bg-dark {
        background-color: #333 !important;
    }

    /* Gambar dengan ukuran persegi panjang yang konsisten */
    .team-img {
        width: 100%;   /* Lebar gambar penuh */
        height: 200px; /* Tinggi gambar lebih pendek */
        object-fit: cover; /* Gambar akan mengisi area dan dipotong jika perlu */
    }

    /* Gaya untuk h3 dan h2 agar ukuran teks tetap konsisten */
    .team-item h3, .team-item h2 {
        font-size: 1.1rem;  /* Ukuran font sedikit lebih kecil */
        font-weight: 600;
        margin: 0;
        text-transform: uppercase;
    }

    /* Styling khusus untuk h2 */
    .team-item h2 {
        font-size: 1.2rem;
        font-weight: 700;
        color: white;
        text-align: center; /* Tengah horizontal */
        display: flex;
        justify-content: center; /* Agar bisa justify center */
        align-items: center; /* Menjaga vertikal tetap terpusat */
    }

    /* Penataan responsif */
    @media (max-width: 1024px) {
        .team-item {
            height: 350px; /* Sedikit lebih kecil pada tablet dan layar menengah */
        }

        .team-img {
            height: 180px; /* Gambar sedikit lebih pendek di tablet */
        }

        .team-item h3, .team-item h2 {
            font-size: 1rem; /* Ukuran font lebih kecil */
        }
    }

    @media (max-width: 768px) {
        .team-item {
            height: 320px; /* Lebih kecil lagi pada layar ponsel */
        }

        .team-img {
            height: 160px; /* Gambar lebih pendek di ponsel */
        }

        .team-item h3, .team-item h2 {
            font-size: 0.9rem; /* Ukuran font lebih kecil di ponsel */
        }
    }

    @media (max-width: 480px) {
        .team-item {
            height: 280px; /* Bahkan lebih kecil untuk ponsel dengan layar kecil */
        }

        .team-img {
            height: 150px; /* Gambar lebih kecil lagi di ponsel dengan layar sangat kecil */
        }

        .team-item h3, .team-item h2 {
            font-size: 0.8rem; /* Ukuran font sangat kecil pada layar kecil */
        }
    }
    mark {
        background: yellow;
    }
</style>

<body>
    <!-- HEADER -->
    <header class="container text-center">
        <h1>JADWAL EXTRA BASKET</h1>
    </header>
    <!-- CONTENT -->
    <div class="container content">
        <?php
        // Menghubungkan ke database
        include 'koneksi.php';

        // Mengambil data dari tabel jadwal
        $sql = mysqli_query($koneksi, "SELECT * FROM jadwal");
        ?>
        <div class="row g-4">
            <?php while ($data = mysqli_fetch_array($sql)) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative shadow-lg rounded-3 overflow-hidden">
                        <!-- Gambar dengan efek zoom pada hover -->
                        <div class="position-relative overflow-hidden rounded-3">
                            <img class="img-fluid w-100 team-img" src="../BASKET-SKANSA-admin/<?php echo htmlspecialchars($data['img']); ?>" alt="">
                        </div>
                        
                        <!-- Konten info -->
                        <div class="bg-dark d-flex align-items-center rounded-bottom p-4">
                            <div class="flex-shrink-0 text-center text-secondary border-end border-secondary pe-3 me-3">
                                <h3 class="text-light mb-0 fw-bold"><?php echo htmlspecialchars($data['tempat']); ?></h3>
                            </div>
                            <h3 class="text-uppercase text-light fw-bold text-center"><?php echo htmlspecialchars($data['lokasi']); ?></h3>
                        </div>
                        
                        <!-- Waktu dan Hari, mengganti h4 menjadi h2 dan posisikan di tengah -->
                        <h2 class="text-center text-white mt-3"><mark><?php echo htmlspecialchars($data['hari']); ?></mark></h2>
                        <h2 class="text-center text-white mt-3"><?php echo htmlspecialchars($data['waktu']); ?></h2>
                        
                    </div>
                </div>
            <?php } ?>
        </div>
        <br>
        &nbsp;
        <a href="index.php?page=jadwalekstra" class="btn btn-primary text-white">Kembali</a>
    </div>
</body>

</html>
