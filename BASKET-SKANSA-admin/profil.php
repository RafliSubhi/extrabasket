<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Profil | Admin</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<style>
    .container {
        padding-bottom: 35px;
    }
</style>

<body>
    <div class="container mt-2">
        <h2 class="mb-4">Atur Profil</h2>

        <?php
        // Menghubungkan ke database
        include 'koneksi.php';

        // Function untuk menampilkan tabel
        function displayTable($tableName, $koneksi)
        {
            $sql = mysqli_query($koneksi, "SELECT * FROM $tableName");
        ?>
            <h4><?php echo ucfirst($tableName); ?></h4>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light text-center">
                        <tr>
                            <th scope="col">NO</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Notelp</th>
                            <th scope="col">Img</th>
                            <th scope="col">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($data = mysqli_fetch_array($sql)) {
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($data['nama']); ?></td>
                                <td><?php echo htmlspecialchars($data['notelp']); ?></td>
                                <td><img src="<?php echo htmlspecialchars($data['img']); ?>" alt="Image" width="50"></td>
                                <td class="text-center">
                                    <!-- Tautkan ke halaman edit yang sesuai dengan tabel -->
                                    <a href="<?php echo $tableName . '_edit.php?id=' . $data['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <?php
        }
        ?>

        <!-- Tampilkan Tabel Ketua, Wakil1, Wakil2, Sekre1, Sekre2, Bendahara1, Bendahara2, Humas1, Humas2, Peralatan1, Peralatan2 -->
        <?php
        displayTable('pembina1', $koneksi);
        displayTable('pembina2', $koneksi);
        displayTable('ketua', $koneksi);
        displayTable('wakil1', $koneksi);
        displayTable('wakil2', $koneksi);
        displayTable('sekre1', $koneksi);
        displayTable('sekre2', $koneksi);
        displayTable('bendahara1', $koneksi);
        displayTable('bendahara2', $koneksi);
        displayTable('humas1', $koneksi);
        displayTable('humas2', $koneksi);
        displayTable('peralatan1', $koneksi);
        displayTable('peralatan2', $koneksi);
        ?>
        <h2 class="mb-4">Sejarah</h2>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-light text-center">
            <tr>
                <th scope="col">NO</th>
                <th scope="col">Text</th>
                <th scope="col">Opsi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Menghubungkan ke database
            include 'koneksi.php'; // Pastikan file koneksi.php ada dan valid
            // Pastikan koneksi dan query sudah benar
            $sql = mysqli_query($koneksi, "SELECT * FROM sejarah"); // Ganti 'your_table_name' dengan nama tabel yang benar
            $no = 1;

            // Loop untuk menampilkan data
            while ($data = mysqli_fetch_array($sql)) {
            ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($data['text']); ?></td>
                    <td class="text-center">
                        <a href="sejarah_edit.php?id=<?php echo $data['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>
    </div>

    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- CDN JQUERY -->
    <script src="jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>