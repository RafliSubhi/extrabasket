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
<?php
// Menghubungkan ke database
include 'koneksi.php';

// Mengambil NIS dari URL
if (isset($_GET['id'])) {
    $nis = $_GET['id'];
    // Query untuk mendapatkan data anggota berdasarkan NIS
    $query = mysqli_query($koneksi, "SELECT * FROM anggota_perempuan WHERE nis='$nis'");
    $data = mysqli_fetch_array($query);

    // Proses pembaruan data anggota
    if (isset($_POST['update'])) {
        $nisBaru = $_POST['nis']; // Ambil NIS baru dari form
        $nama = $_POST['nama'];
        $kelas = $_POST['kelas'];
        $notelp = $_POST['notelp'];
        $alamat = $_POST['alamat'];

        // Periksa apakah NIS baru sudah ada
        $cekNIS = mysqli_query($koneksi, "SELECT * FROM anggota_perempuan WHERE nis='$nisBaru' AND nis!='$nis'");
        if (mysqli_num_rows($cekNIS) > 0) {
            echo "<script>alert('NIS sudah terdaftar! Silakan gunakan NIS yang lain.');</script>";
        } else {
            // Query untuk memperbarui data anggota
            $updateQuery = "UPDATE anggota_perempuan SET nis='$nisBaru', nama='$nama', kelas='$kelas', notelp='$notelp', alamat='$alamat' WHERE nis='$nis'";

            if (mysqli_query($koneksi, $updateQuery)) {
                echo "<script>alert('Data anggota berhasil diperbarui!'); window.location.href='index.php?page=anggotaperempuan';</script>";
            } else {
                echo "<script>alert('Gagal memperbarui data: " . mysqli_error($koneksi) . "');</script>";
            }
        }
    }
} else {
    echo "<script>alert('NIS tidak ditemukan!'); window.location.href='index.php?page=anggotaperempuan';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota Perempuan | Admin</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<style>
    .container {
        padding-bottom: 35px;
    }
</style>

<body>
    <div class="container mt-2">
        <h2 class="mb-4">Edit Anggota Perempuan</h2>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" class="form-control" name="nis" id="nis" value="<?php echo htmlspecialchars($data['nis']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" id="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="kelas" class="form-label">Kelas</label>
                <select class="form-select" name="kelas" id="kelas" required>
                    <option value="">Pilih Kelas</option>
                    <option value="X_AKL_1" <?php echo $data['kelas'] === 'X_AKL_1' ? 'selected' : ''; ?>>X AKL 1</option>
                    <option value="X_AKL_2" <?php echo $data['kelas'] === 'X_AKL_2' ? 'selected' : ''; ?>>X AKL 2</option>
                    <option value="X_AKL_3" <?php echo $data['kelas'] === 'X_AKL_3' ? 'selected' : ''; ?>>X AKL 3</option>
                    <option value="X_MPLB_1" <?php echo $data['kelas'] === 'X_MPLB_1' ? 'selected' : ''; ?>>X MPLB 1</option>
                    <option value="X_MPLB_2" <?php echo $data['kelas'] === 'X_MPLB_2' ? 'selected' : ''; ?>>X MPLB 2</option>
                    <option value="X_MPLB_13" <?php echo $data['kelas'] === 'X_MPLB_13' ? 'selected' : ''; ?>>X MPLB 13</option>
                    <option value="X_FS_1" <?php echo $data['kelas'] === 'X_FS_1' ? 'selected' : ''; ?>>X FS 1</option>
                    <option value="X_FS_2" <?php echo $data['kelas'] === 'X_FS_2' ? 'selected' : ''; ?>>X FS 2</option>
                    <option value="X_PM_1" <?php echo $data['kelas'] === 'X_PM_1' ? 'selected' : ''; ?>>X PM 1</option>
                    <option value="X_PM_2" <?php echo $data['kelas'] === 'X_PM_2' ? 'selected' : ''; ?>>X PM 2</option>
                    <option value="X_TJKT_1" <?php echo $data['kelas'] === 'X_TJKT_1' ? 'selected' : ''; ?>>X TJKT 1</option>
                    <option value="X_TJKT_2" <?php echo $data['kelas'] === 'X_TJKT_2' ? 'selected' : ''; ?>>X TJKT 2</option>
                    <option value="X_PPLG_1" <?php echo $data['kelas'] === 'X_PPLG_1' ? 'selected' : ''; ?>>X PPLG 1</option>
                    <option value="X_PPLG_2" <?php echo $data['kelas'] === 'X_PPLG_2' ? 'selected' : ''; ?>>X PPLG 2</option>
                    <option value="X_TE_1" <?php echo $data['kelas'] === 'X_TE_1' ? 'selected' : ''; ?>>X TE 1</option>
                    <option value="X_TE_2" <?php echo $data['kelas'] === 'X_TE_2' ? 'selected' : ''; ?>>X TE 2</option>
                    <option value="X_AP_1" <?php echo $data['kelas'] === 'X_AP_1' ? 'selected' : ''; ?>>X AP 1</option>
                    <option value="X_AP_2" <?php echo $data['kelas'] === 'X_AP_2' ? 'selected' : ''; ?>>X AP 2</option>
                    <option value="X_AP_3" <?php echo $data['kelas'] === 'X_AP_3' ? 'selected' : ''; ?>>X AP 3</option>
                    <option value="XI_AKL_1" <?php echo $data['kelas'] === 'XI_AKL_1' ? 'selected' : ''; ?>>XI AKL 1</option>
                    <option value="XI_AKL_2" <?php echo $data['kelas'] === 'XI_AKL_2' ? 'selected' : ''; ?>>XI AKL 2</option>
                    <option value="XI_AKL_3" <?php echo $data['kelas'] === 'XI_AKL_3' ? 'selected' : ''; ?>>XI AKL 3</option>
                    <option value="XI_MPLB_1" <?php echo $data['kelas'] === 'XI_MPLB_1' ? 'selected' : ''; ?>>XI MPLB 1</option>
                    <option value="XI_MPLB_2" <?php echo $data['kelas'] === 'XI_MPLB_2' ? 'selected' : ''; ?>>XI MPLB 2</option>
                    <option value="XI_MPLB_13" <?php echo $data['kelas'] === 'XI_MPLB_13' ? 'selected' : ''; ?>>XI MPLB 13</option>
                    <option value="XI_FS_1" <?php echo $data['kelas'] === 'XI_FS_1' ? 'selected' : ''; ?>>XI FS 1</option>
                    <option value="XI_FS_2" <?php echo $data['kelas'] === 'XI_FS_2' ? 'selected' : ''; ?>>XI FS 2</option>
                    <option value="XI_PM_1" <?php echo $data['kelas'] === 'XI_PM_1' ? 'selected' : ''; ?>>XI PM 1</option>
                    <option value="XI_PM_2" <?php echo $data['kelas'] === 'XI_PM_2' ? 'selected' : ''; ?>>XI PM 2</option>
                    <option value="XI_TJKT_1" <?php echo $data['kelas'] === 'XI_TJKT_1' ? 'selected' : ''; ?>>XI TJKT 1</option>
                    <option value="XI_TJKT_2" <?php echo $data['kelas'] === 'XI_TJKT_2' ? 'selected' : ''; ?>>XI TJKT 2</option>
                    <option value="XI_PPLG_1" <?php echo $data['kelas'] === 'XI_PPLG_1' ? 'selected' : ''; ?>>XI PPLG 1</option>
                    <option value="XI_PPLG_2" <?php echo $data['kelas'] === 'XI_PPLG_2' ? 'selected' : ''; ?>>XI PPLG 2</option>
                    <option value="XI_TE_1" <?php echo $data['kelas'] === 'XI_TE_1' ? 'selected' : ''; ?>>XI TE 1</option>
                    <option value="XI_TE_2" <?php echo $data['kelas'] === 'XI_TE_2' ? 'selected' : ''; ?>>XI TE 2</option>
                    <option value="XI_AP_1" <?php echo $data['kelas'] === 'XI_AP_1' ? 'selected' : ''; ?>>XI AP 1</option>
                    <option value="XI_AP_2" <?php echo $data['kelas'] === 'XI_AP_2' ? 'selected' : ''; ?>>XI AP 2</option>
                    <option value="XI_AP_3" <?php echo $data['kelas'] === 'XI_AP_3' ? 'selected' : ''; ?>>XI AP 3</option>
                    <option value="XII_AKL_1" <?php echo $data['kelas'] === 'XII_AKL_1' ? 'selected' : ''; ?>>XII AKL 1</option>
                    <option value="XII_AKL_2" <?php echo $data['kelas'] === 'XII_AKL_2' ? 'selected' : ''; ?>>XII AKL 2</option>
                    <option value="XII_AKL_3" <?php echo $data['kelas'] === 'XII_AKL_3' ? 'selected' : ''; ?>>XII AKL 3</option>
                    <option value="XII_MPLB_1" <?php echo $data['kelas'] === 'XII_MPLB_1' ? 'selected' : ''; ?>>XII MPLB 1</option>
                    <option value="XII_MPLB_2" <?php echo $data['kelas'] === 'XII_MPLB_2' ? 'selected' : ''; ?>>XII MPLB 2</option>
                    <option value="XII_MPLB_3" <?php echo $data['kelas'] === 'XII_MPLB_3' ? 'selected' : ''; ?>>XII MPLB 3</option>
                    <option value="XII_FS_1" <?php echo $data['kelas'] === 'XII_FS_1' ? 'selected' : ''; ?>>XII FS 1</option>
                    <option value="XII_FS_2" <?php echo $data['kelas'] === 'XII_FS_2' ? 'selected' : ''; ?>>XII FS 2</option>
                    <option value="XII_PM_1" <?php echo $data['kelas'] === 'XII_PM_1' ? 'selected' : ''; ?>>XII PM 1</option>
                    <option value="XII_PM_2" <?php echo $data['kelas'] === 'XII_PM_2' ? 'selected' : ''; ?>>XII PM 2</option>
                    <option value="XII_TJKT_1" <?php echo $data['kelas'] === 'XII_TJKT_1' ? 'selected' : ''; ?>>XII TJKT 1</option>
                    <option value="XII_TJKT_2" <?php echo $data['kelas'] === 'XII_TJKT_2' ? 'selected' : ''; ?>>XII TJKT 2</option>
                    <option value="XII_PPLG_1" <?php echo $data['kelas'] === 'XII_PPLG_1' ? 'selected' : ''; ?>>XII PPLG 1</option>
                    <option value="XII_PPLG_2" <?php echo $data['kelas'] === 'XII_PPLG_2' ? 'selected' : ''; ?>>XII PPLG 2</option>
                    <option value="XII_TE_1" <?php echo $data['kelas'] === 'XII_TE_1' ? 'selected' : ''; ?>>XII TE 1</option>
                    <option value="XII_TE_2" <?php echo $data['kelas'] === 'XII_TE_2' ? 'selected' : ''; ?>>XII TE 2</option>
                    <option value="XII_AP_1" <?php echo $data['kelas'] === 'XII_AP_1' ? 'selected' : ''; ?>>XII AP 1</option>
                    <option value="XII_AP_2" <?php echo $data['kelas'] === 'XII_AP_2' ? 'selected' : ''; ?>>XII AP 2</option>
                    <option value="XII_AP_3" <?php echo $data['kelas'] === 'XII_AP_3' ? 'selected' : ''; ?>>XII AP 3</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="notelp" class="form-label">No Telepon</label>
                <input type="text" class="form-control" name="notelp" id="notelp" value="<?php echo htmlspecialchars($data['notelp']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" class="form-control" name="alamat" id="alamat" value="<?php echo htmlspecialchars($data['alamat']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary" name="update">Update Anggota</button>
            <a href="index.php?page=anggotaperempuan" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
