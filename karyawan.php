<?php
include('koneksi.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Karyawan</title>

<style>
*{
    font-family:Trebuchet MS, Arial, sans-serif;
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
    text-align:center;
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

<p><b>List Data Karyawan</b></p>

<div class="header">
    <span></span>
    <a href="tambah_karyawan.php" class="btn">Tambah</a>
</div>

<table>

<tr>
    <th width="5%">No</th>
    <th>ID Karyawan</th>
    <th>Nama Karyawan</th>
    <th>Jabatan</th>
    <th>Gaji</th>
    <th>Tunjangan</th>
    <th>Status</th>
    <th width="18%">Aksi</th>
</tr>

<?php

$query=mysqli_query($koneksi,"
SELECT
tbl_karyawan_febriadha.*,
tbl_jabatan_febriadha.nama_jabatan,
tbl_jabatan_febriadha.gaji_pokok,
tbl_jabatan_febriadha.tunjangan_jabatan
FROM tbl_karyawan_febriadha
INNER JOIN tbl_jabatan_febriadha
ON tbl_karyawan_febriadha.id_jabatan=
tbl_jabatan_febriadha.id_jabatan
ORDER BY id_karyawan ASC
");

$no=1;

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td align="center"><?php echo $no++; ?></td>

<td><?php echo $row['id_karyawan']; ?></td>

<td><?php echo $row['nama']; ?></td>

<td><?php echo $row['nama_jabatan']; ?></td>

<td><?php echo number_format($row['gaji_pokok']); ?></td>

<td><?php echo number_format($row['tunjangan_jabatan']); ?></td>

<td><?php echo $row['status']; ?></td>

<td align="center">

<a href="edit_karyawan.php?id=<?php echo $row['id_karyawan']; ?>">Edit</a> |

<a href="hapus_karyawan.php?id=<?php echo $row['id_karyawan']; ?>"
onclick="return confirm('Yakin ingin menghapus data?')">

Hapus

</a>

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