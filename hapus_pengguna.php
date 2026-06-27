<?php
include('koneksi.php');

$id = $_GET['id'];

// Hapus data berdasarkan Id_user
$query = mysqli_query($koneksi, "DELETE FROM tbl_user_febriadha WHERE Id_user='$id'");

if($query){
    echo "<script>
            alert('Data pengguna berhasil dihapus');
            window.location='pengguna.php';
          </script>";
}else{
    echo "<script>
            alert('Data pengguna gagal dihapus');
            window.location='pengguna.php';
          </script>";
}
?>