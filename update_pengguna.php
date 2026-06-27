<?php
include('koneksi.php');

$id        = $_POST['id_user'];
$username  = $_POST['user_name'];
$email     = $_POST['email'];
$password  = $_POST['password'];

$query = mysqli_query($koneksi,"
UPDATE tbl_user_febriadha
SET
    user_name='$username',
    email='$email',
    password='$password'
WHERE Id_user='$id'
");

if($query){
    echo "<script>
            alert('Data berhasil diubah');
            window.location='pengguna.php';
          </script>";
}else{
    echo "<script>
            alert('Data gagal diubah');
            window.location='edit_pengguna.php?id=$id';
          </script>";
}
?>