<?php

include('koneksi.php');


// Ambil data dari form
$id         = $_POST['id_jabatan'];
$nama       = $_POST['nama_jabatan'];
$gaji       = $_POST['gaji_pokok'];
$tunjangan  = $_POST['tunjangan_jabatan'];


// Proses update data
$query = mysqli_query($koneksi, "

UPDATE tbl_jabatan_febriadha

SET

nama_jabatan = '$nama',
gaji_pokok = '$gaji',
tunjangan_jabatan = '$tunjangan'

WHERE id_jabatan = '$id'

");



if($query){

    echo "
    <script>
        alert('Data berhasil diubah');
        window.location='jabatan.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Data gagal diubah');
        window.location='jabatan.php';
    </script>
    ";

}

?>