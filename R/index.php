<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>PMB ONLINE | Universitas Jakarta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary-rose: #d4a373;
            /* Champagne Gold dari Dashboard */
            --soft-rose: #faedcd;
            --text-dark: #582f0e;
            --sage: #6b705c;
            --glass: rgba(255, 255, 255, 0.8);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #fdfcfb;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* ================= NAVBAR AESTHETIC ================= */
        .navbar {
            height: 90px;
            background: var(--glass);
            backdrop-filter: blur(15px);
            padding: 0 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(212, 163, 115, 0.2);
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-area img {
            height: 45px;
            filter: sepia(0.5);
            /* Menyesuaikan tone logo dengan tema rose gold */
        }

        .brand-text strong {
            font-size: 20px;
            font-weight: 800;
            display: block;
            color: var(--primary-rose);
            letter-spacing: -0.5px;
        }

        .brand-text small {
            font-size: 11px;
            color: var(--sage);
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .admin-link {
            text-decoration: none;
            color: var(--primary-rose);
            font-size: 14px;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 50px;
            transition: 0.3s;
            border: 1px solid rgba(212, 163, 115, 0.3);
        }

        .admin-link:hover {
            background: var(--primary-rose);
            color: white;
            box-shadow: 0 8px 15px rgba(212, 163, 115, 0.2);
        }

        /* ================= HERO SECTION ================= */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            padding: 0 8%;
            position: relative;
            background: linear-gradient(135deg, rgba(253, 252, 251, 0.9), rgba(226, 209, 195, 0.7)),
                url('https://images.unsplash.com/photo-1541339907198-e08756defefe?q=80&w=2070&auto=format&fit=crop');
            /* Gambar kampus estetik */
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            max-width: 700px;
            animation: fadeInUp 1.2s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero h1 {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 25px;
            line-height: 1.1;
            color: var(--text-dark);
            letter-spacing: -2px;
        }

        .hero h1 span {
            color: var(--primary-rose);
            position: relative;
        }

        /* Aksen garis bawah estetik */
        .hero h1 span::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background: var(--soft-rose);
            z-index: -1;
            border-radius: 10px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 45px;
            color: var(--sage);
            font-weight: 400;
        }

        /* ================= BUTTONS ================= */
        .btn-group {
            display: flex;
            gap: 20px;
        }

        .btn {
            padding: 18px 35px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            border-radius: 15px;
            /* Menyesuaikan dengan gaya dashboard */
            transition: all 0.4s;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background-color: var(--primary-rose);
            color: white;
            box-shadow: 0 10px 25px rgba(212, 163, 115, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            opacity: 0.9;
            box-shadow: 0 15px 30px rgba(212, 163, 115, 0.4);
        }

        .btn-outline {
            background-color: white;
            color: var(--primary-rose);
            border: 2px solid var(--primary-rose);
        }

        .btn-outline:hover {
            background-color: var(--soft-rose);
            transform: translateY(-5px);
        }

        /* Decorative Elements */
        .circle-blur {
            position: absolute;
            width: 400px;
            height: 400px;
            background: var(--soft-rose);
            filter: blur(100px);
            border-radius: 50%;
            z-index: -1;
            top: 10%;
            right: 5%;
            opacity: 0.5;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 768px) {
            .navbar {
                padding: 0 5%;
            }

            .hero {
                text-align: center;
                justify-content: center;
            }

            .hero h1 {
                font-size: 38px;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="circle-blur"></div>

    <nav class="navbar">
        <div class="logo-area">
            <div class="brand-text">
                <strong>Universitas Jakarta</strong>
                <small>Selamat Datang di Web Universitas Jakarta</small>
            </div>
        </div>
        <div>
            <a href="admin/login.php" class="admin-link">Staff Login</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Masa Depan <span>Gemilang</span> Dimulai Sekarang</h1>
            <p>Wujudkan ambisimu bersama komunitas akademik yang inklusif dan inovatif. Pendaftaran Mahasiswa Baru Tahun
                Akademik 2025/2026 kini jauh lebih mudah dan transparan.</p>

            <div class="btn-group">
                <a href="user/login.php" class="btn btn-primary">Login CAMABA</a>
                <a href="user/register.php" class="btn btn-outline">Daftar Sekarang</a>
            </div>
        </div>
    </section>

</body>

</html>