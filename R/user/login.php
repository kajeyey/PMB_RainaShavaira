<?php
require_once '../config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, clean($_POST['email']));
    $password = clean($_POST['password']);

    // LOGIN CHECK
    $query = "SELECT * FROM calon_mahasiswa WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $user['id_calon'];
        $_SESSION['user_name'] = $user['nama_lengkap'];
        $_SESSION['user_email'] = $user['email'];

        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Email atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Mahasiswa | PMB Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary-rose: #d4a373;
            --soft-rose: #faedcd;
            --text-dark: #582f0e;
            --sage: #6b705c;
            --bg-cream: #fdfcfb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: var(--bg-cream);
            padding: 30px 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: var(--soft-rose);
            filter: blur(120px);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            z-index: -1;
            opacity: 0.6;
        }

        /* WRAPPER */
        .login-wrapper {
            max-width: 1000px;
            width: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(88, 47, 14, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 163, 115, 0.2);
            min-height: 600px;
            margin: auto;
        }

        /* LEFT */
        .login-left {
            width: 45%;
            padding: 60px;
            display: flex;
            flex-direction: column;
        }

        .back-home {
            color: var(--sage);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 40px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .back-home:hover {
            color: var(--primary-rose);
            transform: translateX(-5px);
        }

        .login-left h2 {
            color: var(--text-dark);
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .login-left p {
            color: var(--sage);
            font-size: 15px;
            margin-bottom: 35px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            padding: 15px 18px;
            border-radius: 14px;
            border: 1.5px solid #eee;
            background: #fff;
            font-size: 14px;
            transition: 0.3s;
            color: var(--text-dark);
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary-rose);
            box-shadow: 0 0 0 4px rgba(212, 163, 115, 0.1);
        }

        /* CHECKBOX */
        .agree-box {
            margin-top: 10px;
            margin-bottom: 15px;
            padding: 16px 18px;
            border-radius: 14px;
            background: #fff7ed;
            border: 1px solid rgba(212, 163, 115, 0.4);
        }

        .agree-check {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            cursor: pointer;
            line-height: 1.5;
        }

        .agree-check input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--primary-rose);
        }

        .agree-check span {
            color: var(--sage);
            font-weight: 600;
        }

        .agree-check strong {
            color: var(--text-dark);
            font-weight: 800;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: var(--primary-rose);
            color: #fff;
            border-radius: 14px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            font-size: 16px;
            transition: 0.4s;
            margin-top: 10px;
            box-shadow: 0 10px 20px rgba(212, 163, 115, 0.2);
        }

        .btn-login:hover {
            background: var(--text-dark);
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(88, 47, 14, 0.2);
        }

        .error-msg {
            background: #fff5f5;
            color: #c53030;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border: 1px solid #feb2b2;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* REGISTER LINK */
        .register-link {
            margin-top: auto;
            padding-top: 30px;
            text-align: center;
            font-size: 14px;
            color: var(--sage);
        }

        .register-link a {
            color: var(--primary-rose);
            text-decoration: none;
            font-weight: 700;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* RIGHT */
        .login-right {
            width: 55%;
            background: linear-gradient(135deg, rgba(88, 47, 14, 0.8), rgba(212, 163, 115, 0.7)),
                url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 50px;
            text-align: center;
        }

        .login-right h1 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
            letter-spacing: -1px;
        }

        .login-right .divider {
            width: 60px;
            height: 4px;
            background: var(--soft-rose);
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .login-right p {
            font-size: 16px;
            opacity: 0.9;
            font-weight: 400;
            max-width: 320px;
            line-height: 1.6;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .login-wrapper {
                flex-direction: column-reverse;
                height: auto;
            }

            .login-left,
            .login-right {
                width: 100%;
            }

            .login-right {
                padding: 60px 40px;
            }

            .login-left {
                padding: 40px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <div class="login-left">
            <a href="../index.php" class="back-home">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Beranda
            </a>

            <h2>Selamat Datang</h2>
            <p>Silakan masuk ke akun Anda untuk melanjutkan proses pendaftaran atau memeriksa status seleksi.</p>

            <?php if ($error): ?>
                <div class="error-msg">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span><?= $error ?></span>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Email Pendaftar</label>
                    <input type="email" name="email" placeholder="nama@email.com" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <!-- CHECKBOX POLICY PRIVACY -->
                <div class="agree-box">
                    <label class="agree-check">
                        <input type="checkbox" name="agree" required>
                        <span>
                            Saya setuju dengan <strong>Policy</strong> dan <strong>Privacy</strong>.
                        </span>
                    </label>
                </div>

                <button type="submit" class="btn-login">Masuk Sekarang</button>
            </form>

            <div class="register-link">
                Belum memiliki akun? <a href="register.php">Buat Akun Baru</a>
            </div>
        </div>

        <div class="login-right">
            <h1>Mulai Langkah<br>Hebatmu Disini</h1>
            <div class="divider"></div>
            <p>Bergabunglah bersama komunitas akademik Universitas Jakarta dan raih masa depan impian Anda.</p>
        </div>

    </div>

</body>

</html>
