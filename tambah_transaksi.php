<?php

include('koneksi.php');


// ID transaksi otomatis

$data=mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT id_transaksi 
FROM tbl_transaksi_febriadha
ORDER BY id_transaksi DESC
LIMIT 1
"));


if($data){

    $no=(int)substr($data['id_transaksi'],3)+1;

}else{

    $no=1;

}


$id_transaksi="TRS".sprintf("%02d",$no);


?>


<!DOCTYPE html>
<html>

<head>

<title>Tambah Transaksi</title>

<style>

*{
font-family:Trebuchet MS;
box-sizing:border-box;
}


body{
margin:0;
}


.container{
width:95%;
margin:20px auto;
}


.form-box{
border:1px solid #000;
padding:15px;
}


input,select{

width:220px;
height:28px;
border:2px solid black;

}


input[readonly]{

background:#ddd;

}


.btn{

padding:6px 22px;
border:2px solid black;
border-radius:20px;
background:white;
font-weight:bold;
cursor:pointer;

}


.footer{

margin-top:20px;
text-align:center;
background:#d9d9d9;
padding:8px;

}

</style>

</head>


<body>


<?php include('menu.php'); ?>


<div class="container">


<div class="form-box">


<b>Form Transaksi Penggajian</b>


<form action="simpan_transaksi.php" method="POST">


<table>


<tr>
<td>ID Transaksi</td>
</tr>


<tr>
<td>

<input type="text"
name="id_transaksi"
value="<?= $id_transaksi ?>"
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
required>

</td>
</tr>




<tr>
<td>Nama Karyawan</td>
</tr>


<tr>
<td>

<select name="id_karyawan"
id="karyawan"
onchange="ambilData()"
required>


<option value="">
--Pilih Karyawan--
</option>


<?php

$k=mysqli_query($koneksi,"
SELECT * FROM tbl_karyawan_febriadha
");


while($d=mysqli_fetch_assoc($k)){


?>

<option value="<?= $d['id_karyawan']; ?>">

<?= $d['nama']; ?>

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
id="jabatan"
readonly>

</td>
</tr>



<tr>
<td>Gaji Pokok</td>
</tr>

<tr>
<td>

<input type="number"
id="gaji"
readonly>

</td>
</tr>



<tr>
<td>Tunjangan Jabatan</td>
</tr>

<tr>
<td>

<input type="number"
id="tunjangan"
readonly>

</td>
</tr>



<tr>
<td>Jumlah Anak</td>
</tr>

<tr>
<td>

<input type="number"
name="jumlah_anak"
id="anak"
value="0"
min="0"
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
id="tunjangan_anak"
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
id="bpjs"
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
id="total"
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



<script>


function ambilData(){


let id=document.getElementById('karyawan').value;


fetch("ambil_karyawan.php?id="+id)


.then(response=>response.json())


.then(data=>{


document.getElementById('jabatan').value =
data.jabatan;


document.getElementById('gaji').value =
data.gaji;


document.getElementById('tunjangan').value =
data.tunjangan;


document.getElementById('anak').value =
data.jumlah_anak;


hitung();


});


}




function hitung(){


let gaji =
parseInt(document.getElementById('gaji').value)||0;


let anak =
parseInt(document.getElementById('anak').value)||0;


let tunjangan =
parseInt(document.getElementById('tunjangan').value)||0;



let tunjanganAnak =
gaji * 10 / 100 * anak;


document.getElementById('tunjangan_anak').value =
tunjanganAnak;



let bpjs =
gaji * 4 / 100;


document.getElementById('bpjs').value =
bpjs;



let total =
(gaji + tunjangan + tunjanganAnak) - bpjs;


document.getElementById('total').value =
total;


}


</script>


</body>

</html>