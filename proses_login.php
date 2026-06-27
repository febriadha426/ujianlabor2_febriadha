<?php
session_start();
include('koneksi.php');

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM tbl_user_febriadha
WHERE email='$email' AND password='$password'");

if(mysqli_num_rows($query) > 0){

    $data = mysqli_fetch_assoc($query);

    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['user_name'] = $data['user_name'];

    header("Location: home.php");
    exit();

}else{

    echo "<script>
            alert('Email dan Password Salah!');
            window.location='index.php';
          </script>";
}
?>