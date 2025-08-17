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
require "koneksi.php";

// Fetch the existing data when editing
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM tbpemegang WHERE id = '$id'");
    $data = mysqli_fetch_array($query);
}

// Update data
if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $alamat = $_POST['alamat'];
    $notelp = $_POST['notelp'];
    $password = $_POST['password'];

    // Check if the password is being changed
    if (empty($password)) {
        // If password is not changed, keep the old password
        $password = $data['password'];
    } else {
        // Hash the new password if it's being updated
        $password = md5($password);
    }

    // Update query - make sure to include notelp, even if password isn't updated
    $query = mysqli_query($koneksi, "UPDATE tbpemegang SET username = '$username', alamat = '$alamat', notelp = '$notelp', password = '$password' WHERE id = '$id'");

    if ($query) {
        // Redirect after successful update
        header("Location: index.php?page=pemegang");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal mengupdate data.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemegang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 40px;
        }
        .form-container {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .form-container h2 {
            color: #003366;
        }
    </style>
</head>
<body>

<div class="container form-container">
    <h2>Edit Pemegang</h2>
    <form method="POST" action="">
        <div class="form-group mb-3">
            <label for="username">Username Pemegang:</label>
            <input type="text" name="username" class="form-control" id="username" value="<?php echo $data['username']; ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="alamat">Alamat:</label>
            <input type="text" name="alamat" class="form-control" id="alamat" value="<?php echo $data['alamat']; ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="notelp">No. Telepon:</label>
            <input type="text" name="notelp" class="form-control" id="notelp" value="<?php echo $data['notelp']; ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="password">Ubah Password:</label>
            <!-- Make sure the password field is blank if no previous password is set -->
            <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan password baru jika ingin mengganti">
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="index.php?page=pemegang" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>

</body>
</html>
