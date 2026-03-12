<?php
// File: admin/daftar_ulang.php
require_once '../config.php';

// Proteksi Halaman
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Ambil data mahasiswa yang sudah daftar ulang
$query_mhs = "SELECT * FROM calon_mahasiswa WHERE status_daftar_ulang = 'Sudah' ORDER BY tanggal_daftar DESC";
$mahasiswa = mysqli_query($conn, $query_mhs);

$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Ulang - PMB Admin</title>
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

        /* NAVIGATION (Identik dengan Dashboard) */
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

        .header-section {
            margin-bottom: 30px;
        }

        .header-section h1 {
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

        .info-bar {
            padding: 15px 25px;
            border-radius: 20px;
            margin-bottom: 30px;
            font-size: 14px;
            background: #e9edc9;
            /* Sage soft */
            color: #606c38;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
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
            letter-spacing: 1px;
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

        .nim-badge {
            background: var(--soft-rose);
            color: #bc6c25;
            padding: 5px 12px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-weight: 800;
            font-size: 13px;
        }

        .status-pill {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 10px;
            font-weight: 800;
            background: #e9edc9;
            color: #606c38;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .contact-info {
            font-size: 12px;
            opacity: 0.7;
            margin-top: 3px;
        }

        .empty-state {
            text-align: center;
            padding: 50px;
            color: #a5a58d;
        }
    </style>
</head>

<body>

    <nav class="nav-glass">
        <div class="brand-logo">
            <span>PMB PORTAL</span>
        </div>

        <ul class="nav-links">
            <li class="<?= $page == 'dashboard.php' ? 'active' : '' ?>"><a href="dashboard.php">Dashboard</a></li>
            <li><a href="soal.php">Kelola Soal</a></li>
            <li><a href="list_pendaftar.php">Data Pendaftaran</a></li>
            <li><a href="hasil_test.php">Hasil Test</a></li>
            <li class="<?= $page == 'daftar_ulang.php' ? 'active' : '' ?>"><a href="daftar_ulang.php">Daftar Ulang</a>
            </li>
        </ul>

        <div style="font-size: 13px; font-weight: 700;">
            <span style="opacity: 0.5;">Admin:</span> <?= $_SESSION['admin_name'] ?? 'Sarah'; ?> |
            <a href="logout.php" style="color: var(--primary-rose); text-decoration: none;">Exit</a>
        </div>
    </nav>

    <div class="container">
        <div class="header-section">
            <h1>Data Daftar Ulang</h1>
            <p style="opacity: 0.7; font-size: 14px;">Manajemen mahasiswa yang telah resmi melakukan verifikasi
                pendaftaran.</p>
        </div>

        <div class="glass-panel">
            <div class="info-bar">
                <span>✨</span>
                Daftar ini berisi mahasiswa yang telah dinyatakan LULUS dan menyelesaikan Verifikasi Daftar Ulang.
            </div>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>NIM & Identitas</th>
                            <th>Kontak</th>
                            <th>Program Studi</th>
                            <th>Nilai</th>
                            <th>Status Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($mahasiswa) > 0):
                            while ($row = mysqli_fetch_assoc($mahasiswa)):
                                ?>
                                <tr>
                                    <td style="font-weight: 700; color: var(--primary-rose);"><?= $no++ ?></td>
                                    <td>
                                        <div class="nim-badge"><?= $row['nim'] ?></div>
                                        <div style="font-weight: 700; margin-top: 8px; color: #582f0e;">
                                            <?= $row['nama_lengkap'] ?></div>
                                        <div style="font-size: 10px; opacity: 0.5;">Reg:
                                            <?= date('d M Y', strtotime($row['tanggal_daftar'])) ?></div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600;"><?= $row['email'] ?></div>
                                        <div class="contact-info">📞 <?= $row['no_hp'] ?></div>
                                        <div class="contact-info">🏠 <?= $row['no_kerabat'] ?> (Kerabat)</div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 700; color: var(--text-dark);"><?= $row['jurusan_pilihan'] ?>
                                        </div>
                                        <div style="font-size: 11px; opacity: 0.6;">Reguler S1</div>
                                    </td>
                                    <td>
                                        <div style="font-size: 18px; font-weight: 800; color: var(--primary-rose);">
                                            <?= $row['nilai_test'] ?></div>
                                    </td>
                                    <td>
                                        <span class="status-pill">
                                            ✔ VERIFIED
                                        </span>
                                    </td>
                                </tr>
                                <?php
                            endwhile;
                        else:
                            ?>
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <p>Belum ada data mahasiswa yang melakukan daftar ulang.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>