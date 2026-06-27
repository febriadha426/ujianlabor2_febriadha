<?php
include('koneksi.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Pengguna</title>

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

table{
    margin-top:10px;
}

table td{
    padding:5px;
}

input[type=text],
input[type=password],
input[type=email]{
    width:180px;
    height:22px;
    border:2px solid #000;
}

select{
    width:100px;
    height:28px;
}

.btn{
    padding:6px 18px;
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

<b>Tambah Data Pengguna</b>

<form action="simpan_pengguna.php" method="POST">

<table>

<tr>
    <td>id_pengguna</td>
</tr>

<tr>
    <td>
        <input type="text" name="id_user" required>
    </td>
</tr>

<tr>
    <td>username</td>
</tr>

<tr>
    <td>
        <input type="text" name="user_name" required>
    </td>
</tr>

<tr>
    <td>email</td>
</tr>

<tr>
    <td>
        <input type="email" name="email" required>
    </td>
</tr>

<tr>
    <td>password</td>
</tr>

<tr>
    <td>
        <input type="password" name="password" required>
    </td>
</tr>

<tr>
    <td>level</td>
</tr>

<tr>
    <td>
        <select name="level">
            <option>Admin</option>
            <option>Operator</option>
        </select>
    </td>
</tr>

<tr>
    <td>
        <br>

        <button class="btn" type="submit">
            Simpan
        </button>

        <button class="btn" type="reset">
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