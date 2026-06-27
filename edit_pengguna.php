<?php
include('koneksi.php');

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM tbl_user_febriadha WHERE Id_user='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Pengguna</title>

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

.btn{
    padding:6px 20px;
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

<b>Edit Data Pengguna</b>

<form action="update_pengguna.php" method="POST">

<input type="hidden" name="id_user" value="<?php echo $data['Id_user']; ?>">

<table>

<tr>
    <td>ID Pengguna</td>
</tr>

<tr>
    <td>
        <input type="text" value="<?php echo $data['Id_user']; ?>" readonly>
    </td>
</tr>

<tr>
    <td>Username</td>
</tr>

<tr>
    <td>
        <input type="text" name="user_name" value="<?php echo $data['user_name']; ?>" required>
    </td>
</tr>

<tr>
    <td>Email</td>
</tr>

<tr>
    <td>
        <input type="email" name="email" value="<?php echo $data['email']; ?>" required>
    </td>
</tr>

<tr>
    <td>Password</td>
</tr>

<tr>
    <td>
        <input type="password" name="password" value="<?php echo $data['password']; ?>" required>
    </td>
</tr>

<tr>
    <td>
        <br>

        <button type="submit" class="btn">Simpan</button>

        <button type="button" class="btn"
            onclick="window.location='pengguna.php'">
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