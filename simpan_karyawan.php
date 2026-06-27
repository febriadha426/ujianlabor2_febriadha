<?php

include('koneksi.php');

$id=$_POST['id_karyawan'];
$nama=$_POST['nama'];
$jabatan=$_POST['id_jabatan'];
$status=$_POST['status'];
$anak=$_POST['jumlah_anak'];

mysqli_query($koneksi,"
INSERT INTO tbl_karyawan_febriadha
VALUES(
'$id',
'$nama',
'$jabatan',
'$status',
'$anak'
)
");

echo "<script>

alert('Data berhasil disimpan');

window.location='karyawan.php';

</script>";

?>