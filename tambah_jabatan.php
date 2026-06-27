<?php
include('koneksi.php');
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Jabatan</title>

<style>

*{
font-family:Trebuchet MS;
}

body{
margin:0;
background:#fff;
}

.container{
width:92%;
margin:20px auto;
}

.form-box{
border:1px solid #000;
padding:15px;
min-height:330px;
}

table td{
padding:5px;
}

input[type=text],
input[type=number]{
width:180px;
height:22px;
border:2px solid #000;
}

.btn{
padding:6px 20px;
border:2px solid #000;
border-radius:20px;
background:white;
font-weight:bold;
cursor:pointer;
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

<b>Tambah Data Jabatan</b>

<form action="simpan_jabatan.php" method="POST">

<table>

<tr>
<td>id_jabatan</td>
</tr>

<tr>
<td>
<input type="text" name="id_jabatan" required>
</td>
</tr>

<tr>
<td>nama jabatan</td>
</tr>

<tr>
<td>
<input type="text" name="nama_jabatan" required>
</td>
</tr>

<tr>
<td>gaji</td>
</tr>

<tr>
<td>
<input type="number" name="gaji_pokok" required>
</td>
</tr>

<tr>
<td>tunjangan</td>
</tr>

<tr>
<td>
<input type="number" name="tunjangan_jabatan" required>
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