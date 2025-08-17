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
    <title>Tambah Anggota Perempuan | Admin</title>
    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <h2 class="mb-4">Tambah Anggota Perempuan</h2>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" class="form-control" id="nis" name="nis" required>
            </div>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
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
                <label for="notelp" class="form-label">No Telp</label>
                <input type="text" class="form-control" id="notelp" name="notelp" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label" >Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required placeholder="contoh = Banjarnegara,Argasoka,rw10/02"></textarea>
            </div>
            <button type="submit" name="tambah" class="btn btn-primary">Tambah Anggota</button>
            <a href="index.php?page=anggotaperempuan" class="btn btn-secondary">Kembali</a>
        </form>

        <?php
        // Menghubungkan ke database
        include 'koneksi.php';

        // Proses penambahan anggota
        if (isset($_POST['tambah'])) {
            $nis = $_POST['nis'];
            $nama = $_POST['nama'];
            $kelas = $_POST['kelas'];
            $notelp = $_POST['notelp'];
            $alamat = $_POST['alamat'];

            $query = "INSERT INTO anggota_perempuan (nis, nama, kelas, notelp, alamat) VALUES ('$nis', '$nama', '$kelas', '$notelp', '$alamat')";
            if (mysqli_query($koneksi, $query)) {
                echo '<div class="alert alert-success mt-3">Anggota berhasil ditambahkan!</div>';
            } else {
                echo '<div class="alert alert-danger mt-3">Gagal menambahkan anggota: ' . mysqli_error($koneksi) . '</div>';
            }
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
