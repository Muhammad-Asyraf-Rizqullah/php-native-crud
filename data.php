<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin: 2px;
        }
        .btn-tambah {
            background-color: #4CAF50;
            color: white;
            margin-bottom: 15px;
        }
        .btn-edit {
            background-color: #2196F3;
            color: white;
        }
        .btn-hapus {
            background-color: #f44336;
            color: white;
        }
        .btn:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <h2>Data Siswa</h2>
    <a href="tambah.php" class="btn btn-tambah">+ Tambah Data</a>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Umur</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // memanggil data table dari database
            require_once('koneksi.php');
            $data = mysqli_query($koneksi, "SELECT * FROM tabel_siswa");
            
            // tampilkan data siswa
            while($siswa=mysqli_fetch_assoc($data)) : ?>
            <tr>
                <td><?= isset($i) ? ++$i : $i=1; ?></td>
                <td><?= $siswa['nama_siswa']; ?></td>
                <td><?= $siswa['umur']; ?></td>
                <td><?= $siswa['email']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $siswa['id_siswa']; ?>" class="btn btn-edit">Edit</a>
                    <a href="hapus.php?id=<?= $siswa['id_siswa']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>