<?php

include('koneksi.php');


$id_transaksi = $_POST['id_transaksi'];
$tanggal = $_POST['tanggal'];
$id_karyawan = $_POST['id_karyawan'];
$tunjangan_anak = $_POST['tunjangan_anak'];
$bpjs = $_POST['bpjs'];
$total_pendapatan = $_POST['total'];



$query = mysqli_query($koneksi,"

INSERT INTO tbl_transaksi_febriadha

(
id_transaksi,
tanggal,
id_karyawan,
tunjangan_anak,
bpjs,
total_pendapatan
)

VALUES

(
'$id_transaksi',
'$tanggal',
'$id_karyawan',
'$tunjangan_anak',
'$bpjs',
'$total_pendapatan'
)

");



if($query){

echo "

<script>

alert('Data transaksi berhasil disimpan');

window.location='transaksi.php';

</script>

";

}else{


echo "

<script>

alert('Data gagal disimpan');

window.history.back();

</script>

";


}


?>