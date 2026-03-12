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
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Seleksi | Portal PMB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-rose: #d4a373; /* Wood brown */
            --soft-rose: #faedcd;   /* Cream wood */
            --text-dark: #582f0e;   /* Dark chocolate */
            --sage: #6b705c;        /* Sage green */
            --bg-cream: #fdfcfb;    /* Paper white */
            --white: #ffffff;
            --success: #2d6a4f;     /* Forest green */
            --danger: #c53030;      /* Terracotta */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: var(--bg-cream);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, var(--text-dark), var(--primary-rose));
            color: #fff;
            padding: 25px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(88, 47, 14, 0.15);
        }

        .header-left h1 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .header-left p {
            font-size: 13px;
            opacity: 0.9;
            font-weight: 400;
        }

        .btn-dashboard {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            padding: 10px 22px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-dashboard:hover {
            background: var(--white);
            color: var(--text-dark);
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* BANNER */
        .banner {
            background: linear-gradient(rgba(88, 47, 14, 0.75), rgba(88, 47, 14, 0.75)),
                        url('../assets/image/img2.jpg') center/cover;
            border-radius: 30px;
            padding: 70px 20px;
            text-align: center;
            margin-bottom: -60px;
            position: relative;
            z-index: 1;
            color: var(--white);
            border-bottom: 6px solid var(--primary-rose);
            box-shadow: 0 15px 30px rgba(88, 47, 14, 0.1);
        }

        .banner h1 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* DETAIL BOX */
        .detail-box {
            background: var(--white);
            border-radius: 30px;
            padding: 90px 40px 40px 40px;
            box-shadow: 0 20px 40px rgba(88, 47, 14, 0.06);
            position: relative;
            z-index: 0;
            border: 1px solid rgba(212, 163, 115, 0.1);
        }

        .detail-box h2 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 40px;
            color: var(--text-dark);
            font-weight: 800;
        }

        /* INFO GRID */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .info-card {
            background: var(--bg-cream);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            border: 1.5px solid #f1f1f1;
            transition: 0.3s;
        }

        .info-card:hover {
            border-color: var(--primary-rose);
            transform: translateY(-2px);
        }

        .info-card h3 {
            font-size: 11px;
            color: var(--sage);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .info-card p {
            font-size: 17px;
            font-weight: 800;
            color: var(--text-dark);
        }

        /* STATUS STYLES */
        .status-badge {
            display: inline-block;
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .lulus {
            color: var(--success) !important;
            background: #e9f5ee;
        }

        .tidak_lulus {
            color: var(--danger) !important;
            background: #fff5f5;
        }

        /* NEXT STEP BOX */
        .next-step {
            background: var(--soft-rose);
            border: 2px dashed var(--primary-rose);
            border-radius: 25px;
            padding: 35px;
            text-align: center;
            margin-top: 20px;
        }

        .next-step h3 {
            color: var(--text-dark);
            margin-bottom: 12px;
            font-size: 19px;
            font-weight: 800;
        }

        .next-step p {
            font-size: 14px;
            color: var(--sage);
            margin-bottom: 25px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        /* BUTTONS */
        .btn {
            background: var(--text-dark);
            color: #fff;
            padding: 16px 35px;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(88, 47, 14, 0.15);
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--primary-rose);
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(212, 163, 115, 0.3);
        }

        .btn-download {
            background: var(--success);
        }

        .btn-download:hover {
            background: #1b4332;
        }

        @media(max-width:768px) {
            .info-grid { grid-template-columns: 1fr; }
            .banner h1 { font-size: 22px; }
            .header { padding: 15px 20px; }
            .detail-box { padding: 80px 25px 30px 25px; }
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="header-left">
            <h1>Pusat Pengumuman</h1>
            <p>Sistem Seleksi Mahasiswa Baru Online</p>
        </div>
        <a href="dashboard.php" class="btn-dashboard"><i class="fa-solid fa-house"></i> Dashboard</a>
    </div>

    <div class="container">

        <?php if ($user['status_test'] == 'belum_test'): ?>
                <div class="detail-box" style="padding-top: 40px;">
                    <div style="text-align: center; padding: 40px 0;">
                        <i class="fa-solid fa-hourglass-half"
                            style="font-size: 60px; color: var(--primary-rose); margin-bottom: 25px; opacity: 0.5;"></i>
                        <h2>Belum Ada Data Ujian</h2>
                        <p style="color: var(--sage); margin-bottom: 35px; max-width: 400px; margin-left: auto; margin-right: auto;">
                            Anda belum mengikuti tahap seleksi online. Silakan selesaikan ujian Anda terlebih dahulu untuk melihat pengumuman kelulusan.
                        </p>
                        <a href="test.php" class="btn">Mulai Ujian Sekarang <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

        <?php else: ?>

                <div class="banner">
                    <h1><i class="fa-solid fa-scroll"></i> Hasil Seleksi Online</h1>
                </div>

                <div class="detail-box">
                    <h2>Laporan Hasil Ujian Masuk</h2>

                    <div class="info-grid">
                        <div class="info-card">
                            <h3>Nomor Test</h3>
                            <p><?= $user['nomor_test']; ?></p>
                        </div>

                        <div class="info-card">
                            <h3>Keputusan Seleksi</h3>
                            <p class="status-badge <?= $user['status_test']; ?>">
                                <i class="fa-solid <?= $user['status_test'] == 'lulus' ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
                                <?= $user['status_test'] == 'lulus' ? 'DINYATAKAN LULUS' : 'BELUM LULUS'; ?>
                            </p>
                        </div>

                        <div class="info-card">
                            <h3>Kualifikasi</h3>
                            <p>STANDAR KOMPETENSI</p>
                        </div>

                        <div class="info-card">
                            <h3>Status Registrasi</h3>
                            <p style="color: var(--sage); font-size: 15px;">
                                <?= $user['status_test'] == 'lulus' ? 'Terverifikasi' : 'Tidak Memenuhi Syarat'; ?>
                            </p>
                        </div>

                        <?php if (!empty($user['nim'])): ?>
                                <div class="info-card" style="grid-column: span 2; background: var(--text-dark); border: none;">
                                    <h3 style="color: rgba(255,255,255,0.6);">Nomor Induk Mahasiswa (NIM) Resmi</h3>
                                    <p style="color: var(--primary-rose); font-size: 32px; letter-spacing: 3px;"><?= $user['nim']; ?></p>
                                </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($user['status_test'] == 'lulus'): ?>
                            <div class="next-step">
                                <?php if (empty($user['nim'])): ?>
                                        <i class="fa-solid fa-envelope-open-text"
                                            style="font-size: 35px; color: var(--primary-rose); margin-bottom: 20px;"></i>
                                        <h3>Selamat atas Keberhasilan Anda!</h3>
                                        <p>Anda telah memenuhi kriteria akademik universitas. Langkah selanjutnya adalah melakukan pendaftaran ulang untuk penerbitan NIM.</p>
                                        <a href="daftar_ulang.php" class="btn">Proses Daftar Ulang <i class="fa-solid fa-arrow-right"></i></a>
                                <?php else: ?>
                                        <i class="fa-solid fa-award"
                                            style="font-size: 35px; color: var(--success); margin-bottom: 20px;"></i>
                                        <h3>Pendaftaran Selesai</h3>
                                        <p>Data mahasiswa Anda telah tercatat secara resmi di sistem pangkalan data universitas. Silakan cetak bukti kelulusan untuk keperluan arsip.</p>
                                        <a href="suratper.php" class="btn btn-download"><i class="fa-solid fa-file-pdf"></i> Unduh Surat Kelulusan (PDF)</a>
                                <?php endif; ?>
                            </div>
                    <?php else: ?>
                            <div class="next-step" style="background: #fff5f5; border-color: var(--danger);">
                                <i class="fa-solid fa-mug-hot" style="font-size: 35px; color: var(--danger); margin-bottom: 20px; opacity: 0.6;"></i>
                                <h3 style="color: var(--danger);">Tetap Bersemangat</h3>
                                <p>Terima kasih atas partisipasi Anda. Mohon maaf, skor ujian Anda belum mencapai ambang batas yang ditentukan. Anda dapat mencoba kembali di gelombang pendaftaran berikutnya.</p>
                            </div>
                    <?php endif; ?>

                </div>

        <?php endif; ?>

    </div>

</body>
</html>