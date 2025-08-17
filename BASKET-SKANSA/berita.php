<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>ESKUL | BASKET | SKANSA</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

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
        .team-item img {
            width: 100%;
            /* Set width to 100% to fit the container */
            height: 60vh;
            /* Maintain aspect ratio */
            max-height: 200px;
            /* Set a maximum height to make it rectangular */
            object-fit: cover;
            /* Cover the area of the container */
        }

        h6 {
            padding-bottom: 8px;
        }

        mark {
            padding: 1px;
            background: yellow;
        }

        .team-item {
            display: flex;
            flex-direction: column;
            height: 100%;
            /* Ensures all items stretch to fill height */
        }

        .bg-dark {
            flex-grow: 1;
            /* This allows the bg-dark section to take up the remaining space */
        }
        .btn-info {
            background-color: #304FFE;
        }
    </style>
</head>

<body>
    <div class="container-fluid p-5">
        <div class="mb-5 text-center">
            <h3 class="text-primary text-uppercase">Berita</h3>
        </div>
        <?php
        // Menghubungkan ke database
        include 'koneksi.php';

        // Mengambil data dari tabel galeri
        $sql = mysqli_query($koneksi, "SELECT * FROM news");
        ?>

        <div class="row g-5">
            <?php while ($data = mysqli_fetch_array($sql)) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="img-fluid w-100" src="../BASKET-SKANSA-admin/<?php echo htmlspecialchars($data['img']); ?>" alt="">
                        </div>
                        <div class="bg-dark d-flex flex-column align-items-start rounded-bottom p-4">
                            <h4 class="h5 text-uppercase text-light mb-3"><mark><?php echo htmlspecialchars($data['tgl']); ?></mark></h4>
                            <p class="h5 text-uppercase text-light"><?php echo htmlspecialchars($data['judul']); ?></p>
                            <!-- Mengarah ke artikel lengkap berdasarkan ID -->
                            <a href="berita_lengkap.php?id=<?php echo $data['id']; ?>" class="btn btn-primary px-3"><b>Selengkapnya...</b></a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <!-- Back to Top -->
        <a href="#" class="btn btn-dark py-3 fs-4 back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

</body>

</html>
