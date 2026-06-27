<?php

include('koneksi.php');


$id=$_GET['id'];



$query=mysqli_query($koneksi,"

DELETE FROM tbl_transaksi_febriadha

WHERE id_transaksi='$id'

");



if($query){


echo "

<script>

alert('Data transaksi berhasil dihapus');

window.location='transaksi.php';

</script>

";


}else{


echo "

<script>

alert('Data transaksi gagal dihapus');

window.location='transaksi.php';

</script>

";


}


?>