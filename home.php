<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Administrator</title>

    <style>
        *{
            font-family:"Trebuchet MS";
        }

        body{
            margin:0;
            background:#ffffff;
        }

        .container{
            width:90%;
            margin:20px auto;
        }

        .content{
            margin-top:40px;
            min-height:420px;
        }

        h3{
            font-size:18px;
            font-weight:normal;
            margin-bottom:30px;
        }

        .welcome{
            font-size:15px;
        }

        .username{
            color:#0066cc;
            text-decoration:underline;
            font-weight:bold;
        }

        .footer{
            border-top:1px solid #000;
            background:#d9d9d9;
            text-align:center;
            padding:8px;
        }
    </style>

</head>
<body>

<?php include("menu.php"); ?>

<div class="container">

    <div class="content">

        <h3>Halaman Dashboard</h3>

        <p class="welcome">
            Selamat datang
            <span class="username">
                <?php echo $_SESSION['user_name']; ?>
            </span>
            di dashboard app exam
        </p>

    </div>

    <div class="footer">
        Copyright@FebriAdha_013
    </div>

</div>

</body>
</html>