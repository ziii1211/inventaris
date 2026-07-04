<?php
include_once("config/Class_User.php");
$db = new Class_User();

session_start();

// Cek jika sudah login
if (isset($_SESSION["username"])) {
    echo "<script>alert('Anda sudah login!'); window.location.href='index.php';</script>";
    exit;
}

$username = "";
if (isset($_POST["username"])) $username = trim($_POST["username"]);
$password = "";
if (isset($_POST["password"])) $password = trim($_POST["password"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Aplikasi Inventaris</title>

    <?php include_once("includes/header.php"); ?>

    <style>
        body {
            background: url('img/login.jpeg') no-repeat center center fixed;
            background-size: cover;
        }
        .login-card {
            margin-top: 15vh;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            background: rgba(255, 255, 255, 0.9); /* Transparansi agar background terlihat */
        }
        .panel-heading {
            padding: 30px !important;
            background-color: #2c3e50 !important;
            color: white !important;
            border: none !important;
        }
        .panel-title {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .btn-login {
            background-color: #2c3e50;
            border-color: #2c3e50;
            color: white;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background-color: #1a252f;
            color: #fff;
        }
        .alert-custom {
            margin-bottom: 0;
            border-radius: 0;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-4 col-md-offset-4">
                
                <div class="login-card panel panel-default">
                    <div class="panel-heading text-center">
                        <h3 class="panel-title">WELCOME</h3>
                        <small>Sistem Manajemen Inventaris</small>
                    </div>

                    <?php 
                    if (isset($_POST["submit"])) {
                        if (empty($username) || empty($password)) {
                            echo "<div class='alert alert-warning alert-custom'>Isi semua field!</div>";
                        } else {
                            // Eksekusi Login
                            if (!$db->login($username, $password)) {
                                echo "<div class='alert alert-danger alert-custom'>Username atau password salah!</div>";
                            }
                        }
                    }
                    ?>

                    <div class="panel-body" style="padding: 30px;">
                        <form role="form" method="post">
                            <fieldset>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input class="form-control" placeholder="Masukkan Username" name="username" type="text" value="<?= $username ?>" autofocus required>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input class="form-control" placeholder="Masukkan Password" name="password" type="password" required>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input name="remember" type="checkbox" value="Remember Me"> Ingat Saya
                                    </label>
                                </div>
                                <br>
                                <button type="submit" name="submit" class="btn btn-lg btn-login btn-block">
                                    <i class="fa fa-sign-in"></i> LOGIN
                                </button>
                            </fieldset>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <?php include_once("includes/footer.php"); ?>

</body>
</html>