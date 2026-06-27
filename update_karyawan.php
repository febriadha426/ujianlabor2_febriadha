<?php

include('koneksi.php');

$id=$_POST['id_karyawan'];

$nama=$_POST['nama'];

$jabatan=$_POST['id_jabatan'];

$status=$_POST['status'];

$anak=$_POST['jumlah_anak'];

mysqli_query($koneksi,"
UPDATE tbl_karyawan_febriadha

SET

nama='$nama',

id_jabatan='$jabatan',

status='$status',

jumlah_anak='$anak'

WHERE id_karyawan='$id'

");

echo "<script>

alert('Data berhasil diubah');

window.location='karyawan.php';

</script>";

?>