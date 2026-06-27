<?php
$host = "localhost";
$user = "root";
$pass = "";
$nama_db = "db_ujianlab_febriadha_013_2"; 
$koneksi = mysqli_connect($host, $user, $pass, $nama_db);


if (!$koneksi) {
    die("Koneksi dengan database gagal: " . mysqli_connect_error());
}
// else {
//     echo "Koneksi berhasil!";
// }
?>