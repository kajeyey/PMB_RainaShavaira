<?php
require_once '../config.php';

// Proteksi Halaman
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Fungsi Bersihkan Input
if (!function_exists('clean_input')) {
    function clean_input($data)
    {
        global $conn;
        return mysqli_real_escape_string($conn, htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8'));
    }
}

// Proses Update Data
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_data'])) {
    $id_calon = clean_input($_POST['id_calon']);
    $nama_lengkap = clean_input($_POST['nama_lengkap']);
    $email = clean_input($_POST['email']);
    $no_hp = clean_input($_POST['no_hp']);
    $asal_sekolah = clean_input($_POST['asal_sekolah']);
    $jurusan_pilihan = clean_input($_POST['jurusan_pilihan']);
    $alamat = clean_input($_POST['alamat']);
    $status_test = clean_input($_POST['status_test']);

    $query_update = "UPDATE calon_mahasiswa SET 
        nama_lengkap = '$nama_lengkap',
        email = '$email',
        no_hp = '$no_hp',
        asal_sekolah = '$asal_sekolah',
        jurusan_pilihan = '$jurusan_pilihan',
        alamat = '$alamat',
        status_test = '$status_test'
        WHERE id_calon = '$id_calon'";

    if (mysqli_query($conn, $query_update)) {
        $success = "Data berhasil diupdate!";
    } else {
        $error = "Gagal update data: " . mysqli_error($conn);
    }
}

// Ambil Data Semua Pendaftar
$query_all = "SELECT * FROM calon_mahasiswa ORDER BY tanggal_daftar DESC";
$result_all = mysqli_query($conn, $query_all);

$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Pendaftar - PMB PORTAL</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-rose: #d4a373;
            --soft-rose: #faedcd;
            --accent-pink: #ccd5ae;
            --bg-grad: linear-gradient(120deg, #fdfcfb 0%, #e2d1c3 100%);
            --glass: rgba(255, 255, 255, 0.85);
            --text-dark: #6b705c;
            --danger: #e74c3c;
            --success: #27ae60;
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

        /* NAVIGATION (Identik Dashboard) */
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
            letter-spacing: 1px;
        }

        table td {
            padding: 20px 15px;
            background: #fff;
            font-size: 13px;
            border-top: 1px solid #f8f9fa;
            border-bottom: 1px solid #f8f9fa;
            vertical-align: middle;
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

        .proses {
            background: #faedcd;
            color: #d4a373;
        }

        .info {
            background: #e0e7ff;
            color: #4338ca;
        }

        /* BUTTONS */
        .btn-action {
            padding: 8px 15px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            transition: 0.3s;
            border: 1px solid transparent;
            display: inline-block;
            cursor: pointer;
            margin-right: 5px;
        }

        .btn-edit {
            background: #e8f5e9;
            color: var(--success);
        }

        .btn-edit:hover {
            background: var(--success);
            color: white;
        }

        .btn-delete {
            background: #fceaea;
            color: var(--danger);
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
        }

        .info-count {
            background: var(--soft-rose);
            color: var(--primary-rose);
            padding: 10px 20px;
            border-radius: 15px;
            display: inline-block;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            margin: 50px auto;
            padding: 40px;
            border-radius: 30px;
            width: 90%;
            max-width: 600px;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            font-size: 20px;
            font-weight: 700;
            color: #582f0e;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .close-modal {
            font-size: 30px;
            font-weight: 300;
            color: #999;
            cursor: pointer;
            line-height: 1;
        }

        .close-modal:hover {
            color: var(--danger);
        }

        /* FORM */
        .form-row {
            margin-bottom: 20px;
        }

        .form-row label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #a5a58d;
            text-transform: uppercase;
        }

        .form-row input,
        .form-row select,
        .form-row textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            font-size: 14px;
            background: #fff;
            transition: 0.3s;
            color: var(--text-dark);
        }

        .form-row input:focus,
        .form-row select:focus,
        .form-row textarea:focus {
            outline: none;
            border-color: var(--primary-rose);
            box-shadow: 0 0 0 4px rgba(212, 163, 115, 0.1);
        }

        .btn-submit {
            background: var(--primary-rose);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
        }

        .btn-submit:hover {
            opacity: 0.9;
            transform: scale(1.01);
        }

        /* ALERT */
        .alert {
            padding: 15px 25px;
            border-radius: 20px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .alert-success {
            background: #e9edc9;
            color: #606c38;
        }

        .alert-error {
            background: #fceaea;
            color: var(--danger);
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
            <li class="<?= $page == 'soal.php' ? 'active' : '' ?>"><a href="soal.php">Kelola Soal</a></li>
            <li class="<?= $page == 'list_pendaftar.php' ? 'active' : '' ?>"><a href="list_pendaftar.php">Data
                    Pendaftaran</a></li>
            <li class="<?= $page == 'hasil_test.php' ? 'active' : '' ?>"><a href="hasil_test.php">Hasil Test</a></li>
            <li class="<?= $page == 'daftar_ulang.php' ? 'active' : '' ?>"><a href="daftar_ulang.php">Daftar Ulang</a>
            </li>
        </ul>

        <div style="font-size: 13px; font-weight: 700;">
            <span style="opacity: 0.5;">Admin:</span> <?= $_SESSION['admin_name'] ?? 'Admin'; ?> |
            <a href="logout.php" style="color: var(--primary-rose); text-decoration: none;">Exit</a>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-msg">
            <h1>Data Seluruh Pendaftar</h1>
            <p style="opacity: 0.7; font-size: 14px;">Manajemen data calon mahasiswa Universitas Terserah.</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <div class="info-count">
            ✨ Total Pendaftar Terdata: <b><?= mysqli_num_rows($result_all) ?></b> Mahasiswa
        </div>

        <div class="glass-panel">
            <div class="panel-title">Master Data Pendaftar</div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Student Details</th>
                            <th>Exam ID / Dept</th>
                            <th>Origin School</th>
                            <th>Exam Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($result_all) > 0):
                            while ($row = mysqli_fetch_assoc($result_all)):
                                $st = strtolower($row['status_test'] ?? '');
                                ?>
                                <tr>
                                    <td style="font-weight: 700; color: #a5a58d;"><?= $no++ ?></td>
                                    <td>
                                        <div style="font-weight: 700; color: #582f0e;"><?= $row['nama_lengkap'] ?></div>
                                        <div style="font-size: 11px; opacity: 0.6;"><?= $row['email'] ?></div>
                                    </td>
                                    <td>
                                        <code
                                            style="color: var(--primary-rose); font-weight: 800;"><?= $row['nomor_test'] ?></code>
                                        <div style="margin-top: 5px;">
                                            <span class="status-pill info"
                                                style="font-size: 9px;"><?= $row['jurusan_pilihan'] ?></span>
                                        </div>
                                    </td>
                                    <td><?= $row['asal_sekolah'] ?></td>
                                    <td>
                                        <?php if ($st == 'lulus'): ?>
                                            <span class="status-pill lulus">PASSED</span>
                                        <?php elseif ($st == 'tidak_lulus'): ?>
                                            <span class="status-pill gagal">FAILED</span>
                                        <?php else: ?>
                                            <span class="status-pill proses">PENDING</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="javascript:void(0)" class="btn-action btn-edit"
                                            onclick="openEditModal(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)">
                                            Edit
                                        </a>
                                        <a href="hapus_pendaftar.php?id=<?= $row['id_calon'] ?>"
                                            class="btn-action btn-delete"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            Remove
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile;
                        else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center; padding: 40px; opacity: 0.5;">
                                    No applicant data available yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span>Edit Data Pendaftar</span>
                <span class="close-modal" onclick="closeEditModal()">&times;</span>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="id_calon" id="edit_id_calon">

                <div class="form-row">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="edit_nama_lengkap" required>
                </div>

                <div class="form-row">
                    <label>Email</label>
                    <input type="email" name="email" id="edit_email" required>
                </div>

                <div class="form-row">
                    <label>No HP</label>
                    <input type="text" name="no_hp" id="edit_no_hp">
                </div>

                <div class="form-row">
                    <label>Asal Sekolah</label>
                    <input type="text" name="asal_sekolah" id="edit_asal_sekolah">
                </div>

                <div class="form-row">
                    <label>Jurusan Pilihan</label>
                    <select name="jurusan_pilihan" id="edit_jurusan_pilihan" required>
                        <option value="">Pilih Jurusan</option>
                        <option value="Teknik Informatika">Teknik Informatika</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Manajemen">Manajemen</option>
                        <option value="Akuntansi">Akuntansi</option>
                    </select>
                </div>

                <div class="form-row">
                    <label>Alamat</label>
                    <textarea name="alamat" id="edit_alamat" rows="3"></textarea>
                </div>

                <div class="form-row">
                    <label>Status Test</label>
                    <select name="status_test" id="edit_status_test" required>
                        <option value="belum_test">Belum Test</option>
                        <option value="lulus">Lulus</option>
                        <option value="tidak_lulus">Tidak Lulus</option>
                    </select>
                </div>

                <button type="submit" name="update_data" class="btn-submit">Update Data</button>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(data) {
            document.getElementById('edit_id_calon').value = data.id_calon;
            document.getElementById('edit_nama_lengkap').value = data.nama_lengkap;
            document.getElementById('edit_email').value = data.email;
            document.getElementById('edit_no_hp').value = data.no_hp || '';
            document.getElementById('edit_asal_sekolah').value = data.asal_sekolah || '';
            document.getElementById('edit_jurusan_pilihan').value = data.jurusan_pilihan || '';
            document.getElementById('edit_alamat').value = data.alamat || '';
            document.getElementById('edit_status_test').value = data.status_test || 'belum_test';

            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function (event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeEditModal();
            }
        }
    </script>

</body>

</html>