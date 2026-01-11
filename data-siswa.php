<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - CRUD PHP Native</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #667eea;
        }
        
        h2 {
            color: #333;
            font-size: 32px;
            font-weight: 700;
        }
        
        .btn {
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn-tambah {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-tambah:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 8px 16px;
            font-size: 13px;
        }
        
        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 172, 254, 0.4);
        }
        
        .btn-hapus {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 8px 16px;
            font-size: 13px;
        }
        
        .btn-hapus:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245, 87, 108, 0.4);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
        }
        
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }
        
        td {
            border-bottom: 1px solid #f0f0f0;
            color: #555;
        }
        
        tr:hover {
            background-color: #f8f9ff;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        .aksi {
            display: flex;
            gap: 8px;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📚 Data Siswa</h2>
            <a href="tambah.php" class="btn btn-tambah">
                <span>➕</span> Tambah Data Baru
            </a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Umur</th>
                    <th>Email</th>
                    <th style="width: 180px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // memanggil data table dari database
                require_once('koneksi.php');
                $data = mysqli_query($koneksi, "SELECT * FROM tabel_siswa");
                
                // cek apakah ada data
                if(mysqli_num_rows($data) > 0) {
                    // tampilkan data siswa
                    $i = 1;
                    while($siswa=mysqli_fetch_assoc($data)) : ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><strong><?= $siswa['nama_siswa']; ?></strong></td>
                        <td><?= $siswa['nis']; ?></td>
                        <td><?= $siswa['umur']; ?> tahun</td>
                        <td><?= $siswa['email']; ?></td>
                        <td>
                            <div class="aksi">
                                <a href="edit.php?id_siswa=<?= $siswa['id_siswa']; ?>" class="btn btn-edit">
                                    ✏️ Edit
                                </a>
                                <a href="hapus.php?id=<?= $siswa['id_siswa']; ?>" class="btn btn-hapus" onclick="return confirm('⚠️ Yakin ingin menghapus data <?= $siswa['nama_siswa']; ?>?')">
                                    🗑️ Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile;
                } else { ?>
                    <tr>
                        <td colspan="6" class="no-data">
                            📭 Belum ada data siswa. Silakan tambah data baru!
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>