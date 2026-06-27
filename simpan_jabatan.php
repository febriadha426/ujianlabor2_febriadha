<?php

include('koneksi.php');

$id=$_POST['id_jabatan'];
$nama=$_POST['nama_jabatan'];
$gaji=$_POST['gaji_pokok'];
$tunjangan=$_POST['tunjangan_jabatan'];

mysqli_query($koneksi,"
INSERT INTO tbl_jabatan_febriadha
VALUES('$id','$nama','$gaji','$tunjangan')
");

echo "
<script>

alert('Data berhasil disimpan');

window.location='jabatan.php';

</script>

";

?>