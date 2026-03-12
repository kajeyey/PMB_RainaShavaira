<?php
require_once '../config.php';

function clean_input($data)
{
    global $conn;
    return mysqli_real_escape_string(
        $conn,
        htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8')
    );
}

function generate_nomor_test()
{
    global $conn;
    do {
        $nomor = 'TEST' . date('Ymd') . rand(10, 99);
        $cek = mysqli_query($conn, "SELECT id_calon FROM calon_mahasiswa WHERE nomor_test='$nomor'");
    } while (mysqli_num_rows($cek) > 0);
    return $nomor;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_manual'])) {
    $nama_lengkap = clean_input($_POST['nama_lengkap']);
    $email = clean_input($_POST['email']);
    $password = clean_input($_POST['password']);
    $no_hp = clean_input($_POST['no_hp']);
    $asal_sekolah = clean_input($_POST['asal_sekolah']);
    $jurusan_pilihan = clean_input($_POST['jurusan_pilihan']);
    $alamat = clean_input($_POST['alamat']);

    if ($nama_lengkap === '' || $email === '' || $password === '') {
        $error = "Nama, email, dan password wajib diisi!";
    } else {
        $cek = mysqli_query($conn, "SELECT id_calon FROM calon_mahasiswa WHERE email='$email'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $nomor_test = generate_nomor_test();

            $query = "INSERT INTO calon_mahasiswa 
            (nama_lengkap, email, password, no_hp, asal_sekolah, jurusan_pilihan, nomor_test, alamat, status_test, status_daftar_ulang)
            VALUES
            ('$nama_lengkap', '$email', '$hashed_password', '$no_hp', '$asal_sekolah', '$jurusan_pilihan', '$nomor_test', '$alamat', 'Belum Test', 'Belum')";

            if (mysqli_query($conn, $query)) {
                $success = "Data mahasiswa berhasil ditambahkan (No Test: $nomor_test)";
            } else {
                $error = "DB Error: " . mysqli_error($conn);
            }
        }
    }
}

// Stats Queries
$total_pendaftar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM calon_mahasiswa"))['total'];
$total_lulus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM calon_mahasiswa WHERE LOWER(status_test)='lulus'"))['total'];
$total_tidak_lulus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM calon_mahasiswa WHERE LOWER(status_test)='tidak_lulus'"))['total'];
$total_daftar_ulang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM calon_mahasiswa WHERE status_daftar_ulang='Sudah'"))['total'];
$total_soal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM soal_test"))['total'];

$query_mhs = "SELECT * FROM calon_mahasiswa ORDER BY id_calon DESC LIMIT 10";
$result_mhs = mysqli_query($conn, $query_mhs);

$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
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

        /* NAVIGATION */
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

        /* STATS */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--glass);
            padding: 25px;
            border-radius: 24px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.03);
            transition: 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card small {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            color: #a5a58d;
        }

        .stat-card h2 {
            font-size: 28px;
            color: var(--primary-rose);
            margin-top: 5px;
        }

        /* MAIN GRID */
        .main-grid {
            display: grid;
            grid-template-columns: 1fr 1.8fr;
            gap: 30px;
        }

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

        /* FORM ELEMENTS */
        .form-row {
            margin-bottom: 18px;
        }

        .form-row label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 7px;
            color: #a5a58d;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            font-size: 14px;
            background: #fff;
            transition: 0.3s;
            color: var(--text-dark);
        }

        input:focus {
            outline: none;
            border-color: var(--primary-rose);
            box-shadow: 0 0 0 4px rgba(212, 163, 115, 0.1);
        }

        .btn-aesthetic {
            background: var(--primary-rose);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 15px;
            width: 100%;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(212, 163, 115, 0.2);
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-aesthetic:hover {
            opacity: 0.9;
            transform: scale(1.01);
        }

        /* TABLE */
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

        .status-pill {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 10px;
            font-weight: 800;
        }

        .lulus {
            background: #e9edc9;
            color: #606c38;
        }

        .gagal {
            background: #f9dcc4;
            color: #bc6c25;
        }

        .proses {
            background: #faedcd;
            color: #d4a373;
        }

        /* ALERT */
        .notif {
            padding: 15px 25px;
            border-radius: 20px;
            margin-bottom: 30px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notif-ok {
            background: #e9edc9;
            color: #606c38;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>

    <nav class="nav-glass">
        <div class="brand-logo">
            <img src="https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_of_the_Ministry_of_Education_and_Culture_of_the_Republic_of_Indonesia.svg"
                alt="">
            <span>PMB PORTAL</span>
        </div>

        <ul class="nav-links">
            <li class="<?= $page == 'dashboard.php' ? 'active' : '' ?>"><a href="dashboard.php">Dashboard</a></li>
            <li><a href="soal.php">Kelola Soal</a></li>
            <li><a href="list_pendaftar.php">Data Pendaftaran</a></li>
            <li><a href="hasil_test.php">Hasil Test</a></li>
            <li><a href="daftar_ulang.php">Daftar Ulang</a></li>
        </ul>

        <div style="font-size: 13px; font-weight: 700;">
            <span style="opacity: 0.5;">Admin:</span> <?= $_SESSION['admin_name'] ?? 'Sarah'; ?> |
            <a href="logout.php" style="color: var(--primary-rose); text-decoration: none;">Exit</a>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-msg">
            <h1>Hello, Welcome Back!</h1>
            <p style="opacity: 0.7; font-size: 14px;">Here's what's happening with the admissions today.</p>
        </div>

        <?php if ($success): ?>
            <div class="notif notif-ok"><span>✔</span> <?= $success ?></div><?php endif; ?>

        <div class="stat-grid">
            <div class="stat-card"><small>Pendaftaran</small>
                <h2><?= $total_pendaftar ?></h2>
            </div>
            <div class="stat-card"><small>Lulus</small>
                <h2><?= $total_lulus ?></h2>
            </div>
            <div class="stat-card"><small>Tidak Lulus</small>
                <h2><?= $total_tidak_lulus ?></h2>
            </div>
            <div class="stat-card"><small>Verified</small>
                <h2><?= $total_daftar_ulang ?></h2>
            </div>
            <div class="stat-card"><small>Soal</small>
                <h2><?= $total_soal ?></h2>
            </div>
        </div>

        <div class="main-grid">
            <div class="glass-panel">
                <div class="panel-title">Manual Registration</div>
                <form method="POST">
                    <div class="form-row">
                        <label>FULL NAME</label>
                        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-row"><label>EMAIL</label><input type="email" name="email" required></div>
                        <div class="form-row"><label>PASSWORD</label><input type="password" name="password" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <label>ADDRESS</label>
                        <textarea name="alamat" rows="2"></textarea>
                    </div>
                    <div class="form-row">
                        <label>DEPARTMENT</label>
                        <select name="jurusan_pilihan" required>
                            <option value="">Choose...</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Manajemen">Manajemen</option>
                            <option value="Akuntansi">Akuntansi</option>
                        </select>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-row"><label>PHONE</label><input type="text" name="no_hp"></div>
                        <div class="form-row"><label>SCHOOL</label><input type="text" name="asal_sekolah"></div>
                    </div>
                    <button type="submit" name="tambah_manual" class="btn-aesthetic">Register Student</button>
                </form>
            </div>

            <div class="glass-panel">
                <div class="panel-title">Latest Applicants</div>
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Student Details</th>
                            <th>Exam ID</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result_mhs) > 0):
                            while ($mhs = mysqli_fetch_assoc($result_mhs)):
                                $st = strtolower($mhs['status_test'] ?? ''); ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 700;"><?= $mhs['nama_lengkap'] ?></div>
                                        <div style="font-size: 11px; opacity: 0.6;"><?= $mhs['jurusan_pilihan'] ?></div>
                                    </td>
                                    <td><code
                                            style="color: var(--primary-rose); font-weight: 800;"><?= $mhs['nomor_test'] ?></code>
                                    </td>
                                    <td>
                                        <?php if ($st == 'lulus'): ?>
                                            <span class="status-pill lulus">PASSED</span>
                                        <?php elseif ($st == 'tidak_lulus'): ?>
                                            <span class="status-pill gagal">FAILED</span>
                                        <?php else: ?>
                                            <span class="status-pill proses">PROCESS</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>