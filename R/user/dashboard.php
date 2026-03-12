<?php
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM calon_mahasiswa WHERE id_calon = '$user_id'")
);

$foto = (!empty($user['foto']) && file_exists('../uploads/' . $user['foto']))
    ? '../uploads/' . $user['foto']
    : 'https://ui-avatars.com/api/?name=' . urlencode($user['nama_lengkap'] ?? 'User') . '&background=d4a373&color=fff';

$nama_user = $user['nama_lengkap'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Calon Mahasiswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-rose: #d4a373;
            --soft-rose: #faedcd;
            --text-dark: #582f0e;
            --sage: #6b705c;
            --bg-cream: #fdfcfb;
            --white: #ffffff;
            --danger: #c53030;
            --success: #2d6a4f;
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
            min-height: 100vh;
        }

        /* ================= HEADER ================= */
        .header {
            background: linear-gradient(135deg, #582f0e, #d4a373);
            color: var(--white);
            padding: 60px 40px 100px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left h1 {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .header-left p {
            font-size: 15px;
            margin-top: 5px;
            opacity: .9;
            font-weight: 300;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 20px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header-right .avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--soft-rose);
        }

        .header-right span {
            font-size: 14px;
            font-weight: 700;
        }

        .btn-logout {
            padding: 12px 24px;
            border-radius: 50px;
            background: var(--white);
            color: var(--text-dark);
            font-weight: 700;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-logout:hover {
            background: var(--danger);
            color: white;
            transform: translateY(-2px);
        }

        /* ================= INFO CARDS ================= */
        .info {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            padding: 0 40px;
            margin-top: -50px;
        }

        .info-card {
            background: var(--white);
            padding: 25px 20px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(88, 47, 14, 0.05);
            border: 1px solid rgba(212, 163, 115, 0.1);
            position: relative;
            overflow: hidden;
            transition: 0.3s ease;
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 4px;
            background: var(--primary-rose);
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(88, 47, 14, 0.1);
        }

        .info-card h3 {
            font-size: 10px;
            font-weight: 800;
            margin-bottom: 10px;
            color: var(--sage);
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .info-card p {
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
        }

        .status-lulus { color: var(--success) !important; }
        .status-gagal { color: var(--danger) !important; }

        /* ================= MENU SECTION ================= */
        .menu {
            padding: 60px 40px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .menu-card {
            background: var(--white);
            border-radius: 24px;
            padding: 35px;
            display: flex;
            gap: 25px;
            align-items: center;
            text-decoration: none;
            color: var(--text-dark);
            border: 1px solid rgba(212, 163, 115, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .menu-icon {
            width: 70px;
            height: 70px;
            background: var(--bg-cream);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--primary-rose);
            transition: 0.4s;
        }

        .menu-card h3 {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .menu-card p {
            font-size: 14px;
            color: var(--sage);
            line-height: 1.5;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(88, 47, 14, 0.1);
            border-color: var(--primary-rose);
        }

        .menu-card:hover .menu-icon {
            background: var(--primary-rose);
            color: white;
            transform: rotate(-5deg);
        }

        .menu-card.disabled {
            background: #f8f8f8;
            opacity: .5;
            pointer-events: none;
            cursor: not-allowed;
            filter: grayscale(1);
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1200px) {
            .info { grid-template-columns: repeat(3, 1fr); margin-top: 20px; }
        }

        @media (max-width: 768px) {
            .header { padding: 40px 20px 60px 20px; flex-direction: column; text-align: center; gap: 30px; }
            .info { grid-template-columns: 1fr 1fr; margin-top: 20px; padding: 0 20px; }
            .menu { padding: 40px 20px; }
            .menu-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="header-left">
            <h1>Portal Mahasiswa</h1>
            <p>Selamat datang kembali di sistem PMB Universitas Jakarta.</p>
        </div>

        <div class="header-right">
            <div class="user-profile">
                <img src="<?= $foto ?>" class="avatar" alt="User Profile">
                <span>Hi, <?= htmlspecialchars($nama_user); ?></span>
            </div>
            <a href="logout.php" class="btn-logout">Keluar</a>
        </div>
    </div>

    <div class="info">
        <div class="info-card">
            <h3>Nomor Test</h3>
            <p><?= $user['nomor_test'] ?: '-' ?></p>
        </div>

        <div class="info-card">
            <h3>Status Seleksi</h3>
            <p><?= strtoupper(str_replace('_', ' ', $user['status_test'] ?? '-')) ?></p>
        </div>

        <div class="info-card">
            <h3>Hasil Akhir</h3>
            <p>
                <?php
                $st = $user['status_test'] ?? '';
                if ($st == 'lulus') {
                    echo '<span class="status-lulus">LULUS</span>';
                } elseif ($st == 'tidak_lulus') {
                    echo '<span class="status-gagal">TIDAK LULUS</span>';
                } else {
                    echo '<span style="color:#d4a373">PROSES</span>';
                }
                ?>
            </p>
        </div>

        <div class="info-card">
            <h3>Daftar Ulang</h3>
            <p><?= ($user['status_daftar_ulang'] == 'sudah') ? 'SELESAI' : 'BELUM' ?></p>
        </div>

        <div class="info-card">
            <h3>NIM Anda</h3>
            <p><?= $user['nim'] ?: '-' ?></p>
        </div>
    </div>

    <div class="menu">
        <div class="menu-grid">

            <a href="test.php" class="menu-card <?= ($user['status_test'] != 'belum_test') ? 'disabled' : '' ?>">
                <div class="menu-icon"><i class="fa-solid fa-file-signature"></i></div>
                <div>
                    <h3>Mulai Ujian Seleksi</h3>
                    <p>Akses lembar soal test potensi akademik secara online.</p>
                </div>
            </a>

            <a href="hasil_test.php" class="menu-card">
                <div class="menu-icon"><i class="fa-solid fa-receipt"></i></div>
                <div>
                    <h3>Pengumuman Hasil</h3>
                    <p>Lihat rincian nilai dan surat keputusan kelulusan.</p>
                </div>
            </a>

            <a href="daftar_ulang.php" class="menu-card <?= ($user['status_test'] != 'lulus') ? 'disabled' : '' ?>">
                <div class="menu-icon"><i class="fa-solid fa-address-card"></i></div>
                <div>
                    <h3>Registrasi Ulang</h3>
                    <p>Lengkapi dokumen administratif untuk mendapatkan NIM.</p>
                </div>
            </a>

            <a href="profil.php" class="menu-card">
                <div class="menu-icon"><i class="fa-solid fa-user-gear"></i></div>
                <div>
                    <h3>Data Pribadi</h3>
                    <p>Perbarui informasi biodata dan berkas pendaftaran.</p>
                </div>
            </a>

            <a href="kartu_mahasiswa.php"
                class="menu-card <?= ($user['status_daftar_ulang'] != 'sudah') ? 'disabled' : '' ?>">
                <div class="menu-icon"><i class="fa-solid fa-id-badge"></i></div>
                <div>
                    <h3>Identitas Digital</h3>
                    <p>Cetak Kartu Tanda Mahasiswa (KTM) sementara Anda.</p>
                </div>
            </a>

        </div>
    </div>

</body>

</html>