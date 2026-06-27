<?php
include('koneksi.php');

$id_user   = $_POST['id_user'];
$user_name = $_POST['user_name'];
$email     = $_POST['email'];
$password  = $_POST['password'];

// Simpan data ke database
$query = mysqli_query($koneksi, "INSERT INTO tbl_user_febriadha
(Id_user, user_name, email, password)
VALUES
('$id_user', '$user_name', '$email', '$password')");

// Cek berhasil atau gagal
if($query){
    echo "<script>
            alert('Data pengguna berhasil disimpan');
            window.location='pengguna.php';
          </script>";
}else{
    echo "<script>
            alert('Data pengguna gagal disimpan');
            window.location='tambah_pengguna.php';
          </script>";
}
?>