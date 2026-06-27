<?php
include('koneksi.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login APP EXAM</title>

    <style>
        *{
            font-family: "Trebuchet MS", Arial, sans-serif;
            box-sizing: border-box;
        }

        body{
            margin:0;
            padding:0;
            background:#ffffff; /* Latar belakang polos */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container{
            width: 400px;
        }

        fieldset{
            border: 2px solid #333;
            border-radius: 20px; /* Lengkungan pada kotak */
            padding: 40px;
            background: #fff;
        }

        legend{
            font-size: 20px;
            font-weight: bold;
            padding: 0 15px;
        }

        table{
            width: 100%;
            margin: auto;
        }

        td{
            padding: 10px 0;
        }

        /* VISUAL KOLOM INPUT */
        input[type=text],
        input[type=password]{
            width: 100%;
            height: 45px;
            border: 2px solid #333;
            border-radius: 12px; /* Lengkungan input */
            padding-left: 15px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input[type=text]:focus,
        input[type=password]:focus {
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
        }

        /* VISUAL TOMBOL */
        .btn{
            width: 100%;
            height: 45px;
            border: 2px solid #333;
            border-radius: 25px; /* Lengkungan tombol */
            background: #ffffff;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn:hover{
            background: #3498db;
            color: #ffffff;
            border-color: #3498db;
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.3);
        }

        .center{
            text-align: center;
            padding-top: 20px;
        }
    </style>

</head>
<body>

<div class="container">

    <fieldset>
        <legend>Login APP EXAM</legend>

        <form action="proses_login.php" method="POST">

            <table>
                <tr>
                    <td>Email</td>
                </tr>
                <tr>
                    <td>
                        <input type="text" name="email" required placeholder="Masukkan email...">
                    </td>
                </tr>

                <tr>
                    <td>Password</td>
                </tr>
                <tr>
                    <td>
                        <input type="password" name="password" required placeholder="Masukkan password...">
                    </td>
                </tr>

                <tr>
                    <td class="center">
                        <button type="submit" name="login" class="btn">
                            Masuk
                        </button>
                    </td>
                </tr>
            </table>

        </form>
    </fieldset>

</div>

</body>
</html>