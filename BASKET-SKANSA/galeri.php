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
    </style>
</head>

<body>
    <div class="container-fluid p-5">
        <div class="mb-5 text-center">
            <h3 class="text-primary text-uppercase">Galeri</h3>
        </div>
        <?php
        // Menghubungkan ke database
        include 'koneksi.php';

        // Mengambil data dari tabel galeri
        $sql = mysqli_query($koneksi, "SELECT * FROM galeri");
        ?>

        <div class="row g-5">
            <?php while ($data = mysqli_fetch_array($sql)) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="img-fluid w-100" src="../BASKET-SKANSA-admin/<?php echo htmlspecialchars($data['img']); ?>" alt="">
                        </div>
                        <div class="bg-dark d-flex align-items-center rounded-bottom p-4">
                            <div class="flex-shrink-0 text-center text-secondary border-end border-secondary pe-3 me-3">
                                <h6 class="text-light text-uppercase mb-0"><?php echo htmlspecialchars($data['h6']); ?></h6>
                            </div>
                            <h4 class="h5 text-uppercase text-light"><?php echo htmlspecialchars($data['h4']); ?></h4>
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