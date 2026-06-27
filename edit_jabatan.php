<?php

include('koneksi.php');


$id=$_GET['id'];


$data=mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT * FROM tbl_jabatan_febriadha
WHERE id_jabatan='$id'
"));


?>


<!DOCTYPE html>
<html>

<head>

<title>Edit Jabatan</title>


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
    min-height:330px;

}


table td{

    padding:5px;

}


input{

    width:200px;
    height:28px;
    border:2px solid #000;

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


<b>Edit Data Jabatan</b>



<form action="update_jabatan.php" method="POST">



<input type="hidden" 
name="id_jabatan"
value="<?= $data['id_jabatan']; ?>">



<table>



<tr>
<td>ID Jabatan</td>
</tr>


<tr>
<td>

<input type="text"
value="<?= $data['id_jabatan']; ?>"
readonly>

</td>
</tr>



<tr>
<td>Nama Jabatan</td>
</tr>


<tr>
<td>

<input type="text"
name="nama_jabatan"
value="<?= $data['nama_jabatan']; ?>"
required>

</td>
</tr>




<tr>
<td>Gaji Pokok</td>
</tr>


<tr>
<td>

<input type="number"
name="gaji_pokok"
value="<?= $data['gaji_pokok']; ?>"
required>

</td>
</tr>




<tr>
<td>Tunjangan Jabatan</td>
</tr>


<tr>
<td>

<input type="number"
name="tunjangan_jabatan"
value="<?= $data['tunjangan_jabatan']; ?>"
required>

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
onclick="window.location='jabatan.php'">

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