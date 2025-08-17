<?php
// Menyertakan file koneksi.php
include('koneksi.php');  // Pastikan pathnya benar jika file koneksi.php ada di folder berbeda

// Menentukan query berdasarkan input pencarian jadwal
if (isset($_POST['btncari_jadwal']) && !empty($_POST['pencarian_jadwal'])) {
    $pencarian_jadwal = mysqli_real_escape_string($koneksi, $_POST['pencarian_jadwal']);
    $sql_jadwal = mysqli_query($koneksi, "SELECT * FROM jadwal WHERE tempat LIKE '%$pencarian_jadwal%'");
} else {
    $sql_jadwal = mysqli_query($koneksi, "SELECT * FROM jadwal");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Lokasi | Admin</title>
    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <!-- FONT-AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.cdnfonts.com/css/nirvana" rel="stylesheet">
</head>

<style>
    .container {
        padding-bottom: 35px;
    }
</style>

<body>
    <div class="container mt-2">
        <!-- Data Jadwal -->
        <h2 class="mb-4 mt-5">Data Jadwal</h2>
        <!-- Tabel Data Jadwal -->
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light text-center">
                    <tr>
                        <th scope="col">NO</th>
                        <th scope="col">Img</th>
                        <th scope="col">Tempat</th>
                        <th scope="col">Lokasi</th>
                        <th scope="col">Hari</th>
                        <th scope="col">Waktu</th>
                        <th scope="col">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no_jadwal = 1;

                    while ($data_jadwal = mysqli_fetch_array($sql_jadwal)) {
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $no_jadwal++; ?></td>
                            <td><img src="<?php echo htmlspecialchars($data_jadwal['img']); ?>" alt="Image" width="50"></td>
                            <td><?php echo htmlspecialchars($data_jadwal['tempat']); ?></td>
                            <td><?php echo htmlspecialchars($data_jadwal['lokasi']); ?></td>
                            <td><?php echo htmlspecialchars($data_jadwal['hari']); ?></td>
                            <td><?php echo htmlspecialchars($data_jadwal['waktu']); ?></td>
                            <td class="text-center">
                                <a href="jadwal_edit.php?id=<?php echo $data_jadwal['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="jadwal_hapus.php?id=<?php echo $data_jadwal['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin akan menghapus data?');">Hapus</a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <a href="jadwal_tambah.php" class="btn btn-primary" role="button">Tambah Jadwal</a>
    </div>

    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- CDN JQUERY -->
    <script src="jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
