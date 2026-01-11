<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            width: 100%;
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        h2 {
            color: #333;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #777;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="date"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .btn {
            flex: 1;
            padding: 14px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        
        .btn-kembali {
            background-color: #f5f5f5;
            color: #555;
            border: 2px solid #e0e0e0;
        }
        
        .btn-kembali:hover {
            background-color: #e0e0e0;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>➕ Tambah Data Siswa</h2>
            <p class="subtitle">Isi form di bawah untuk menambahkan data siswa baru</p>
        </div>
        
        <?php
        require_once('koneksi.php');
        
        // cek apabila user klik tambah
        if (isset($_POST['tambah'])) {
            $nama = $_POST['nama'];
            $nis = $_POST['nis'];
            $umur = $_POST['umur'];
            $tanggal_lahir = $_POST['tanggal_lahir'];
            $email = $_POST['email'];
            
            $query = mysqli_query($koneksi, "INSERT INTO tabel_siswa (nama_siswa, nis, umur, tanggal_lahir, email) VALUES('$nama','$nis','$umur','$tanggal_lahir','$email')");
            
            // cek query berhasil atau gagal
            if ($query) {
                echo "<div class='alert alert-success'>
                        ✅ Data berhasil ditambahkan!
                      </div>
                      <script>
                        setTimeout(function() {
                            window.location.href = 'data-siswa.php';
                        }, 1500);
                      </script>";
            } else {
                echo "<div class='alert alert-error'>
                        ❌ Data gagal ditambahkan! Error: " . mysqli_error($koneksi) . "
                      </div>";
            }
        }
        ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>📝 Nama Siswa:</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-group">
                <label>🔢 NIS (Nomor Induk Siswa):</label>
                <input type="text" name="nis" placeholder="Masukkan NIS" required>
            </div>
            <div class="form-group">
                <label>👤 Umur:</label>
                <input type="number" name="umur" placeholder="Masukkan umur" min="1" max="100" required>
            </div>
            <div class="form-group">
                <label>📅 Tanggal Lahir:</label>
                <input type="date" name="tanggal_lahir" required>
            </div>
            <div class="form-group">
                <label>📧 Email:</label>
                <input type="email" name="email" placeholder="contoh@email.com" required>
            </div>
            <div class="btn-group">
                <button type="submit" name="tambah" class="btn btn-submit">
                    💾 Simpan Data
                </button>
                <a href="data-siswa.php" class="btn btn-kembali">
                    ↩️ Kembali
                </a>
            </div>
        </form>
    </div>
</body>
</html>