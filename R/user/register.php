<?php
require_once '../config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, clean($_POST['nama_lengkap']));
    $email = mysqli_real_escape_string($conn, clean($_POST['email']));
    $password = clean($_POST['password']);
    $no_hp = mysqli_real_escape_string($conn, clean($_POST['no_hp']));
    $alamat = mysqli_real_escape_string($conn, clean($_POST['alamat']));
    $asal_sekolah = mysqli_real_escape_string($conn, clean($_POST['asal_sekolah']));
    $jurusan = mysqli_real_escape_string($conn, clean($_POST['jurusan_pilihan']));

    $check = mysqli_query($conn, "SELECT * FROM calon_mahasiswa WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = 'Email tersebut sudah terdaftar di sistem kami.';
    } else {
        $nomor_test = 'PMB-' . date('Y') . '-' . rand(1000, 9999);
        $query = "INSERT INTO calon_mahasiswa 
                  (nama_lengkap, email, password, no_hp, alamat, asal_sekolah, jurusan_pilihan, nomor_test) 
                  VALUES 
                  ('$nama', '$email', '$password', '$no_hp', '$alamat', '$asal_sekolah', '$jurusan', '$nomor_test')";

        if (mysqli_query($conn, $query)) {
            $success = 'Akun berhasil dibuat! Silakan login untuk melengkapi berkas.';
        } else {
            $error = 'Terjadi kendala pada server. Mohon coba beberapa saat lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Registrasi Mahasiswa Baru | PMB Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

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
            background-color: var(--bg-cream);
            padding: 60px 20px;
            min-height: 100vh;
            color: var(--text-dark);
            background-image: radial-gradient(circle at top right, var(--soft-rose), transparent 400px);
        }

        .wrapper {
            max-width: 850px;
            margin: auto;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(88, 47, 14, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 163, 115, 0.2);
        }

        /* HEADER SECTION */
        .header {
            background: linear-gradient(135deg, #582f0e, #d4a373);
            padding: 50px 30px;
            text-align: center;
            color: #fff;
            position: relative;
        }

        .header h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
            letter-spacing: -1px;
        }

        .header p {
            opacity: 0.9;
            font-weight: 400;
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--soft-rose);
            border-radius: 10px 10px 0 0;
        }

        /* CONTENT SECTION */
        .content {
            padding: 50px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-dark);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border: 1.5px solid #eee;
            background: #fff;
            border-radius: 14px;
            font-size: 14px;
            transition: 0.3s;
            color: var(--text-dark);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-rose);
            box-shadow: 0 0 0 4px rgba(212, 163, 115, 0.1);
        }

        .full-width {
            grid-column: 1 / -1;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        /* BUTTONS */
        .btn-submit {
            margin-top: 30px;
            width: 100%;
            background: var(--primary-rose);
            color: #fff;
            border: none;
            padding: 18px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 14px;
            cursor: pointer;
            transition: 0.4s;
            box-shadow: 0 10px 20px rgba(212, 163, 115, 0.2);
        }

        .btn-submit:hover {
            background: var(--text-dark);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(88, 47, 14, 0.2);
        }

        /* ALERT */
        .alert {
            padding: 18px;
            margin-bottom: 30px;
            border-radius: 14px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* FOOTER LINK */
        .footer-text {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #f1f1f1;
        }

        .footer-text p {
            margin-bottom: 12px;
            color: var(--sage);
            font-size: 14px;
        }

        .footer-text a {
            color: var(--primary-rose);
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .footer-text a:hover {
            color: var(--text-dark);
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .content {
                padding: 30px 20px;
            }
            .header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <div class="header">
            <h1>Formulir Registrasi</h1>
            <p>Mulai perjalanan akademik Anda di Universitas Jakarta</p>
        </div>

        <div class="content">
            <?php if ($success): ?>
                    <div class="alert success">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>Selamat!</strong> <?= $success ?></span>
                    </div>
            <?php endif; ?>

            <?php if ($error): ?>
                    <div class="alert error">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>Mohon Maaf,</strong> <?= $error ?></span>
                    </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" placeholder="Sesuai Ijazah terakhir" required>
                    </div>

                    <div class="form-group">
                        <label>Email Aktif</label>
                        <input type="email" name="email" placeholder="nama@email.com" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Min. 6 karakter" required>
                    </div>

                    <div class="form-group">
                        <label>No. WhatsApp</label>
                        <input type="text" name="no_hp" placeholder="08xxxxxxxxxx" required>
                    </div>

                    <div class="form-group">
                        <label>Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" placeholder="SMA / SMK / MA / Sederajat" required>
                    </div>

                    <div class="form-group">
                        <label>Program Studi Pilihan</label>
                        <select name="jurusan_pilihan" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <option>Teknik Informatika</option>
                            <option>Sistem Informasi</option>
                            <option>Manajemen Bisnis</option>
                            <option>Akuntansi Terapan</option>
                            <option>Ilmu Komunikasi</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label>Alamat Tinggal</label>
                        <textarea name="alamat" placeholder="Tuliskan alamat lengkap sesuai KTP/Domisili" required></textarea>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Selesaikan Pendaftaran</button>
            </form>

            <div class="footer-text">
                <p>Sudah memiliki akun pendaftar? <a href="login.php">Masuk Sekarang</a></p>
                <p><a href="../index.php">← Kembali ke Halaman Utama</a></p>
            </div>
        </div>
    </div>

</body>

</html>