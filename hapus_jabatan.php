<?php

include('koneksi.php');

$id=$_GET['id'];

mysqli_query($koneksi,"
DELETE FROM tbl_jabatan_febriadha
WHERE id_jabatan='$id'
");

echo "

<script>

alert('Data berhasil dihapus');

window.location='jabatan.php';

</script>

";

?>