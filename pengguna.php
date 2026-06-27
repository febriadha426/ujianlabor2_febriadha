<?php
include('koneksi.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pengguna</title>

    <style>
        *{
            font-family:"Trebuchet MS", Arial, sans-serif;
            box-sizing:border-box;
        }

        body{
            margin:0;
            background:#ffffff;
        }

        .container{
            width:95%;
            margin:20px auto;
            border:1px solid #000;
            padding:20px;
            min-height:450px;
        }

        .header-table{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin:20px 0;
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

        .btn-tambah{
            text-decoration:none;
            color:#000;
            border:2px solid #000;
            border-radius:20px;
            padding:6px 20px;
            font-weight:bold;
        }

        .footer{
            margin-top:30px;
            border-top:1px solid #000;
            background:#d9d9d9;
            text-align:center;
            padding:10px;
        }

        a{
            text-decoration:none;
            color:blue;
        }
    </style>

</head>

<body>

<?php include('menu.php'); ?>

<div class="container">

    <p><b>List Data Pengguna</b></p>

    <div class="header-table">
        <span></span>
        <a href="tambah_pengguna.php" class="btn-tambah">Tambah</a>
    </div>

    <table>

        <tr>
            <th width="5%">No</th>
            <th>ID User</th>
            <th>Username</th>
            <th>Email</th>
            <th>Password</th>
            <th width="18%">Aksi</th>
        </tr>

        <?php
        $query = mysqli_query($koneksi,"SELECT * FROM tbl_user_febriadha ORDER BY Id_user ASC");

        $no = 1;

        while($row = mysqli_fetch_assoc($query)){
        ?>

        <tr>
            <td align="center"><?php echo $no++; ?></td>

            <td><?php echo $row['Id_user']; ?></td>

            <td><?php echo $row['user_name']; ?></td>

            <td><?php echo $row['email']; ?></td>

            <td><?php echo $row['password']; ?></td>

            <td align="center">
                <a href="edit_pengguna.php?id=<?php echo $row['Id_user']; ?>">Edit</a> |
                <a href="hapus_pengguna.php?id=<?php echo $row['Id_user']; ?>"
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