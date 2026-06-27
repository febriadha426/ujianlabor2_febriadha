<?php
include('koneksi.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Jabatan</title>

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
    border:1px solid #000;
    padding:20px;
    min-height:450px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.btn{
    text-decoration:none;
    color:#000;
    border:2px solid #000;
    border-radius:20px;
    padding:6px 22px;
    font-weight:bold;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#d9d9d9;
    border:1px solid #000;
    padding:8px;
}

table td{
    border:1px solid #000;
    padding:8px;
}

.footer{
    margin-top:30px;
    text-align:center;
    border-top:1px solid #000;
    background:#d9d9d9;
    padding:8px;
}
</style>

</head>

<body>

<?php include('menu.php'); ?>

<div class="container">

<p><b>List Data Jabatan</b></p>

<div class="header">
    <span></span>
    <a href="tambah_jabatan.php" class="btn">Tambah</a>
</div>

<table>

<tr>
    <th width="5%">No</th>
    <th>ID Jabatan</th>
    <th>Nama Jabatan</th>
    <th>Gaji</th>
    <th>Tunjangan</th>
    <th width="18%">Aksi</th>
</tr>

<?php

$query = mysqli_query($koneksi,"SELECT * FROM tbl_jabatan_febriadha ORDER BY id_jabatan ASC");

$no=1;

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td align="center"><?php echo $no++; ?></td>

<td><?php echo $row['id_jabatan']; ?></td>

<td><?php echo $row['nama_jabatan']; ?></td>

<td><?php echo number_format($row['gaji_pokok']); ?></td>

<td><?php echo number_format($row['tunjangan_jabatan']); ?></td>

<td align="center">
<a href="edit_jabatan.php?id=<?php echo $row['id_jabatan']; ?>">Edit</a> |
<a href="hapus_jabatan.php?id=<?php echo $row['id_jabatan']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
</td>

</tr>

<?php } ?>

</table>

</div>

<div class="footer">
Copyright@FebriAdha_013
</div>

</body>
</html>