<?php
include('koneksi.php');

$id=$_GET['id'];

$data=mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT * FROM tbl_karyawan_febriadha
WHERE id_karyawan='$id'
"));

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Data Karyawan</title>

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


<?php include('menu.php'); ?>


<div class="container">


<div class="form-box">


<b>Edit Data Karyawan</b>



<form action="update_karyawan.php" method="POST">


<table>



<tr>
<td>ID Karyawan</td>
</tr>


<tr>

<td>

<input type="text"
name="id_karyawan"
value="<?php echo $data['id_karyawan']; ?>"
readonly>

</td>

</tr>




<tr>
<td>Nama Karyawan</td>
</tr>


<tr>

<td>

<input type="text"
name="nama"
value="<?php echo $data['nama']; ?>"
required>

</td>

</tr>





<tr>

<td>Jabatan</td>

</tr>



<tr>

<td>


<select name="id_jabatan" required>


<option value="">
--Pilih Jabatan--
</option>


<?php

$jabatan=mysqli_query($koneksi,"
SELECT * FROM tbl_jabatan_febriadha
");


while($j=mysqli_fetch_assoc($jabatan)){


?>

<option value="<?php echo $j['id_jabatan']; ?>"

<?php

if($j['id_jabatan']==$data['id_jabatan']){

echo "selected";

}

?>

>


<?php echo $j['nama_jabatan']; ?>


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


<option value="Kawin"

<?php if($data['status']=="Kawin") echo "selected"; ?>

>

Kawin

</option>



<option value="Belum Kawin"

<?php if($data['status']=="Belum Kawin") echo "selected"; ?>

>

Belum Kawin

</option>


</select>


</td>

</tr>






<tr>

<td>Jumlah Anak</td>

</tr>



<tr>

<td>


<input type="number"
name="jumlah_anak"
min="0"
value="<?php echo $data['jumlah_anak']; ?>">


</td>

</tr>





<tr>

<td>

<br>


<button class="btn" type="submit">

Update

</button>



<a href="data_karyawan.php">

<button class="btn" type="button">

Batal

</button>

</a>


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