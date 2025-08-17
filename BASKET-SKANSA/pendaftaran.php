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

</head>

<body>
    <div class="container mt-4 mb-4">
        <div class="mb-5 text-center">
            <h3 class="text-primary text-uppercase">Pendaftaran</h3>
        </div>
        
        <!-- Alert Messages -->
        <div id="message" class="alert" style="display:none;"></div>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" class="form-control" name="nis" id="nis" required>
            </div>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" id="nama" required>
            </div>
            <div class="mb-3">
                <label for="kelas" class="form-label">Kelas</label>
                <select class="form-select" name="kelas" id="kelas" required>
                <option value="">Pilih Kelas</option>
                        <option value="X_AKL_1">X AKL 1</option>
                        <option value="X_AKL_2">X AKL 2</option>
                        <option value="X_AKL_3">X AKL 3</option>
                        <option value="X_MPLB_1">X MPLB 1</option>
                        <option value="X_MPLB_2">X MPLB 2</option>
                        <option value="X_MPLB_3">X MPLB 3</option>
                        <option value="X_FS_1">X FS 1</option>
                        <option value="X_FS_2">X FS 2</option>
                        <option value="X_PM_1">X PM 1</option>
                        <option value="X_PM_2">X PM 2</option>
                        <option value="X_TJKT_1">X TJKT 1</option>
                        <option value="X_TJKT_2">X TJKT 2</option>
                        <option value="X_PPLG_1">X PPLG 1</option>
                        <option value="X_PPLG_2">X PPLG 2</option>
                        <option value="X_TE_1">X TE 1</option>
                        <option value="X_TE_2">X TE 2</option>
                        <option value="X_AP_1">X AP 1</option>
                        <option value="X_AP_2">X AP 2</option>
                        <option value="X_AP_3">X AP 3</option>
                        <option value="XI_AKL_1">XI AKL 1</option>
                        <option value="XI_AKL_2">XI AKL 2</option>
                        <option value="XI_AKL_3">XI AKL 3</option>
                        <option value="XI_MPLB_1">XI MPLB 1</option>
                        <option value="XI_MPLB_2">XI MPLB 2</option>
                        <option value="XI_MPLB_3">XI MPLB 3</option>
                        <option value="XI_FS_1">XI FS 1</option>
                        <option value="XI_FS_2">XI FS 2</option>
                        <option value="XI_PM_1">XI PM 1</option>
                        <option value="XI_PM_2">XI PM 2</option>
                        <option value="XI_TJKT_1">XI TJKT 1</option>
                        <option value="XI_TJKT_2">XI TJKT 2</option>
                        <option value="XI_PPLG_1">XI PPLG 1</option>
                        <option value="XI_PPLG_2">XI PPLG 2</option>
                        <option value="XI_TE_1">XI TE 1</option>
                        <option value="XI_TE_2">XI TE 2</option>
                        <option value="XI_AP_1">XI AP 1</option>
                        <option value="XI_AP_2">XI AP 2</option>
                        <option value="XI_AP_3">XI AP 3</option>
                        <option value="XII_AKL_1">XII AKL 1</option>
                        <option value="XII_AKL_2">XII AKL 2</option>
                        <option value="XII_AKL_3">XII AKL 3</option>
                        <option value="XII_MPLB_1">XII MPLB 1</option>
                        <option value="XII_MPLB_2">XII MPLB 2</option>
                        <option value="XII_MPLB_3">XII MPLB 3</option>
                        <option value="XII_FS_1">XII FS 1</option>
                        <option value="XII_FS_2">XII FS 2</option>
                        <option value="XII_PM_1">XII PM 1</option>
                        <option value="XII_PM_2">XII PM 2</option>
                        <option value="XII_TJKT_1">XII TJKT 1</option>
                        <option value="XII_TJKT_2">XII TJKT 2</option>
                        <option value="XII_PPLG_1">XII PPLG 1</option>
                        <option value="XII_PPLG_2">XII PPLG 2</option>
                        <option value="XII_TE_1">XII TE 1</option>
                        <option value="XII_TE_2">XII TE 2</option>
                        <option value="XII_AP_1">XII AP 1</option>
                        <option value="XII_AP_2">XII AP 2</option>
                        <option value="XII_AP_3">XII AP 3</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="notelp" class="form-label">No Telepon</label>
                <input type="text" class="form-control" name="notelp" id="notelp" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" name="alamat" id="alamat" placeholder="contoh: Banjarnegara, Argasoka, RW 10/RT 02" required></textarea>
            </div>
            <div class="mb-3">
                <label for="team" class="form-label">Team</label>
                <select class="form-select" name="team" id="team" required>
                    <option value="">Pilih Team</option>
                    <option value="perempuan">Perempuan</option>
                    <option value="lakilaki">Laki-laki</option>
                </select>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Daftar</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>

        <?php
        include 'koneksi.php';

        // Proses penyimpanan data
        if (isset($_POST['submit'])) {
            $nis = mysqli_real_escape_string($koneksi, $_POST['nis']);
            $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
            $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
            $notelp = mysqli_real_escape_string($koneksi, $_POST['notelp']);
            $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
            $team = mysqli_real_escape_string($koneksi, $_POST['team']);

            // Cek apakah NIS sudah ada
            if ($team == 'perempuan') {
                $check_query = "SELECT * FROM pendaftaran_perempuan WHERE nis='$nis'";
            } else {
                $check_query = "SELECT * FROM pendaftaran_lakilaki WHERE nis='$nis'";
            }
            
            $check_result = mysqli_query($koneksi, $check_query);

            if (mysqli_num_rows($check_result) > 0) {
                // NIS sudah ada
                echo '<script>
                        document.getElementById("message").className = "alert alert-danger";
                        document.getElementById("message").innerHTML = "NIS sudah digunakan!";
                        document.getElementById("message").style.display = "block";
                      </script>';
            } else {
                // Insert data ke database sesuai team
                if ($team == 'perempuan') {
                    $sql = "INSERT INTO pendaftaran_perempuan (nis, nama, kelas, notelp, alamat) VALUES ('$nis', '$nama', '$kelas', '$notelp', '$alamat')";
                } else {
                    $sql = "INSERT INTO pendaftaran_lakilaki (nis, nama, kelas, notelp, alamat) VALUES ('$nis', '$nama', '$kelas', '$notelp', '$alamat')";
                }

                // Execute the query and show the appropriate message
                if (mysqli_query($koneksi, $sql)) {
                    echo '<script>
                            document.getElementById("message").className = "alert alert-success";
                            document.getElementById("message").innerHTML = "Pendaftaran sukses!";
                            document.getElementById("message").style.display = "block";
                          </script>';
                } else {
                    echo '<script>
                            document.getElementById("message").className = "alert alert-danger";
                            document.getElementById("message").innerHTML = "Pendaftaran gagal: ' . mysqli_error($koneksi) . '";
                            document.getElementById("message").style.display = "block";
                          </script>';
                }
            }
        }
        ?>
    </div>
    <!-- Back to Top -->
    <a href="#" class="btn btn-dark py-3 fs-4 back-to-top"><i class="bi bi-arrow-up"></i></a>


</body>

</html>
