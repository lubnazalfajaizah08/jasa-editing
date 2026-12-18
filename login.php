<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';
$db = new Database();

$error = "";

if (isset($_POST['clogin'])) {

    $tuser = trim($_POST['tuser']);
    $tpass = md5($_POST['tpass']);

    if ($tuser == "" || $_POST['tpass'] == "") {
        $error = "Username dan password wajib diisi!";
    } else {

        $cek = $db->countWhere("users", [
            "user" => $tuser,
            "pass" => $tpass
        ]);

        if ($cek > 0) {

            $data = $db->get("users", [
                "user" => $tuser,
                "pass" => $tpass
            ]);

            $role = $data['role'];

            $_SESSION[$role] = true;
            $_SESSION['id_user'] = $data['id'];
            $_SESSION['nama'] = $data['nama_lengkap'];

            header("Location: ./$role");
            exit;

        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Jasa Editing Ell</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background:
                linear-gradient(rgba(12,7,41,.72), rgba(12,7,41,.82)),
                url('assets/img/banner-ungu.png') center/cover no-repeat fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 38px 35px;
            background: rgba(20, 12, 48, .88);
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(0,0,0,.35);
            color: white;
            backdrop-filter: blur(12px);
        }

        .logo {
            width: 105px;
            height: 105px;
            object-fit: contain;
            display: block;
            margin: 0 auto 15px;
        }

        h2 {
            text-align: center;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #c5bce8;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            color: #e2dcf8;
        }

        .input-box {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,.09);
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 10px;
            padding: 0 14px;
        }

        .input-box i {
            color: #b8a7ff;
            font-size: 17px;
        }

        .input-box input {
            width: 100%;
            padding: 14px 12px;
            border: none;
            outline: none;
            background: transparent;
            color: white;
            font-size: 14px;
        }

        .input-box input::placeholder {
            color: #aaa0c8;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #7058D6, #563DBA);
            color: white;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: .3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(112,88,214,.4);
        }

        .error {
            background: rgba(220,53,69,.18);
            border: 1px solid rgba(255,100,110,.4);
            color: #ffb9c0;
            padding: 11px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 18px;
            text-align: center;
        }

        .register {
            text-align: center;
            margin-top: 23px;
            font-size: 13px;
            color: #c5bce8;
        }

        .register a, .back a {
            color: #b8a7ff;
            text-decoration: none;
            font-weight: bold;
        }

        .back {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
        }

        .register a:hover, .back a:hover {
            color: white;
        }
    </style>
</head>

<body>

<div class="login-card">

    <img src="assets/img/logo-jasa-editing.png"
         class="logo"
         alt="Logo Jasa Editing Ell">

    <h2>Selamat Datang!</h2>
    <p class="subtitle">Silakan login untuk melanjutkan ke Jasa Editing Ell.</p>

    <?php if ($error != ""): ?>
        <div class="error">
            <i class="bi bi-exclamation-circle"></i>
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Username</label>
            <div class="input-box">
                <i class="bi bi-person"></i>
                <input type="text" name="tuser"
                       placeholder="Masukkan username"
                       required>
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-box">
                <i class="bi bi-lock"></i>
                <input type="password" name="tpass"
                       placeholder="Masukkan password"
                       required>
            </div>
        </div>

        <button type="submit" name="clogin" class="btn-login">
            <i class="bi bi-box-arrow-in-right"></i>
            Login Sekarang
        </button>

    </form>

    <div class="register">
        Belum punya akun?
        <a href="register.php">Daftar di sini</a>
    </div>

    <div class="back">
        <a href="index.php">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

</div>

</body>
</html>