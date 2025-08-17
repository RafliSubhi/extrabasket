<?php
// Include file koneksi
include 'koneksi.php';

// Query untuk mengambil data pembina1
$sql_pembina1 = "SELECT * FROM pembina1 LIMIT 1";
$result_pembina1 = mysqli_query($koneksi, $sql_pembina1);
$pembina1 = mysqli_fetch_assoc($result_pembina1);

// Query untuk mengambil data pembina2
$sql_pembina2 = "SELECT * FROM pembina2 LIMIT 1";
$result_pembina2 = mysqli_query($koneksi, $sql_pembina2);
$pembina2 = mysqli_fetch_assoc($result_pembina2);

// Query untuk mengambil data ketua
$sql_ketua = "SELECT * FROM ketua LIMIT 1";
$result_ketua = mysqli_query($koneksi, $sql_ketua);
$ketua = mysqli_fetch_assoc($result_ketua);

// Query untuk mengambil data wakil1
$sql_wakil1 = "SELECT * FROM wakil1 LIMIT 1";
$result_wakil1 = mysqli_query($koneksi, $sql_wakil1);
$wakil1 = mysqli_fetch_assoc($result_wakil1);

// Query untuk mengambil data wakil2
$sql_wakil2 = "SELECT * FROM wakil2 LIMIT 1";
$result_wakil2 = mysqli_query($koneksi, $sql_wakil2);
$wakil2 = mysqli_fetch_assoc($result_wakil2);

// Query untuk mengambil data sekre1
$sql_sekre1 = "SELECT * FROM sekre1 LIMIT 1";
$result_sekre1 = mysqli_query($koneksi, $sql_sekre1);
$sekre1 = mysqli_fetch_assoc($result_sekre1);

// Query untuk mengambil data sekre2
$sql_sekre2 = "SELECT * FROM sekre2 LIMIT 1";
$result_sekre2 = mysqli_query($koneksi, $sql_sekre2);
$sekre2 = mysqli_fetch_assoc($result_sekre2);

// Query untuk mengambil data bendahara1
$sql_bendahara1 = "SELECT * FROM bendahara1 LIMIT 1";
$result_bendahara1 = mysqli_query($koneksi, $sql_bendahara1);
$bendahara1 = mysqli_fetch_assoc($result_bendahara1);

// Query untuk mengambil data bendahara2
$sql_bendahara2 = "SELECT * FROM bendahara2 LIMIT 1";
$result_bendahara2 = mysqli_query($koneksi, $sql_bendahara2);
$bendahara2 = mysqli_fetch_assoc($result_bendahara2);

// Query untuk mengambil data humas1
$sql_humas1 = "SELECT * FROM humas1 LIMIT 1";
$result_humas1 = mysqli_query($koneksi, $sql_humas1);
$humas1 = mysqli_fetch_assoc($result_humas1);

// Query untuk mengambil data humas2
$sql_humas2 = "SELECT * FROM humas2 LIMIT 1";
$result_humas2 = mysqli_query($koneksi, $sql_humas2);
$humas2 = mysqli_fetch_assoc($result_humas2);

// Query untuk mengambil data peralatan1
$sql_peralatan1 = "SELECT * FROM peralatan1 LIMIT 1";
$result_peralatan1 = mysqli_query($koneksi, $sql_peralatan1);
$peralatan1 = mysqli_fetch_assoc($result_peralatan1);

// Query untuk mengambil data peralatan2
$sql_peralatan2 = "SELECT * FROM peralatan2 LIMIT 1";
$result_peralatan2 = mysqli_query($koneksi, $sql_peralatan2);
$peralatan2 = mysqli_fetch_assoc($result_peralatan2);

$sql_sejarah = "SELECT * FROM sejarah ";
$result_sejarah = mysqli_query($koneksi, $sql_sejarah);
$sejarah = mysqli_fetch_assoc($result_sejarah);

?>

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
        .responsive-img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        h3 {
            padding-top: 40px;
        }

        .responsive-img {
            width: 100%;
            /* Membuat lebar gambar responsif */
            height: auto;
            /* Mengatur tinggi gambar secara otomatis */
            aspect-ratio: 1;
            /* Menetapkan rasio aspek 1:1 untuk gambar persegi */
            object-fit: cover;
            /* Menjaga gambar tetap terpotong agar memenuhi kontainer */
        }
    </style>
</head>

<body>
    <div class="container-fluid p-2">
        <!-- SEJARAH SINGKAT -->
        <div class="container mb-5">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="mb-3 mt-5 text-center d-flex justify-content-center flex-wrap">
                        <h4 class="text-primary text-uppercase">SEJARAH SINGKAT</h4>
                        <p><?php echo htmlspecialchars($sejarah['text']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- PEMBINA -->
        <div class="mb-3 mt-10 text-center">
            <h3 class="text-primary text-uppercase">PEMBINA</h3>
        </div>
        <div class="container">
            <div class="row g-5 justify-content-center">
                <!-- Pembina 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $pembina1['img']; ?>" alt="pembina1">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-2" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($pembina1['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($pembina1['notelp']); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Pembina 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $pembina2['img']; ?>" alt="pembina2">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-2" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($pembina2['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($pembina2['notelp']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KETUA -->
        <div class="mb-3 mt-10 text-center">
            <h3 class="text-primary text-uppercase">KETUA</h3>
        </div>
        <div class="container">
            <div class="row g-5 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $ketua['img']; ?>" alt="ketua">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-2" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($ketua['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($ketua['notelp']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- WAKIL -->
        <div class="mb-3 mt-10 text-center">
            <h3 class="text-primary text-uppercase">WAKIL</h3>
        </div>
        <div class="container">
            <div class="row g-5 justify-content-center">
                <!-- Wakil 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $wakil1['img']; ?>" alt="wakil1">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-2" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($wakil1['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($wakil1['notelp']); ?></p>
                        </div>
                    </div>
                </div>
                <!-- Wakil 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $wakil2['img']; ?>" alt="wakil2">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-2" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($wakil2['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($wakil2['notelp']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEKRETARIS -->
        <div class="mb-3 mt-10 text-center">
            <h3 class="text-primary text-uppercase">SEKRETARIS</h3>
        </div>
        <div class="container">
            <div class="row g-5 justify-content-center">
                <!-- Sekretaris 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $sekre1['img']; ?>" alt="sekre1">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-2" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($sekre1['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($sekre1['notelp']); ?></p>
                        </div>
                    </div>
                </div>
                <!-- Sekretaris 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $sekre2['img']; ?>" alt="sekre2">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-2" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($sekre2['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($sekre2['notelp']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BENDahara -->
        <div class="mb-3 mt-10 text-center">
            <h3 class="text-primary text-uppercase">BENDAHARA</h3>
        </div>
        <div class="container">
            <div class="row g-5 justify-content-center">
                <!-- Bendahara 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $bendahara1['img']; ?>" alt="bendahara1">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-4" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($bendahara1['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($bendahara1['notelp']); ?></p>
                        </div>
                    </div>
                </div>
                <!-- Bendahara 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $bendahara2['img']; ?>" alt="bendahara2">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-4" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($bendahara2['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($bendahara2['notelp']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- HUMAS -->
        <div class="mb-3 mt-10 text-center">
            <h3 class="text-primary text-uppercase">HUMAS</h3>
        </div>
        <div class="container">
            <div class="row g-5 justify-content-center">
                <!-- Humas 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $humas1['img']; ?>" alt="humas1">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-4" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($humas1['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($humas1['notelp']); ?></p>
                        </div>
                    </div>
                </div>
                <!-- Humas 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $humas2['img']; ?>" alt="humas2">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-4" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($humas2['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($humas2['notelp']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PERALATAN -->
        <div class="mb-3 mt-10 text-center">
            <h3 class="text-primary text-uppercase">PERALATAN</h3>
        </div>
        <div class="container">
            <div class="row g-5 justify-content-center">
                <!-- Peralatan 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $peralatan1['img']; ?>" alt="peralatan1">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-4" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($peralatan1['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($peralatan1['notelp']); ?></p>
                        </div>
                    </div>
                </div>
                <!-- Peralatan 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-item position-relative">
                        <div class="position-relative overflow-hidden rounded">
                            <img class="responsive-img" src="../BASKET-SKANSA-admin/<?php echo $peralatan2['img']; ?>" alt="peralatan2">
                        </div>
                        <div class="position-absolute start-0 bottom-0 w-100 rounded-bottom text-center p-4" style="background: rgba(34, 36, 41, .9);">
                            <h5 class="text-uppercase text-light"><?php echo htmlspecialchars($peralatan2['nama']); ?></h5>
                            <p class="text-uppercase text-secondary m-0"><?php echo htmlspecialchars($peralatan2['notelp']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>