<?php
// Menyertakan file koneksi
include('koneksi.php');

// Query untuk mengambil semua data dari tabel pesan
$sql = "SELECT * FROM pesan ORDER BY tanggal DESC";
$result = $koneksi->query($sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Data Pesan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEJ3QX1+zj0p5cExD+7BPlwCkz7e/lk0hFmrVV9g1TjT6B1QXslQ/k9mNj2z6" crossorigin="anonymous">
    <style>
        /* CSS tambahan untuk responsivitas dan styling tabel */
        .table-wrapper {
            max-height: 400px;
            overflow-y: auto;
            padding-bottom: 35px;
        }

        .table th,
        .table td {
            white-space: nowrap;
        }

        /* Menyempitkan kolom No. */
        .table th:first-child,
        .table td:first-child {
            width: 50px;
            /* Menentukan lebar kolom No. */
            text-align: center;
        }

        /* Membuat kolom Pesan lebih lebar dan bisa scroll jika panjang */
        .table td:nth-child(4) {
            max-height: 100px;
            /* Menetapkan tinggi maksimal untuk kolom Pesan */
            overflow-y: auto;
            /* Mengaktifkan scroll vertikal jika isi terlalu panjang */
            display: block;
            /* Membuat kolom Pesan menjadi block agar bisa scroll */
            white-space: normal;
            /* Memastikan pesan terformat dengan normal dan bisa lebih panjang */
        }

        @media (max-width: 768px) {

            .table th,
            .table td {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <h2>Data Pesan</h2>

        <!-- Tabel Data Pesan -->
        <div class="table-wrapper">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>No.</th> <!-- Ganti # menjadi No. -->
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th> <!-- Kolom Pesan -->
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php
                        // Menambahkan variabel untuk nomor urut
                        $no = 1;
                        while ($row = $result->fetch_assoc()):
                        ?>
                            <tr>
                                <!-- Menampilkan nomor urut di kolom pertama -->
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <div class="pesan-text"><?php echo htmlspecialchars($row['pesan']); ?></div>
                                </td>
                                <td><?php echo $row['tanggal']; ?></td>
                                <td>
                                    <a href="pesan_hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada pesan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- CDN JQUERY -->
    <script src="jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>