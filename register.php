<?php
session_start();
error_reporting(0);

require_once 'config.php';
$db = new Database();

if (isset($_POST['cdaftar'])) {
    $tnama = trim($_POST['tnama']);
    $twa = trim($_POST['twa']);
    $tuser = trim($_POST['tuser']);
    $tpass = $_POST['tpass'];
    $tpass2 = $_POST['tpass2'];

    if (empty($tnama) || empty($tuser) || empty($tpass)) {
        echo "<script>alert('Nama, username, dan password wajib diisi!');</script>";
    } elseif ($tpass != $tpass2) {
        echo "<script>alert('Konfirmasi password tidak sama!');</script>";
    } else {
        $ada = $db->countWhere("users", ['user' => addslashes($tuser)]);

        if ($ada > 0) {
            echo "<script>alert('Username sudah dipakai, pilih yang lain!');</script>";
        } else {
            $hasil = $db->insert("users", [
                'user' => $tuser,
                'pass' => md5($tpass),
                'nama_lengkap' => $tnama,
                'no_whatsapp' => $twa,
                'role' => 'pelanggan'
            ]);

            if ($hasil == 1) {
                echo "<script>
                    alert('Pendaftaran berhasil, silakan login.');
                    window.location.assign('login.php');
                </script>";
            } else {
                echo "<script>alert('Pendaftaran gagal!');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | Jasa Editing Ell</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
            color: white;

            background:
                linear-gradient(rgba(12,7,41,.65), rgba(12,7,41,.78)),
                url('assets/img/banner-ungu.png') center/cover no-repeat fixed;
        }

        .register-box {
            width: 100%;
            max-width: 440px;
            padding: 35px;
            border-radius: 22px;
            background: rgba(25, 16, 60, .78);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(15px);
            box-shadow: 0 15px 45px rgba(0,0,0,.3);
        }

        .logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            display: block;
            margin: 0 auto 12px;
        }

        .brand {
            text-align: center;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .brand span {
            color: #b9aaff;
        }

        .subtitle {
            text-align: center;
            font-size: 12px;
            color: #d4cbed;
            margin-bottom: 27px;
        }

        .form-title {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .form-desc {
            font-size: 12px;
            color: #c9c0e6;
            margin-bottom: 20px;
        }

        .input-group {
            position: relative;
            margin-bottom: 15px;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #b9aaff;
            font-size: 17px;
        }

        .input-group input {
            width: 100%;
            padding: 13px 15px 13px 45px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,.2);
            outline: none;
            background: rgba(255,255,255,.09);
            color: white;
            font-family: inherit;
            font-size: 13px;
            transition: .3s;
        }

        .input-group input::placeholder {
            color: #c9c0e6;
        }

        .input-group input:focus {
            border-color: #aFA0F5;
            background: rgba(255,255,255,.14);
            box-shadow: 0 0 0 3px rgba(112,88,214,.2);
        }

        .btn-daftar {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 14px;
            margin-top: 5px;
            background: linear-gradient(135deg, #563DBA, #8068e8);
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .btn-daftar:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(86,61,186,.4);
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            font-size: 12px;
            color: #d4cbed;
        }

        .login-link a {
            color: #c2b5ff;
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 17px;
            font-size: 12px;
            color: #c9c0e6;
            text-decoration: none;
        }

        .back-home:hover {
            color: white;
        }

        @media(max-width: 480px) {
            .register-box {
                padding: 27px 22px;
            }
        }
    </style>
</head>

<body>

    <div class="register-box">

        <img src="assets/img/logo-jasa-editing.png"
             alt="Logo Jasa Editing Ell"
             class="logo">

        <div class="brand">
            JASA EDITING <span>ELL.</span>
        </div>

        <p class="subtitle">
            Creative Editing Studio
        </p>

        <div class="form-title">Buat Akun Baru</div>
        <p class="form-desc">
            Daftar untuk mulai menggunakan layanan kami.
        </p>

        <form action="" method="post">

            <div class="input-group">
                <i class="bi bi-person"></i>
                <input
                    type="text"
                    name="tnama"
                    placeholder="Nama lengkap"
                    value="<?= htmlspecialchars($_POST['tnama'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="input-group">
                <i class="bi bi-whatsapp"></i>
                <input
                    type="text"
                    name="twa"
                    placeholder="Nomor WhatsApp"
                    value="<?= htmlspecialchars($_POST['twa'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="input-group">
                <i class="bi bi-person-circle"></i>
                <input
                    type="text"
                    name="tuser"
                    placeholder="Username"
                    value="<?= htmlspecialchars($_POST['tuser'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="input-group">
                <i class="bi bi-lock"></i>
                <input
                    type="password"
                    name="tpass"
                    placeholder="Password"
                    required
                >
            </div>

            <div class="input-group">
                <i class="bi bi-shield-lock"></i>
                <input
                    type="password"
                    name="tpass2"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit" name="cdaftar" class="btn-daftar">
                Daftar Sekarang <i class="bi bi-arrow-right"></i>
            </button>

        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="login.php">Login di sini</a>
        </div>

        <a href="index.php" class="back-home">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>

    </div>

</body>
</html>
