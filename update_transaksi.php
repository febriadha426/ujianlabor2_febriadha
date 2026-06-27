<?php

include('koneksi.php');


$id_transaksi = $_POST['id_transaksi'];
$tanggal = $_POST['tanggal'];
$id_karyawan = $_POST['id_karyawan'];
$tunjangan_anak = $_POST['tunjangan_anak'];
$bpjs = $_POST['bpjs'];
$total_pendapatan = $_POST['total_pendapatan'];



$query = mysqli_query($koneksi,"

UPDATE tbl_transaksi_febriadha

SET

tanggal='$tanggal',

id_karyawan='$id_karyawan',

tunjangan_anak='$tunjangan_anak',

bpjs='$bpjs',

total_pendapatan='$total_pendapatan'


WHERE id_transaksi='$id_transaksi'

");



if($query){


echo "

<script>

alert('Data transaksi berhasil diubah');

window.location='transaksi.php';

</script>

";


}else{


echo "

<script>

alert('Data transaksi gagal diubah');

window.location='edit_transaksi.php?id=$id_transaksi';

</script>

";


}


?>