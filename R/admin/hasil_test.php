<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Query mengambil data mahasiswa yang sudah test, diurutkan nilai tertinggi
$mahasiswa = mysqli_query($conn, "SELECT * FROM calon_mahasiswa WHERE status_test != 'belum_test' ORDER BY nilai_test DESC");
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Seleksi - PMB PORTAL</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-rose: #d4a373;
            /* Champagne Gold Tone */
            --soft-rose: #faedcd;
            --accent-pink: #ccd5ae;
            /* Sage accent */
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
            background: var(--bg-grad);
            background-attachment: fixed;
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* NAVIGATION (Sama dengan Dashboard) */
        .nav-glass {
            background: var(--glass);
            backdrop-filter: blur(10px);
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 50px;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .brand-logo {
            font-size: 20px;
            font-weight: 800;
            color: var(--primary-rose);
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-logo img {
            height: 35px;
            filter: sepia(0.5);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 10px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-size: 13px;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 50px;
            transition: 0.3s;
        }

        .nav-links li.active a {
            background: var(--primary-rose);
            color: white;
        }

        .nav-links a:hover:not(.active) {
            background: rgba(212, 163, 115, 0.1);
        }

        /* CONTAINER */
        .container {
            max-width: 1250px;
            margin: 40px auto;
            padding: 0 30px;
        }

        .welcome-msg {
            margin-bottom: 30px;
        }

        .welcome-msg h1 {
            font-size: 26px;
            font-weight: 700;
            color: #582f0e;
        }

        /* GLASS PANEL */
        .glass-panel {
            background: var(--glass);
            border-radius: 30px;
            padding: 35px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.02);
        }

        .panel-title {
            font-size: 16px;
            font-weight: 700;
            color: #582f0e;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-title::before {
            content: '';
            width: 6px;
            height: 18px;
            background: var(--primary-rose);
            border-radius: 10px;
        }

        /* TABLE STYLING */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        table th {
            text-align: left;
            padding: 0 15px;
            font-size: 11px;
            color: #a5a58d;
            text-transform: uppercase;
        }

        table td {
            padding: 20px 15px;
            background: #fff;
            font-size: 14px;
            border-top: 1px solid #f8f9fa;
            border-bottom: 1px solid #f8f9fa;
        }

        table td:first-child {
            border-left: 1px solid #f8f9fa;
            border-top-left-radius: 15px;
            border-bottom-left-radius: 15px;
        }

        table td:last-child {
            border-right: 1px solid #f8f9fa;
            border-top-right-radius: 15px;
            border-bottom-right-radius: 15px;
        }

        /* STATUS PILLS */
        .status-pill {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 10px;
            font-weight: 800;
            display: inline-block;
        }

        .lulus {
            background: #e9edc9;
            color: #606c38;
        }

        .gagal {
            background: #f9dcc4;
            color: #bc6c25;
        }

        code {
            color: var(--primary-rose);
            font-weight: 800;
            background: #fdfaf7;
            padding: 4px 8px;
            border-radius: 8px;
        }

        .info-bar {
            padding: 15px 25px;
            border-radius: 20px;
            margin-bottom: 30px;
            font-size: 14px;
            background: #faedcd;
            color: #d4a373;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>

<body>

    <nav class="nav-glass">
        <div class="brand-logo">
            <span>PMB PORTAL</span>
        </div>

        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="soal.php">Kelola Soal</a></li>
            <li><a href="list_pendaftar.php">Data Pendaftaran</a></li>
            <li class="active"><a href="hasil_test.php">Hasil Test</a></li>
            <li><a href="daftar_ulang.php">Daftar Ulang</a></li>
        </ul>

        <div style="font-size: 13px; font-weight: 700;">
            <span style="opacity: 0.5;">Admin:</span> <?= $_SESSION['admin_name'] ?? 'Sarah'; ?> |
            <a href="logout.php" style="color: var(--primary-rose); text-decoration: none;">Exit</a>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-msg">
            <h1>Hasil Seleksi Ujian</h1>
            <p style="opacity: 0.7; font-size: 14px;">Data kelulusan mahasiswa berdasarkan hasil ujian masuk.</p>
        </div>

        <div class="info-bar">
            <span>📊</span> Daftar di bawah ini diurutkan berdasarkan nilai test tertinggi secara otomatis.
        </div>

        <div class="glass-panel">
            <div class="panel-title">Peringkat Kelulusan</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">Rank</th>
                        <th>Mahasiswa</th>
                        <th>Nomor Test</th>
                        <th>Jurusan</th>
                        <th style="text-align: center;">Nilai</th>
                        <th>Status</th>
                        <th>Waktu Test</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($mahasiswa) > 0):
                        while ($row = mysqli_fetch_assoc($mahasiswa)):
                            $st = strtolower($row['status_test']);
                            ?>
                            <tr>
                                <td style="font-weight: 800; color: var(--primary-rose);">#<?= $no++ ?></td>
                                <td>
                                    <div style="font-weight: 700;"><?= $row['nama_lengkap'] ?></div>
                                    <div style="font-size: 11px; opacity: 0.6;"><?= $row['email'] ?></div>
                                </td>
                                <td><code><?= $row['nomor_test'] ?></code></td>
                                <td style="font-weight: 600;"><?= $row['jurusan_pilihan'] ?></td>
                                <td style="text-align: center;">
                                    <span
                                        style="font-size: 16px; font-weight: 800; color: #582f0e;"><?= $row['nilai_test'] ?></span>
                                </td>
                                <td>
                                    <?php if ($st == 'lulus'): ?>
                                        <span class="status-pill lulus">PASSED</span>
                                    <?php else: ?>
                                        <span class="status-pill gagal">FAILED</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size: 12px; opacity: 0.7;">
                                    <?= date('d M Y', strtotime($row['tanggal_daftar'])) ?><br>
                                    <?= date('H:i', strtotime($row['tanggal_daftar'])) ?> WIB
                                </td>
                            </tr>
                            <?php
                        endwhile;
                    else:
                        ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; opacity: 0.5;">
                                Belum ada data hasil ujian yang tersedia.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>