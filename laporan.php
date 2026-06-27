<?php

include('koneksi.php');

?>

<!DOCTYPE html>
<html>

<head>

<title>Laporan Penggajian</title>

<style>

*{
    font-family:Trebuchet MS, Arial;
    box-sizing:border-box;
}


body{
    margin:0;
    background:#fff;
}


.container{
    width:95%;
    margin:20px auto;
}


.form-box{
    border:1px solid #000;
    padding:15px;
    min-height:400px;
}


.title{
    font-size:18px;
    font-weight:bold;
    margin-bottom:20px;
}


table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}


table th{

    background:#7daeea;
    border:1px solid #000;
    padding:8px;
    text-align:center;

}


table td{

    border:1px solid #000;
    padding:8px;
    text-align:center;

}


.btn{

    padding:6px 22px;
    border:2px solid #000;
    border-radius:20px;
    background:#fff;
    font-weight:bold;
    cursor:pointer;

}


.btn:hover{

    background:#7daeea;

}



.footer{

    margin-top:20px;
    text-align:center;
    background:#d9d9d9;
    border-top:1px solid #000;
    padding:8px;

}

</style>


</head>


<body>


<?php include('menu.php'); ?>


<div class="container">


<div class="form-box">


<div class="title">

Laporan Penggajian Karyawan

</div>



<button class="btn" onclick="window.print()">

Cetak Laporan

</button>



<table>


<tr>

<th>No</th>

<th>ID Transaksi</th>

<th>Tanggal</th>

<th>Nama Karyawan</th>

<th>Jabatan</th>

<th>Gaji Pokok</th>

<th>Tunjangan Jabatan</th>

<th>Tunjangan Anak</th>

<th>BPJS</th>

<th>Total Pendapatan</th>

</tr>



<?php


$no=1;



$query=mysqli_query($koneksi,"

SELECT


t.id_transaksi,

t.tanggal,

t.tunjangan_anak,

t.bpjs,

t.total_pendapatan,


k.nama,


j.nama_jabatan,

j.gaji_pokok,

j.tunjangan_jabatan



FROM tbl_transaksi_febriadha t



JOIN tbl_karyawan_febriadha k

ON t.id_karyawan=k.id_karyawan



JOIN tbl_jabatan_febriadha j

ON k.id_jabatan=j.id_jabatan



ORDER BY t.id_transaksi ASC


");



while($data=mysqli_fetch_assoc($query)){


?>


<tr>


<td>

<?= $no++; ?>

</td>



<td>

<?= $data['id_transaksi']; ?>

</td>



<td>

<?= $data['tanggal']; ?>

</td>



<td>

<?= $data['nama']; ?>

</td>



<td>

<?= $data['nama_jabatan']; ?>

</td>



<td>

Rp <?= number_format($data['gaji_pokok']); ?>

</td>



<td>

Rp <?= number_format($data['tunjangan_jabatan']); ?>

</td>



<td>

Rp <?= number_format($data['tunjangan_anak']); ?>

</td>



<td>

Rp <?= number_format($data['bpjs']); ?>

</td>



<td>

Rp <?= number_format($data['total_pendapatan']); ?>

</td>



</tr>


<?php

}

?>


</table>


</div>



<div class="footer">

Copyright@FebriAdha_013

</div>


</div>


</body>


</html>