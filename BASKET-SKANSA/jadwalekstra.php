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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- LOCAL CSS -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/index.css" rel="stylesheet">

</head>

<body>
    <div class="container-fluid programe position-relative px-5 mt-5" style="margin-bottom: 135px;">
        <div class="mb-5 text-center">
            <h3 class="text-primary text-uppercase">Jadwal Extra</h3>
        </div>

        <?php
        // Menghubungkan ke database
        include 'koneksi.php';

        // Mengambil satu data dari tabel jadwal
        $sql = mysqli_query($koneksi, "SELECT * FROM jadwal LIMIT 1");
        
        // Memeriksa jika ada data yang ditemukan
        if (mysqli_num_rows($sql) > 0) {
            // Menampilkan data jika ada
            $data = mysqli_fetch_array($sql);
        ?>

        <div class="row g-5 gb-5">
            <!-- Menampilkan satu lokasi -->
            <div class="col-lg-12 col-md-6">
                <div class="bg-light rounded text-center p-5">
                    <i class="fa-solid fa-calendar-week display-1 text-primary"></i>
                    <h3 class="text-uppercase my-4">Jadwal</h3>
                    <a class="text-uppercase" href="jadwal.php">PERIKSA <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <?php } else { ?>
            <p class="text-center">Tidak ada jadwal yang tersedia saat ini.</p>
        <?php } ?>

    </div>
    <!-- Back to Top -->
    <a href="#" class="btn btn-dark py-3 fs-4 back-to-top"><i class="bi bi-arrow-up"></i></a>

    </body>

</html>
