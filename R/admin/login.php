<?php
require_once '../config.php';

// Proteksi: Jika sudah login, lempar ke dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Menggunakan fungsi clean_input yang ada di sistem Anda
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Menyesuaikan query dengan database Anda
    $query = "SELECT * FROM admin WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);

        // Pengecekan password (disarankan menggunakan password_verify jika di-hash)
        // Jika masih plain text, gunakan: if($password == $admin['password'])
        if (password_verify($password, $admin['password']) || $password == $admin['password']) {
            $_SESSION['admin_id'] = $admin['id_admin'];
            $_SESSION['admin_name'] = $admin['nama_lengkap'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Password tidak sesuai!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Admin | PMB Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-rose: #d4a373;
            --soft-rose: #faedcd;
            --bg-grad: linear-gradient(120deg, #fdfcfb 0%, #e2d1c3 100%);
            --glass: rgba(255, 255, 255, 0.85);
            --text-dark: #6b705c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: var(--bg-grad);
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--text-dark);
        }

        .login-container {
            max-width: 900px;
            width: 100%;
            display: flex;
            background: var(--glass);
            backdrop-filter: blur(15px);
            border-radius: 30px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        /* Sisi Kiri: Visual */
        .login-side-image {
            width: 50%;
            background: linear-gradient(135deg, rgba(212, 163, 115, 0.8), rgba(250, 237, 205, 0.6)),
                url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #582f0e;
            padding: 40px;
            text-align: center;
        }

        .login-side-image img {
            height: 60px;
            margin-bottom: 20px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
        }

        /* Sisi Kanan: Form */
        .login-form-area {
            width: 50%;
            padding: 60px 50px;
            background: rgba(255, 255, 255, 0.4);
        }

        .back-link {
            text-decoration: none;
            color: var(--primary-rose);
            font-size: 13px;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 30px;
            transition: 0.3s;
        }

        .back-link:hover {
            opacity: 0.7;
        }

        h2 {
            font-size: 28px;
            color: #582f0e;
            margin-bottom: 10px;
            letter-spacing: -1px;
        }

        p.subtitle {
            font-size: 14px;
            margin-bottom: 35px;
            opacity: 0.7;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #a5a58d;
            text-transform: uppercase;
        }

        input {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 15px;
            font-size: 14px;
            background: white;
            transition: 0.3s;
            color: var(--text-dark);
        }

        input:focus {
            outline: none;
            border-color: var(--primary-rose);
            box-shadow: 0 0 0 4px rgba(212, 163, 115, 0.1);
        }

        .btn-submit {
            background: var(--primary-rose);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 15px;
            width: 100%;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(212, 163, 115, 0.2);
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(212, 163, 115, 0.3);
        }

        .error-box {
            background: #f9dcc4;
            color: #bc6c25;
            padding: 15px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 25px;
            border: 1px solid rgba(188, 108, 37, 0.2);
        }

        @media (max-width: 768px) {
            .login-side-image {
                display: none;
            }

            .login-form-area {
                width: 100%;
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="login-side-image">
            <h1 style="font-size: 32px; font-weight: 800; line-height: 1.1;">PMB<br>PORTAL</h1>
            <div style="width: 40px; height: 4px; background: white; margin: 20px 0; border-radius: 10px;"></div>
            <p style="font-size: 14px; font-weight: 500;">Management Control Panel</p>
        </div>

        <div class="login-form-area">
            <a href="../index.php" class="back-link">← Kembali ke Situs</a>

            <h2>Admin Login</h2>
            <p class="subtitle">Silakan masukkan akun pengelola Anda.</p>

            <?php if ($error): ?>
                <div class="error-box">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username / ID</label>
                    <input type="text" name="username" placeholder="Masukkan username" required autofocus>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-submit">Masuk ke Dashboard</button>
            </form>

            <p style="margin-top: 40px; font-size: 11px; opacity: 0.5; text-align: center;">
                &copy; 2024 PMB Online System. All Rights Reserved.
            </p>
        </div>
    </div>

</body>

</html>