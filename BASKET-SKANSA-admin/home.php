<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Home | Admin</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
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
        <h2 class="mb-4">Atur Home</h2>

        <?php
        // Menghubungkan ke database
        include 'koneksi.php';

        // Function untuk menampilkan tabel
        function displayTable($tableName, $koneksi) {
            $sql = mysqli_query($koneksi, "SELECT * FROM $tableName");
            ?>
            <h4><?php echo ucfirst($tableName); ?></h4>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light text-center">
                        <tr>
                            <th scope="col">NO</th>
                            <th scope="col">Title</th>
                            <th scope="col">Subtitle</th>
                            <th scope="col">Image</th>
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
                                <td><?php echo htmlspecialchars($data['title']); ?></td>
                                <td><?php echo htmlspecialchars($data['subtitle']); ?></td>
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

        <!-- Tampilkan Tabel Home1, Home2, dan Home3 -->
        <?php
        displayTable('home1', $koneksi);
        displayTable('home2', $koneksi);
        displayTable('home3', $koneksi);
        ?>
    </div>
    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- CDN JQUERY -->
    <script src="jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
