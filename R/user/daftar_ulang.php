<?php
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT * FROM calon_mahasiswa WHERE id_calon = '$user_id'"
));

// Cek status lulus
if ($user['status_test'] != 'lulus') {
    header('Location: dashboard.php');
    exit();
}

// Cek sudah daftar ulang
if ($user['status_daftar_ulang'] == 'sudah' && !isset($_GET['success'])) {
    header('Location: daftar_ulang.php?success=1');
    exit();
}

// Submit daftar ulang
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = date('Y') . '01' . str_pad($user_id, 4, '0', STR_PAD_LEFT);
    $no_kerabat = mysqli_real_escape_string($conn, $_POST['no_kerabat']);

    mysqli_query($conn, "
        UPDATE calon_mahasiswa 
        SET status_daftar_ulang = 'sudah', 
            nim = '$nim',
            no_kerabat = '$no_kerabat' 
        WHERE id_calon = '$user_id'
    ");

    header('Location: daftar_ulang.php?success=1');
    exit();
}

$success = isset($_GET['success']);
if ($success) {
    $user = mysqli_fetch_assoc(mysqli_query(
        $conn,
        "SELECT * FROM calon_mahasiswa WHERE id_calon = '$user_id'"
    ));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulang | Portal PMB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-wood: #d4a373;
            --soft-cream: #faedcd;
            --text-dark: #582f0e;
            --sage-muted: #6b705c;
            --bg-paper: #fdfcfb;
            --white: #ffffff;
            --success-forest: #2d6a4f;
            --input-bg: #fefae0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: var(--bg-paper);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, var(--text-dark), var(--primary-wood));
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(88, 47, 14, 0.15);
        }

        .navbar h1 {
            color: #fff;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .navbar a {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: 0.3s;
        }

        .navbar a:hover {
            background: #fff;
            color: var(--text-dark);
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 0 20px;
        }

        /* CARD STYLE */
        .card {
            background: var(--white);
            padding: 45px;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(88, 47, 14, 0.06);
            border: 1px solid rgba(212, 163, 115, 0.1);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: var(--primary-wood);
        }

        .alert-lulus {
            background: var(--bg-paper);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 35px;
            text-align: center;
            border: 1.5px solid var(--soft-cream);
        }

        .alert-lulus i {
            font-size: 45px;
            color: var(--primary-wood);
            margin-bottom: 15px;
        }

        .alert-lulus h2 {
            color: var(--text-dark);
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .form-box {
            background: #faf9f6;
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #f0efeb;
        }

        .form-box label {
            display: block;
            font-size: 10px;
            text-transform: uppercase;
            color: var(--sage-muted);
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: 1px;
        }

        .form-box span {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-dark);
        }

        /* INPUT SECTION */
        .input-kerabat {
            background: var(--input-bg);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            border: 1px solid var(--soft-cream);
        }

        .input-kerabat label {
            display: block;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 12px;
            font-size: 15px;
        }

        .input-kerabat input {
            width: 100%;
            padding: 15px;
            border-radius: 12px;
            border: 1.5px solid #e9edc9;
            font-size: 16px;
            background: var(--white);
            color: var(--text-dark);
            outline: none;
            transition: 0.3s;
        }

        .input-kerabat input:focus {
            border-color: var(--primary-wood);
            box-shadow: 0 0 0 4px rgba(212, 163, 115, 0.1);
        }

        .btn-confirm {
            width: 100%;
            background: var(--text-dark);
            color: #fff;
            border: none;
            padding: 18px;
            font-size: 15px;
            font-weight: 700;
            border-radius: 15px;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 20px rgba(88, 47, 14, 0.15);
        }

        .btn-confirm:hover {
            background: var(--primary-wood);
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(212, 163, 115, 0.2);
        }

        /* SUCCESS STATE */
        .success-card {
            background: var(--white);
            padding: 60px 40px;
            border-radius: 35px;
            text-align: center;
            box-shadow: 0 25px 50px rgba(88, 47, 14, 0.08);
            border: 1px solid var(--soft-cream);
        }

        .success-card i {
            font-size: 70px;
            color: var(--success-forest);
            margin-bottom: 25px;
        }

        .success-card h2 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .nim-label {
            margin-top: 35px;
            color: var(--sage-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
        }

        .nim-box {
            background: var(--text-dark);
            color: var(--primary-wood);
            margin: 15px auto 35px auto;
            padding: 20px 45px;
            font-size: 38px;
            font-weight: 800;
            border-radius: 20px;
            width: fit-content;
            letter-spacing: 6px;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }

        .btn-outline {
            text-decoration: none;
            display: inline-block;
            padding: 14px 35px;
            border: 2px solid var(--text-dark);
            color: var(--text-dark);
            border-radius: 50px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-outline:hover {
            background: var(--text-dark);
            color: #fff;
        }

        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .navbar { padding: 15px 20px; }
            .card { padding: 30px 20px; }
            .nim-box { font-size: 28px; padding: 15px 30px; }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h1><i class="fa-solid fa-id-card-clip"></i> Registrasi Mahasiswa</h1>
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
    </div>

    <div class="container">

        <?php if ($success): ?>

            <div class="success-card">
                <i class="fa-solid fa-circle-check"></i>
                <h2>Registrasi Berhasil!</h2>
                <p style="color: var(--sage-muted);">Selamat, data Anda telah divalidasi dan Anda resmi menjadi bagian dari Civitas Akademika.</p>

                <div class="nim-label">Nomor Induk Mahasiswa (NIM)</div>
                <div class="nim-box">
                    <?php echo $user['nim']; ?>
                </div>

                <div class="next-info">
                    <p style="font-size: 14px; margin-bottom: 30px; color: var(--sage-muted);">Gunakan NIM di atas untuk login ke Sistem Informasi Akademik (SIAKAD) dan keperluan administrasi lainnya.</p>
                    <a href="dashboard.php" class="btn-outline">Kembali ke Dashboard</a>
                </div>
            </div>

        <?php else: ?>

            <div class="card">
                <div class="alert-lulus">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <h2>Selamat, <?php echo explode(' ', trim($user['nama_lengkap']))[0]; ?>!</h2>
                    <p style="color: var(--sage-muted);">Langkah terakhir, konfirmasikan data untuk mendapatkan identitas mahasiswa Anda.</p>
                </div>

                <div class="form-grid">
                    <div class="form-box">
                        <label>Nama Mahasiswa</label>
                        <span><?php echo $user['nama_lengkap']; ?></span>
                    </div>
                    <div class="form-box">
                        <label>Program Studi</label>
                        <span><?php echo $user['jurusan_pilihan']; ?></span>
                    </div>
                </div>

                <form method="POST">
                    <div class="input-kerabat">
                        <label for="no_kerabat">
                            <i class="fa-solid fa-phone-flip" style="margin-right: 8px; color: var(--primary-wood);"></i> 
                            Nomor HP Kerabat / Orang Tua
                        </label>
                        <input type="text" name="no_kerabat" id="no_kerabat" placeholder="Contoh: 081234567890" required>
                        <p style="font-size: 11px; color: var(--sage-muted); margin-top: 12px; font-style: italic;">
                            * Informasi ini digunakan sebagai kontak darurat akademik.
                        </p>
                    </div>

                    <button type="submit" class="btn-confirm"
                        onclick="return confirm('Konfirmasi Daftar Ulang? NIM Anda akan diterbitkan secara otomatis.')">
                        <i class="fa-solid fa-file-signature"></i> SELESAIKAN PENDAFTARAN
                    </button>
                </form>
            </div>

        <?php endif; ?>

    </div>
</body>

</html>