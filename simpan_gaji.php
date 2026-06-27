<?php

include('koneksi.php');



$id_transaksi          = $_POST['id_transaksi'];
$tanggal               = $_POST['tanggal'];
$id_karyawan           = $_POST['id_karyawan'];
$gaji_pokok            = $_POST['gaji_pokok'];
$tunjangan_jabatan     = $_POST['tunjangan_jabatan'];
$jumlah_anak           = $_POST['jumlah_anak'];
$tunjangan_anak        = $_POST['tunjangan_anak'];
$bpjs                  = $_POST['bpjs'];
$total                 = $_POST['total'];




$query=mysqli_query($koneksi,"

INSERT INTO tbl_gaji

(
id_transaksi,
tanggal,
id_karyawan,
gaji_pokok,
tunjangan_jabatan,
jumlah_anak,
tunjangan_anak,
bpjs,
total
)

VALUES

(
'$id_transaksi',
'$tanggal',
'$id_karyawan',
'$gaji_pokok',
'$tunjangan_jabatan',
'$jumlah_anak',
'$tunjangan_anak',
'$bpjs',
'$total'
)

");



if($query){


echo "

<script>

alert('Data penggajian berhasil disimpan');

window.location='transaksi.php';

</script>

";


}else{


echo "

<script>

alert('Data gagal disimpan');

window.location='transaksi_tambah.php';

</script>

";


}


?>