<?php
include('koneksi.php');
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Data Karyawan</title>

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
    min-height:420px;
}

table td{
    padding:5px;
}

input[type=text],
input[type=number],
select{
    width:200px;
    height:28px;
    border:2px solid #000;
}

.btn{
    padding:6px 22px;
    border:2px solid #000;
    border-radius:20px;
    background:#fff;
    cursor:pointer;
    font-weight:bold;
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

<?php include('menu.php');?>

<div class="container">

<div class="form-box">

<b>Tambah Data Karyawan</b>

<form action="simpan_karyawan.php" method="POST">

<table>

<tr>
<td>ID Karyawan</td>
</tr>

<tr>
<td>
<input type="text" name="id_karyawan" required>
</td>
</tr>

<tr>
<td>Nama Karyawan</td>
</tr>

<tr>
<td>
<input type="text" name="nama" required>
</td>
</tr>

<tr>
<td>Jabatan</td>
</tr>

<tr>
<td>

<select name="id_jabatan" required>

<option value="">--Pilih Jabatan--</option>

<?php

$data=mysqli_query($koneksi,"SELECT * FROM tbl_jabatan_febriadha");

while($d=mysqli_fetch_assoc($data)){

?>

<option value="<?php echo $d['id_jabatan'];?>">

<?php echo $d['nama_jabatan'];?>

</option>

<?php } ?>

</select>

</td>
</tr>

<tr>
<td>Status</td>
</tr>

<tr>
<td>

<select name="status">

<option value="Kawin">Kawin</option>

<option value="Belum Kawin">Belum Kawin</option>

</select>

</td>
</tr>

<tr>
<td>Jumlah Anak</td>
</tr>

<tr>
<td>

<input type="number" name="jumlah_anak" min="0">

</td>
</tr>

<tr>

<td>

<br>

<button class="btn" type="submit">Simpan</button>

<button class="btn" type="reset">Batal</button>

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