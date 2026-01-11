<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            margin-top: 0;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
        }
        .btn-submit {
            background-color: #4CAF50;
            color: white;
        }
        .btn-kembali {
            background-color: #757575;
            color: white;
        }
        .btn:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Data Siswa</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label>Nama Siswa:</label>
                <input type="text" name="nama" required>
            </div>
            <div class="form-group">
                <label>NIS:</label>
                <input type="text" name="nis" required>
            </div>
            <div class="form-group">
                <label>Tanggal Lahir:</label>
                <input type="text" name="tanggal_lahir" placeholder="YYYY-MM-DD" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <button type="submit" name="tambah" class="btn btn-submit">Simpan</button>
            <a href="data-siswa.php" class="btn btn-kembali">Kembali</a>
        </form>
    </div>
</body>
</html>

<?php
var_dump($_POST);
require_once('koneksi.php');
// cek apabila user klik tambah
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $nis = $_POST['nis'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $email = $_POST['email'];
    
    $query = mysqli_query($koneksi, "INSERT INTO siswa VALUES('',$nama','$nis',
    '$tanggal_lahir','$email')");
    
    // cek query berhasil atau gagal
    if ($query) {
        echo "data berhasil ditambahkan";
    } else {
        echo "data gagal ditambahkan";
    }
}
?>