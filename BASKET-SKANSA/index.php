<?php
// Include database connection
include('koneksi.php');

// Check if the 'page' parameter is set, if not, default to 'home'
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Fetch carousel items from three different tables (home1, home2, home3)
$query_home1 = "SELECT title, subtitle, img FROM home1 LIMIT 1";
$query_home2 = "SELECT title, subtitle, img FROM home2 LIMIT 1";
$query_home3 = "SELECT title, subtitle, img FROM home3 LIMIT 1";

$result_home1 = mysqli_query($koneksi, $query_home1);
$result_home2 = mysqli_query($koneksi, $query_home2);
$result_home3 = mysqli_query($koneksi, $query_home3);

$item_home1 = mysqli_fetch_assoc($result_home1);
$item_home2 = mysqli_fetch_assoc($result_home2);
$item_home3 = mysqli_fetch_assoc($result_home3);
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

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
        }
        #header-carousel .carousel-item img {
            width: 100%;
            height: 550px; /* Fixed height for large screens */
            object-fit: cover; /* Ensure the image covers the space while maintaining aspect ratio */
        }

        /* Make the carousel images responsive */
        @media (max-width: 1200px) {
            #header-carousel .carousel-item img {
                height: 450px; /* Reduce height for medium screens (tablets) */
            }
        }

        @media (max-width: 768px) {
            #header-carousel .carousel-item img {
                height: 250px; /* Reduce height for smaller screens (phones) */
            }
        }

        @media (max-width: 576px) {
            #header-carousel .carousel-item img {
                height: 200px; /* Further reduce height for very small screens */
            }
        }

        img.logo {
    max-width: 100%;
    height: auto;}

        body {
            display: flex;
            flex-direction: column;
        }

        .content {
            flex: 1;
            /* Allow content to grow */
        }

        .footer {
            background: #111111;
            /* Footer background */
            color: #fff;
            /* Footer text color */
            padding: 20px 0;
            /* Adjust footer padding as needed */
        }
    </style>
</head>

<body>
    <div class="container-fluid bg-dark px-0">
        <div class="row gx-0">
            <div class="col-lg-2 bg-dark d-none d-lg-block d-flex flex-column align-items-center justify-content-center" style="height: 100%;">
                <div class="text-center">
                    <img src="img/logo.png" width="120px" height="110px" alt="logo" class="mb-2">
                    <h2 class="basket text-white">BASKET</h2>
                </div>
            </div>

            <div class="col-lg-10 d-flex justify-content-center">
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark p-3">
                    <a href="index.php" class="navbar-brand d-block d-lg-none">
                        <img src="img/logoumum.png" width="120px" height="110px" alt="logo" class="mb-2">
                        <h1 class="m-0 display-4 text-primary text-uppercase">BASKET SKANSA</h1>
                    </a>
                    <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-center" id="navbarCollapse">
                        <div class="navbar-nav">
                            <a href="?page=home" class="nav-item nav-link <?php echo $page == 'home' ? 'active' : ''; ?>">Beranda</a>
                            <a href="?page=profil" class="nav-item nav-link <?php echo $page == 'profil' ? 'active' : ''; ?>">Profil</a>
                            <a href="?page=berita" class="nav-item nav-link <?php echo $page == 'berita' ? 'active' : ''; ?>">Berita</a>
                            <a href="?page=jadwalekstra" class="nav-item nav-link <?php echo $page == 'jadwalekstra' ? 'active' : ''; ?>">Jadwal Ekstra</a>
                            <a href="?page=galeri" class="nav-item nav-link <?php echo $page == 'galeri' ? 'active' : ''; ?>">Galeri</a>
                            <a href="?page=pendaftaran" class="nav-item nav-link <?php echo $page == 'pendaftaran' ? 'active' : ''; ?>">Pendaftaran</a>
                            <a href="?page=kontak" class="nav-item nav-link <?php echo $page == 'kontak' ? 'active' : ''; ?>">Kontak</a>
                        </div>
                    </div>
                </nav>
            </div>
            <div class="row gx-0 position-relative">
                <div class="col-12">
                    <div class="news">
                        <div class="scrolling-text">ekstrakulikuler basket | </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <div id="content">
            <?php
            // Load content based on the page
            switch ($page) {
                case 'home':
                    ?>
                    <div class="container-fluid p-0 mb-5">
                        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img class="w-100" src="../BASKET-SKANSA-admin/<?php echo $item_home1['img']; ?>" alt="Img">
                                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                        <div class="p-3" style="max-width: 900px;">
                                            <h5 class="text-white text-uppercase"><?php echo $item_home1['title']; ?></h5>
                                            <h1 class="display-2 text-white text-uppercase mb-md-4"><?php echo $item_home1['subtitle']; ?></h1>
                                        </div>
                                    </div>
                                </div>

                                <div class="carousel-item">
                                    <img class="w-100" src="../BASKET-SKANSA-admin/<?php echo $item_home2['img']; ?>" alt="Img">
                                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                        <div class="p-3" style="max-width: 900px;">
                                            <h5 class="text-white text-uppercase"><?php echo $item_home2['title']; ?></h5>
                                            <h1 class="display-2 text-white text-uppercase mb-md-4"><?php echo $item_home2['subtitle']; ?></h1>
                                        </div>
                                    </div>
                                </div>

                                <div class="carousel-item">
                                    <img class="w-100" src="../BASKET-SKANSA-admin/<?php echo $item_home3['img']; ?>" alt="Img">
                                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                        <div class="p-3" style="max-width: 900px;">
                                            <h5 class="text-white text-uppercase"><?php echo $item_home3['title']; ?></h5>
                                            <h1 class="display-2 text-white text-uppercase mb-md-4"><?php echo $item_home3['subtitle']; ?></h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
            <?php
                    break;
                case 'profil':
                    include('profil.php');
                    break;
                case 'berita':
                    include('berita.php');
                    break;
                case 'jadwalekstra':
                    include('jadwalekstra.php');
                    break;
                case 'galeri':
                    include('galeri.php');
                    break;
                case 'pendaftaran':
                    include('pendaftaran.php');
                    break;
                case 'kontak':
                    include('kontak.php');
                    break;
                default:
                    echo 'Page not found!';
                    break;
            }
            ?>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer container-fluid py-2 py-lg-0 px-5">
        <div class="row gx-5">
            <div class="col-lg-8">
                <div class="py-lg-4 ">
                    <p class="text-secondary mb-0">&copy; <a class="text-light fw-bold" href="#">Extrakulikuler Basket</a>. Smkn1Bawang.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        function loadContent(page) {
            // Close the navbar if open
            const navbarToggler = document.querySelector('.navbar-toggler');
            const navbarCollapse = document.querySelector('#navbarCollapse');

            // Close the navbar
            if (navbarCollapse.classList.contains('show')) {
                navbarToggler.click(); // Simulate click to close
            }
        }

        // Add event listeners to all navbar links to call loadContent
        document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
            link.addEventListener('click', function() {
                loadContent(this.getAttribute('href').split('=')[1]); // Get page from href
            });
        });
    </script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
