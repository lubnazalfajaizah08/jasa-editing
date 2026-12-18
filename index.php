<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jasa Editing Ell</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            color: white;
        }

        .hero {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 30px 20px;

            background:
                linear-gradient(
                    rgba(12, 7, 41, 0.48),
                    rgba(12, 7, 41, 0.65)
                ),
                url('assets/img/banner-ungu.png');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .content {
            max-width: 700px;
        }

        .logo {
            width: 140px;
            height: 140px;
            object-fit: contain;
            margin-bottom: 20px;
        }

        .content h1 {
            font-size: clamp(35px, 6vw, 58px);
            font-weight: 800;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .content h1 span {
            color: #c5b8ff;
        }

        .content p {
            font-size: 15px;
            line-height: 1.9;
            color: #eee9ff;
            margin-bottom: 32px;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            min-width: 140px;
            padding: 13px 28px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-daftar {
            background: #7058D6;
            color: white;
            box-shadow: 0 5px 20px rgba(0,0,0,.2);
        }

        .btn-login {
            border: 1.5px solid white;
            color: white;
            background: rgba(255,255,255,.08);
        }

        .btn:hover {
            transform: translateY(-4px);
            opacity: .9;
        }

        .copyright {
            margin-top: 45px;
            font-size: 11px;
            color: rgba(255,255,255,.7);
        }

        @media(max-width: 600px) {
            .content p {
                font-size: 13px;
            }

            .logo {
                width: 70px;
                height: 70px;
            }

            .btn {
                min-width: 125px;
            }
        }
    </style>
</head>

<body>

    <main class="hero">
        <div class="content">

            <img
                src="assets/img/logo-jasa-editing.png"
                alt="Logo Jasa Editing Ell"
                class="logo"
            >

            <h1>
                JASA EDITING <span>ELL.</span>
            </h1>

            <p>
                Wujudkan ide kreatifmu menjadi karya visual yang menarik.
                Kami menyediakan layanan editing video dan desain
                untuk membantu menghasilkan karya terbaikmu.
            </p>

            <div class="buttons">
                <a href="register.php" class="btn btn-daftar">
                    Daftar
                </a>

                <a href="login.php" class="btn btn-login">
                    Login
                </a>
            </div>

            <div class="copyright">
                &copy; <?php echo date('Y'); ?> Jasa Editing Ell.
                All Rights Reserved.
            </div>

        </div>
    </main>

</body>
</html>
