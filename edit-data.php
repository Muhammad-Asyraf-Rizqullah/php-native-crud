<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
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
            background-color: #2196F3;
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
        <h2>Edit Data Siswa</h2>
        
        <?php
        require_once('koneksi.php');
        $id = $_GET['id_siswa'];
        // ambil data siswa berdasarkan id
        $data = mysqli_query($koneksi, "SELECT * FROM tabel_siswa WHERE id_siswa = '$id'");
        $siswa = mysqli_fetch_assoc($data);
        ?>
        
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?= $siswa['id_siswa']; ?>">
            <div class="form-group">
                <label>Nama Siswa:</label>
                <input type="text" name="nama" value="<?= $siswa['nama_siswa']; ?>" required>
            </div>
            <div class="form-group">
                <label>NIS:</label>
                <input type="text" name="nis" value="<?= $siswa['nis']; ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal Lahir:</label>
                <input type="text" name="tanggal_lahir" value="<?= $siswa['tanggal_lahir']; ?>" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?= $siswa['email']; ?>" required>
            </div>
            <button type="submit" name="edit" class="btn btn-submit">Update</button>
            <a href="data-siswa.php" class="btn btn-kembali">Kembali</a>
        </form>
    </div>
</body>
</html>

<?php
require_once('koneksi.php');
$id = $_GET['id_siswa'];
// cek apabila user klik edit
if (isset($_POST['edit'])) {
    $nama = $_POST['nama'];
    $nis = $_POST['nis'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $email = $_POST['email'];
    
    $query = mysqli_query($koneksi,"UPDATE  siswa SET 
    nama = '$nama', nis ='$nis',
    tanggal_lahir = '$tanggal_lahir', email ='$email'
    WHERE id_siswa = '$id'"
    );
    
    // cek query berhasil atau gagal
    if ($query) {
        echo "data berhasil diubah";
    } else {
        echo "data gagal diubah";
    }
}
?>