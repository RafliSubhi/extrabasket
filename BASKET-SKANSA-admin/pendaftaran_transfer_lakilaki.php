<?php 
// koneksi.php harus dimasukkan untuk koneksi database
include 'koneksi.php';

if (isset($_GET['id'])) {
    $nis = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Cek apakah NIS sudah ada di tabel anggota_lakilaki
    $check_query = "SELECT * FROM anggota_lakilaki WHERE nis='$nis'";
    $check_result = mysqli_query($koneksi, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo '
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f0f0; /* Warna latar belakang halaman */
        }
        .box {
            background-color: tomato; /* Warna latar belakang box */
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            font-size: 24px; /* Ukuran font lebih besar */
        }
        .back-button {
            margin-top: 20px;
            padding: 10px 20px;
            border: 2px solid #000; /* Border untuk tombol */
            border-radius: 5px;
            background-color: #fff; /* Warna latar belakang tombol */
            cursor: pointer;
            text-decoration: none;
            color: #000;
            font-size: 18px; /* Ukuran font tombol */
        }
        .back-button:hover {
            background-color: #f0f0f0; /* Efek hover */
        }
    </style>
</head>
<body>

<div class="box">
    <center><b>NIS sudah digunakan.</b></center>
</div>

<a href="index.php?page=pendaftaranlakilaki" class="back-button">Kembali ke Menu Sebelumnya</a>

</body>
</html>
';
    } else {
        // Ambil data dari tabel pendaftaran
        $query = "SELECT * FROM pendaftaran_lakilaki WHERE nis='$nis'";
        $hasil = mysqli_query($koneksi, $query);
        
        if (mysqli_num_rows($hasil) > 0) {
            $data = mysqli_fetch_assoc($hasil);

            // Masukkan data ke tabel anggota_lakilaki
            $insert_query = "INSERT INTO anggota_lakilaki (nis, nama, kelas, notelp, alamat) VALUES (
                '" . mysqli_real_escape_string($koneksi, $data['nis']) . "', 
                '" . mysqli_real_escape_string($koneksi, $data['nama']) . "', 
                '" . mysqli_real_escape_string($koneksi, $data['kelas']) . "', 
                '" . mysqli_real_escape_string($koneksi, $data['notelp']) . "', 
                '" . mysqli_real_escape_string($koneksi, $data['alamat']) . "'
            )";

            if (mysqli_query($koneksi, $insert_query)) {
                // Setelah berhasil, hapus data dari tabel pendaftaran
                $delete_query = "DELETE FROM pendaftaran_lakilaki WHERE nis='$nis'";
                mysqli_query($koneksi, $delete_query);

                // Redirect ke halaman utama atau kembali ke tabel
                header("Location: index.php?page=pendaftaranlakilaki&message=Data berhasil dipindahkan");
                exit();
            } else {
                echo "Kesalahan: " . mysqli_error($koneksi);
            }
        } else {
            echo "Data tidak ditemukan.";
        }
    }
} else {
    echo "ID tidak diberikan.";
}
?>
