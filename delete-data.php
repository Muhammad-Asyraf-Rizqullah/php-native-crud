<?php
require_once('koneksi.php');
//cek apakah ada id yang dikirim
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = mysqli_query($koneksi,"DELETE FROM siswa WHERE id_siswa = '$id'");
    
    // jika data berhasil di hapus
    if($query) {
        echo "<script>
        alert('Data berhasil di hapus.');
        window.location.href= 'data-siswa.php';
        </script>";
    }
    
} else {
    echo "<script>
    alert('Data id tidak ada.');
    window.location.href= 'data-siswa.php';
    </script>";
}
?>