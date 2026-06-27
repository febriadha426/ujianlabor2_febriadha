<?php

include('koneksi.php');

?>

<!DOCTYPE html>
<html>

<head>

<title>Data Transaksi Penggajian</title>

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
    text-decoration:none;
    color:#000;

}


.btn:hover{

    background:#7daeea;

}


.footer{

    margin-top:20px;
    text-align:center;
    background:#d9d9d9;
    padding:8px;
    border-top:1px solid #000;

}

</style>

</head>


<body>


<?php include('menu.php'); ?>


<div class="container">


<div class="form-box">


<b>Data Transaksi Penggajian</b>


<br><br>


<a href="tambah_transaksi.php" class="btn">
Tambah Transaksi
</a>


<br><br>



<table>


<tr>

<th>No</th>
<th>ID Transaksi</th>
<th>Tanggal</th>
<th>Nama Karyawan</th>
<th>Jabatan</th>
<th>Gaji Pokok</th>
<th>Total Pendapatan</th>
<th>Aksi</th>

</tr>



<?php


$no=1;


$data=mysqli_query($koneksi,"

SELECT

t.id_transaksi,
t.tanggal,
t.total_pendapatan,

k.nama,

j.nama_jabatan,
j.gaji_pokok


FROM tbl_transaksi_febriadha t


JOIN tbl_karyawan_febriadha k

ON t.id_karyawan = k.id_karyawan


JOIN tbl_jabatan_febriadha j

ON k.id_jabatan = j.id_jabatan


ORDER BY t.id_transaksi ASC


");



while($d=mysqli_fetch_assoc($data)){


?>


<tr>


<td>
<?= $no++; ?>
</td>


<td>
<?= $d['id_transaksi']; ?>
</td>


<td>
<?= $d['tanggal']; ?>
</td>


<td>
<?= $d['nama']; ?>
</td>


<td>
<?= $d['nama_jabatan']; ?>
</td>


<td>
Rp <?= number_format($d['gaji_pokok']); ?>
</td>


<td>
Rp <?= number_format($d['total_pendapatan']); ?>
</td>


<td>


<a class="btn"
href="edit_transaksi.php?id=<?= $d['id_transaksi']; ?>">

Edit

</a>


<a class="btn"
href="hapus_transaksi.php?id=<?= $d['id_transaksi']; ?>"
onclick="return confirm('Hapus data transaksi?')">

Hapus

</a>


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