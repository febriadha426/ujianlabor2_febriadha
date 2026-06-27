<?php

include('koneksi.php');

$id=$_GET['id'];


$data=mysqli_fetch_assoc(mysqli_query($koneksi,"

SELECT

t.*,

k.nama,
k.jumlah_anak,

j.nama_jabatan,
j.gaji_pokok,
j.tunjangan_jabatan


FROM tbl_transaksi_febriadha t


JOIN tbl_karyawan_febriadha k

ON t.id_karyawan=k.id_karyawan


JOIN tbl_jabatan_febriadha j

ON k.id_jabatan=j.id_jabatan


WHERE t.id_transaksi='$id'

"));


?>


<!DOCTYPE html>
<html>

<head>

<title>Edit Transaksi Penggajian</title>


<style>

*{
font-family:Trebuchet MS;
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
min-height:450px;
}


table td{
padding:5px;
}


input,select{

width:220px;
height:28px;
border:2px solid #000;

}


input[readonly]{

background:#ddd;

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
padding:8px;
border-top:1px solid #000;

}


</style>


</head>


<body>


<?php include('menu.php'); ?>


<div class="container">


<div class="form-box">


<b>Edit Transaksi Penggajian</b>


<form action="update_transaksi.php" method="POST">


<input type="hidden"
name="id_transaksi"
value="<?= $data['id_transaksi']; ?>">



<table>



<tr>
<td>ID Transaksi</td>
</tr>


<tr>
<td>

<input type="text"
value="<?= $data['id_transaksi']; ?>"
readonly>

</td>
</tr>




<tr>
<td>Tanggal</td>
</tr>


<tr>
<td>

<input type="date"
name="tanggal"
value="<?= $data['tanggal']; ?>"
required>

</td>
</tr>




<tr>
<td>Nama Karyawan</td>
</tr>


<tr>
<td>


<select name="id_karyawan" required>


<?php


$karyawan=mysqli_query($koneksi,"

SELECT *

FROM tbl_karyawan_febriadha

");


while($k=mysqli_fetch_assoc($karyawan)){


?>


<option value="<?= $k['id_karyawan']; ?>"

<?php

if($k['id_karyawan']==$data['id_karyawan'])

echo "selected";

?>

>

<?= $k['nama']; ?>

</option>


<?php } ?>


</select>


</td>
</tr>




<tr>
<td>Jabatan</td>
</tr>


<tr>
<td>

<input type="text"

value="<?= $data['nama_jabatan']; ?>"

readonly>

</td>
</tr>




<tr>
<td>Gaji Pokok</td>
</tr>


<tr>
<td>

<input type="number"

value="<?= $data['gaji_pokok']; ?>"

readonly>

</td>
</tr>




<tr>
<td>Tunjangan Jabatan</td>
</tr>


<tr>
<td>

<input type="number"

value="<?= $data['tunjangan_jabatan']; ?>"

readonly>

</td>
</tr>




<tr>
<td>Jumlah Anak</td>
</tr>


<tr>
<td>

<input type="number"

value="<?= $data['jumlah_anak'] ?? 0; ?>"

readonly>

</td>
</tr>




<tr>
<td>Tunjangan Anak</td>
</tr>


<tr>
<td>

<input type="number"

name="tunjangan_anak"

value="<?= $data['tunjangan_anak']; ?>"

readonly>

</td>
</tr>




<tr>
<td>BPJS</td>
</tr>


<tr>
<td>

<input type="number"

name="bpjs"

value="<?= $data['bpjs']; ?>"

readonly>

</td>
</tr>




<tr>
<td>Total Pendapatan</td>
</tr>


<tr>
<td>

<input type="number"

name="total_pendapatan"

value="<?= $data['total_pendapatan']; ?>"

readonly>

</td>
</tr>




<tr>

<td>

<br>


<button class="btn" type="submit">

Simpan

</button>



<button class="btn"

type="button"

onclick="window.location='transaksi.php'">

Batal

</button>


</td>

</tr>



</table>


</form>


</div>



<div class="footer">

Copyright@FebriAdha_013

</div>



</div>


</body>

</html>