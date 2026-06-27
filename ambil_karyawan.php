<?php

include('koneksi.php');


$id=$_GET['id'];



$query=mysqli_query($koneksi,"

SELECT

k.nama,

k.status,

k.jumlah_anak,

j.nama_jabatan AS jabatan,

j.gaji_pokok AS gaji,

j.tunjangan_jabatan AS tunjangan


FROM tbl_karyawan_febriadha k


JOIN tbl_jabatan_febriadha j

ON k.id_jabatan=j.id_jabatan


WHERE k.id_karyawan='$id'


");



$data=mysqli_fetch_assoc($query);



echo json_encode($data);


?>