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
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEB ADMIN BASKET SKANSANESIA</title>
    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <!-- FONT-AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.cdnfonts.com/css/nirvana" rel="stylesheet">
    <!-- LOCAL CSS -->
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        i {
            padding-right:10px;
        }

        header {
            background-color: #003366;
        }

        .navbar {
            background-color: #001f3f;
        }

        .side-bar {
            position: fixed;
            left: -270px;
            top: 0;
            height: 100vh;
            /* Ganti ke 100vh */
            width: 270px;
            background-color: #003366;
            color: gold;
            transition: left 0.3s;
            padding: 20px;
            overflow-y: auto;
            /* Enable vertical scrolling */
        }

        .side-bar.active {
            left: 0;
        }

        .menu-btn {
            position: relative;
            cursor: pointer;
            position: fixed;
            top: 20px;
            left: 20px;
            color: gold;
            font-size: 24px;
            z-index: 10;
        }

        .close-btn {
            padding-left: 180px;
            cursor: pointer;
            color: gold;
            margin-bottom: 20px;
        }

        img {
            align-items: center;
        }

        .menu .item a {
            color: gold;
            text-decoration: none;
            padding: 15px;
            display: block;
            transition: background-color 0.3s;
        }

        .menu .item a:hover {
            background-color: #004080;
        }

        #content {
            margin-left: 0;
            padding: 20px;
            flex-grow: 1;
            background-color: #f8f9fa;
            padding-bottom: 60px;
            transition: margin-left 0.3s;
        }

        footer {
            background-color: black;
            color: white;
            text-align: center;
            padding: 10px 0;
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
        }

        .header {
            text-align: center;
            background-color: #003366;
            color: gold;
            padding: 15px;
        }

        .navbar-nav {
            margin-left: auto;
        }

        /* Menyembunyikan navbar di layar kecil */
        @media (max-width: 992px) {
            .navbar-collapse {
                display: block !important;
                padding-left: 270px;
                /* Memaksa navbar untuk selalu tampil di layar lebih kecil */
            }
        }

        /* Jika Anda ingin dropdown lebih lebar di layar besar */
        @media (min-width: 1200px) {
            .navbar-nav .dropdown-menu {
                min-width: 200px;
                /* Menambah lebar dropdown jika di layar besar */
            }
        }

        /* Mengubah posisi dropdown ke kiri */
.navbar-nav .dropdown-menu {
    position: absolute;
    left: 0; /* Menempatkan dropdown di sebelah kiri dari elemen induknya */
    top: 100%; /* Menjaga dropdown berada di bawah item menu */
    margin-left: -60px; /* Opsional: Memberikan sedikit margin untuk menyesuaikan posisi */
}

    </style>
</head>

<body>
    <!-- NAVIGATION -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <!-- Navbar yang selalu muncul di layar besar -->
            <div class="collapse navbar-collapse show" id="navbarNavDropdown"> <!-- Kelas show untuk memaksa navbar selalu tampil -->
                <ul class="navbar-nav">
                    <li class="nav-item dropdown ms-0">
                        <a class="nav-link dropdown-toggle btn-light text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-user"></i>
                            ACCOUNTS
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="?page=akunprofil" onclick="loadContent('akunprofil')">
                                    <i class="fa-solid fa-id-card"></i> Profil
                                </a>
                            </li>
                            <li>
                            <?php if ($role == 'admin'): ?>
                                <a class="dropdown-item" href="?page=pemegang" onclick="loadContent('pemegang')">
                                    <i class="fa-solid fa-users"></i> Pemegang
                                </a>
                                <?php endif; ?>
                            </li>
                            <li>
                                <a class="dropdown-item" href="?page=berita" onclick="loadContent('berita')">
                                    <i class="fa-solid fa-newspaper"></i> Berita
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="?page=pesan" onclick="loadContent('pesan')">
                                    <i class="fa-solid fa-id-card"></i> Pesan
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fa-solid fa-sign-out-alt"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>



    <!-- HEADER -->
    <div class="header">
        <h1>WEB ADMIN BASKET SKANSANESIA</h1>
        <p>untuk web ekstrakurikuler basket smkn1 bawang</p>
    </div>

    <!-- SIDEBAR -->
    <div class="menu-btn">
        <i class="fas fa-bars"></i>
    </div>
    <div class="side-bar">
            <div class="close-btn">
                <h5 class="fas fa-times"></h5>
            </div>
        <div class="menu">
            <div class="item">
                <a href="?page=beranda" onclick="loadContent('beranda')"><i class="fas fa-home"></i>Beranda</a>
            </div>
            <div class="item">
                <a href="?page=home"><i class="fas fa-table"></i>Atur Home</a>
            </div>
            <div class="item">
                <a href="?page=profil" onclick="loadContent('profil')"><i class="fa-regular fa-user"></i>Atur Profil</a>
            </div>
            <div class="item">
                <a href="?page=jadwal" onclick="loadContent('jadwal')"><i class="fa-solid fa-calendar-days"></i>Atur Jadwal</a>
            </div>
            <div class="item">
                <a href="?page=galeri" onclick="loadContent('galeri')"><i class="fa-solid fa-photo-film"></i>Atur Galeri</a>
            </div>
            <div class="item">
                <a href="?page=anggotaperempuan" onclick="loadContent('anggotaperempuan')"><i class="fa-solid fa-people-group"></i>Anggota Perempuan</a>
            </div>
            <div class="item">
                <a href="?page=anggotalakilaki" onclick="loadContent('anggotalakilaki')"><i class="fa-solid fa-people-group"></i>Anggota Laki-laki</a>
            </div>
            <div class="item">
                <a href="?page=pendaftaranperempuan" onclick="loadContent('pendaftaranperempuan')"><i class="fa-solid fa-users-rectangle"></i>Pendaftaran Perempuan</a>
            </div>
            <div class="item">
                <a href="?page=pendaftaranlakilaki" onclick="loadContent('pendaftaranlakilaki')"><i class="fa-solid fa-users-rectangle"></i>Pendaftaran Laki-laki</a>
            </div>
            <div class="item">
                <a href="?page=berita" onclick="loadContent('berita')"><i class="fas fa-newspaper"></i>Atur Berita</a>
            </div>
        </div>
    </div>

    <div id="content">
        <?php
        // Default page to show
        if (isset($_GET['page'])) {
            $page = $_GET['page'];

            switch ($page) {
                case 'beranda':
                    echo '<div class="alert alert-info" role="alert">Selamat Datang di Beranda!</div>';
                    break;
                case 'home':
                    include('home.php');
                    break;
                case 'profil':
                    include('profil.php');
                    break;
                case "jadwal":
                    include('jadwal.php');
                    break;
                case "galeri":
                    include('galeri.php');
                    break;
                case "anggotaperempuan":
                    include('anggota_perempuan.php');
                    break;
                case "anggotalakilaki":
                    include('anggota_lakilaki.php');
                    break;
                case "pendaftaranperempuan":
                    include('pendaftaran_perempuan.php');
                    break;
                case "pendaftaranlakilaki":
                    include('pendaftaran_lakilaki.php');
                    break;
                case "pesancontact":
                    include('pesancontact.php');
                    break;
                case "berita":
                    include('berita.php');
                    break;
                case "akunprofil":
                    include('akunprofil.php');
                    break;
                case "pemegang":
                    include('pemegang.php');
                    break;
                case "jadwal":
                    include('jadwal.php');
                    break;
                case "pesan":
                    include('pesan.php');
                    break;
                default:
                    echo '<div class="alert alert-info" role="alert">Selamat Datang di Beranda!</div>';
                    break;
            }
        } else {
            // Tampilkan halaman beranda jika tidak ada parameter
            echo '<div class="alert alert-info" role="alert">Selamat Datang di Beranda!</div>';
        }
        ?>
    </div>
    <!-- FOOTER -->
    <footer>
        <p>&copy; <i><b>Rafli Subhi</b></i> Corporation</p>
    </footer>

    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- CDN JQUERY -->
    <script src="jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // Show sidebar
            $('.menu-btn').click(function() {
                $('.side-bar').addClass('active');
                $('#content').css("margin-left", "250px");
            });
            // Close sidebar
            $('.close-btn').click(function() {
                $('.side-bar').removeClass('active');
                $('#content').css("margin-left", "0");
            });
        });
    </script>
</body>

</html>