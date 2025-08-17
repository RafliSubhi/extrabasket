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

// Menghubungkan ke database
include 'koneksi.php';

// Cek apakah ada ID yang diterima melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk mengambil data berdasarkan ID
    $sql = mysqli_query($koneksi, "SELECT * FROM jadwal WHERE id = '$id'");
    $data = mysqli_fetch_array($sql);

    // Jika data tidak ditemukan, redirect ke halaman utama atau tampilkan pesan error
    if (!$data) {
        echo "Data tidak ditemukan!";
        exit;
    }

    // Proses jika form disubmit
    if (isset($_POST['submit'])) {
        // Ambil nilai input dari form
        $tempat = mysqli_real_escape_string($koneksi, $_POST['tempat']);
        $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
        $waktu = mysqli_real_escape_string($koneksi, $_POST['waktu']);
        $hari = mysqli_real_escape_string($koneksi, $_POST['hari']); // Ambil nilai hari yang dipilih
        
        // Jika gambar baru tidak diunggah, tetap gunakan gambar yang lama
        $imgPath = $data['img'];

        // Validasi jika ada gambar baru yang di-upload
        if (isset($_FILES['img']) && $_FILES['img']['error'] == 0) {
            $imgTmp = $_FILES['img']['tmp_name'];
            $imgName = $_FILES['img']['name'];
            $imgSize = $_FILES['img']['size'];
            $imgExt = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));

            // Batas ukuran file 5 MB (5 * 1024 * 1024 bytes)
            $maxFileSize = 5 * 1024 * 1024;

            // Validasi jenis file gambar
            $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($imgExt, $allowedExt)) {
                echo "Hanya file gambar yang diperbolehkan (jpg, jpeg, png, gif).";
                exit;
            }

            // Validasi ukuran file (maksimal 5 MB)
            if ($imgSize > $maxFileSize) {
                echo "Ukuran file terlalu besar. Maksimal 5 MB.";
                exit;
            }

            // Tentukan lokasi penyimpanan gambar
            $uploadDir = 'Up_jadwal/';
            $imgNewName = uniqid() . '.' . $imgExt;
            $imgPath = $uploadDir . $imgNewName;

            // Pindahkan file gambar yang di-upload ke direktori yang telah ditentukan
            if (move_uploaded_file($imgTmp, $imgPath)) {
                // Jika gambar baru berhasil diunggah, hapus gambar lama dari server
                if ($data['img'] && file_exists($data['img']) && $data['img'] != 'Up_jadwal/default.jpg') {
                    unlink($data['img']); // Menghapus gambar lama
                }
            } else {
                echo "Gagal mengunggah gambar.";
                exit;
            }
        }

        // Update data title, subtitle, dan gambar (imgPath) di database
        $updateQuery = "UPDATE jadwal SET tempat = '$tempat', lokasi = '$lokasi', waktu = '$waktu', hari = '$hari', img = '$imgPath' WHERE id = '$id'";

        if (mysqli_query($koneksi, $updateQuery)) {
            echo "<script>alert('Data berhasil diperbarui!'); window.location.href = 'index.php?page=jadwal';</script>";
        } else {
            echo "Gagal memperbarui data: " . mysqli_error($koneksi);
        }
    }
} else {
    echo "ID tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal | Admin</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Jadwal</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="tempat" class="form-label">Tempat</label>
                <input type="text" class="form-control" id="tempat" name="tempat" value="<?php echo htmlspecialchars($data['tempat']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi</label>
                <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($data['lokasi']); ?>" required>
            </div>

            <!-- Dropdown untuk memilih hari -->
            <div class="mb-3">
                <label for="hari" class="form-label">Hari</label>
                <select class="form-select" name="hari" id="hari" required>
                    <option value="">Pilih Hari</option>
                    <option value="senin" <?php echo $data['hari'] == 'senin' ? 'selected' : ''; ?>>Senin</option>
                    <option value="selasa" <?php echo $data['hari'] == 'selasa' ? 'selected' : ''; ?>>Selasa</option>
                    <option value="rabu" <?php echo $data['hari'] == 'rabu' ? 'selected' : ''; ?>>Rabu</option>
                    <option value="kamis" <?php echo $data['hari'] == 'kamis' ? 'selected' : ''; ?>>Kamis</option>
                    <option value="jum'at" <?php echo $data['hari'] == "jum'at" ? 'selected' : ''; ?>>Jum'at</option>
                    <option value="sabtu" <?php echo $data['hari'] == 'sabtu' ? 'selected' : ''; ?>>Sabtu</option>
                    <option value="minggu" <?php echo $data['hari'] == 'minggu' ? 'selected' : ''; ?>>Minggu</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="waktu" class="form-label">Waktu</label>
                <input type="time" class="form-control" id="waktu" name="waktu" value="<?php echo htmlspecialchars($data['waktu']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="img" class="form-label">Kosongkan jika tidak ingin mengubah !</label>
                <input type="file" class="form-control" id="img" name="img" accept="image/*">
            </div>

            <!-- Preview image -->
            <?php if (!empty($data['img']) && $data['img'] != 'Up_jadwal/default.jpg'): ?>
                <div class="mb-3">
                    <label for="img" class="form-label">Current Image</label>
                    <img src="<?php echo $data['img']; ?>" alt="Current Image" width="300">
                </div>
            <?php endif; ?>

            <button type="submit" name="submit" class="btn btn-success">Update</button>
            <a href="index.php?page=jadwal" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
