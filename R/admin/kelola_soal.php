<?php
include '../config.php';
session_start();

// Cek Login & Role
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ================= LOGIKA CRUD ================= */
// Hapus Soal
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM soal WHERE id_soal='$id'");
    header("Location: kelola_soal.php");
    exit;
}

// Tambah Soal
if (isset($_POST['tambah'])) {
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $a = mysqli_real_escape_string($conn, $_POST['a']);
    $b = mysqli_real_escape_string($conn, $_POST['b']);
    $c = mysqli_real_escape_string($conn, $_POST['c']);
    $d = mysqli_real_escape_string($conn, $_POST['d']);
    $jawaban = mysqli_real_escape_string($conn, $_POST['jawaban']);

    mysqli_query($conn, "INSERT INTO soal (pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_benar) 
                        VALUES ('$pertanyaan', '$a', '$b', '$c', '$d', '$jawaban')");
    header("Location: kelola_soal.php");
    exit;
}

// Edit Soal
if (isset($_POST['update'])) {
    $id = intval($_POST['id_soal']);
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $a = mysqli_real_escape_string($conn, $_POST['a']);
    $b = mysqli_real_escape_string($conn, $_POST['b']);
    $c = mysqli_real_escape_string($conn, $_POST['c']);
    $d = mysqli_real_escape_string($conn, $_POST['d']);
    $jawaban = mysqli_real_escape_string($conn, $_POST['jawaban']);

    mysqli_query($conn, "UPDATE soal SET
        pertanyaan='$pertanyaan', pilihan_a='$a', pilihan_b='$b', pilihan_c='$c', pilihan_d='$d', jawaban_benar='$jawaban'
        WHERE id_soal='$id'");
    header("Location: kelola_soal.php");
    exit;
}

$page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>PMB ONLINE - KELOLA SOAL</title>
    <style>
        :root {
            --dark-blue: #232a45;
            --active-blue: #3a57af;
            --bg-gray: #f4f7f6;
            --info-cyan: #00bcd4;
            --warn-yellow: #fff9c4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: var(--bg-gray);
            color: #333;
        }

        /* NAVBAR ATAS */
        .navbar {
            background: #fff;
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 40px;
            justify-content: space-between;
            border-bottom: 1px solid #ddd;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            color: var(--dark-blue);
        }

        .logo-area img {
            height: 40px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 25px;
            font-size: 14px;
            color: #666;
        }

        /* LAYOUT UTAMA */
        .container {
            display: flex;
            padding: 30px 40px;
            gap: 30px;
        }

        /* SIDEBAR KIRI */
        .sidebar {
            width: 260px;
            background: var(--dark-blue);
            border-radius: 8px;
            padding: 20px 15px;
            height: fit-content;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            margin-bottom: 8px;
        }

        .sidebar ul li a {
            display: block;
            padding: 12px 15px;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .sidebar ul li.active a {
            background: #fff;
            color: var(--dark-blue);
            font-weight: bold;
        }

        .sidebar ul li:not(.active) a:hover {
            background: var(--active-blue);
        }

        /* KONTEN KANAN */
        .main-content {
            flex: 1;
        }

        .content-header {
            background: var(--dark-blue);
            color: white;
            padding: 25px 30px;
            border-radius: 12px 12px 0 0;
        }

        .content-header h1 {
            font-size: 24px;
            border-bottom: 2px solid #f1c40f;
            display: inline-block;
            padding-bottom: 5px;
        }

        .content-header p {
            font-size: 13px;
            margin-top: 10px;
            opacity: 0.8;
        }

        .content-body {
            background: #fff;
            padding: 30px;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        /* CARD DAN FORM */
        .card-inner {
            border: 1px solid #eee;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .card-inner h3 {
            font-size: 16px;
            margin-bottom: 20px;
            color: var(--dark-blue);
            border-left: 4px solid var(--active-blue);
            padding-left: 10px;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 13px;
        }

        .btn-submit {
            background: var(--active-blue);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-edit {
            background: #f39c12;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 12px;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 12px;
        }

        /* LIST SOAL */
        .soal-box {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
            display: flex;
            justify-content: space-between;
        }

        .soal-text {
            flex: 1;
            padding-right: 20px;
        }

        .soal-text p {
            font-size: 13px;
            margin: 3px 0;
            color: #666;
        }

        .jawaban-benar {
            color: #27ae60;
            font-weight: bold;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo-area">
            <img
                src="https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_of_the_Ministry_of_Education_and_Culture_of_the_Republic_of_Indonesia.svg">
            <div>PMB ONLINE<br><small style="font-size: 10px; color: #777;">ADMIN PANEL 2025</small></div>
        </div>
        <ul class="nav-links">
            <li>Dashboard</li>
            <li>Informasi ▾</li>
            <li>Statistik ▾</li>
            <li style="font-weight: bold; color: var(--dark-blue);">👤 Admin</li>
        </ul>
    </nav>

    <div class="container">
        <aside class="sidebar">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li class="active"><a href="kelola_soal.php">Kelola Soal</a></li>
                <li><a href="list_pendaftar.php">Data Pendaftar</a></li>
                <li><a href="hasil_test.php">Hasil Seleksi</a></li>
                <li><a href="daftar_ulang.php">Konfirmasi</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="content-header">
                <h1>Kelola Soal Test</h1>
                <p>Halaman pengaturan materi ujian seleksi masuk mahasiswa</p>
            </div>

            <div class="content-body">

                <?php if (isset($_GET['edit'])):
                    $id = intval($_GET['edit']);
                    $res = mysqli_query($conn, "SELECT * FROM soal WHERE id_soal='$id'");
                    $edit = mysqli_fetch_assoc($res);
                    ?>
                    <div class="card-inner" style="background: #fffdf0;">
                        <h3>Edit Soal ID: #<?= $id ?></h3>
                        <form method="POST">
                            <input type="hidden" name="id_soal" value="<?= $edit['id_soal'] ?>">
                            <div class="form-group">
                                <label>PERTANYAAN</label>
                                <textarea name="pertanyaan" required><?= $edit['pertanyaan'] ?></textarea>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div class="form-group"><label>PILIHAN A</label><input type="text" name="a"
                                        value="<?= $edit['pilihan_a'] ?>" required></div>
                                <div class="form-group"><label>PILIHAN B</label><input type="text" name="b"
                                        value="<?= $edit['pilihan_b'] ?>" required></div>
                                <div class="form-group"><label>PILIHAN C</label><input type="text" name="c"
                                        value="<?= $edit['pilihan_c'] ?>" required></div>
                                <div class="form-group"><label>PILIHAN D</label><input type="text" name="d"
                                        value="<?= $edit['pilihan_d'] ?>" required></div>
                            </div>
                            <div class="form-group" style="width: 200px;">
                                <label>JAWABAN BENAR</label>
                                <select name="jawaban">
                                    <option value="a" <?= $edit['jawaban_benar'] == 'a' ? 'selected' : '' ?>>A</option>
                                    <option value="b" <?= $edit['jawaban_benar'] == 'b' ? 'selected' : '' ?>>B</option>
                                    <option value="c" <?= $edit['jawaban_benar'] == 'c' ? 'selected' : '' ?>>C</option>
                                    <option value="d" <?= $edit['jawaban_benar'] == 'd' ? 'selected' : '' ?>>D</option>
                                </select>
                            </div>
                            <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
                            <a href="kelola_soal.php" style="font-size: 13px; color: #666; margin-left: 10px;">Batal</a>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="card-inner">
                        <h3>Tambah Soal Baru</h3>
                        <form method="POST">
                            <div class="form-group">
                                <label>PERTANYAAN</label>
                                <textarea name="pertanyaan" placeholder="Ketik soal ujian..." required></textarea>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div class="form-group"><label>PILIHAN A</label><input type="text" name="a" required></div>
                                <div class="form-group"><label>PILIHAN B</label><input type="text" name="b" required></div>
                                <div class="form-group"><label>PILIHAN C</label><input type="text" name="c" required></div>
                                <div class="form-group"><label>PILIHAN D</label><input type="text" name="d" required></div>
                            </div>
                            <div class="form-group" style="width: 200px;">
                                <label>JAWABAN BENAR</label>
                                <select name="jawaban">
                                    <option value="a">Opsi A</option>
                                    <option value="b">Opsi B</option>
                                    <option value="c">Opsi C</option>
                                    <option value="d">Opsi D</option>
                                </select>
                            </div>
                            <button type="submit" name="tambah" class="btn-submit">+ Simpan Soal</button>
                        </form>
                    </div>
                <?php endif; ?>

                <div class="card-inner">
                    <h3>Bank Soal Saat Ini</h3>
                    <?php
                    $no = 1;
                    $q_soal = mysqli_query($conn, "SELECT * FROM soal ORDER BY id_soal DESC");
                    while ($row = mysqli_fetch_assoc($q_soal)):
                        ?>
                        <div class="soal-box">
                            <div class="soal-text">
                                <strong><?= $no++ ?>. <?= $row['pertanyaan'] ?></strong>
                                <p>A. <?= $row['pilihan_a'] ?> | B. <?= $row['pilihan_b'] ?></p>
                                <p>C. <?= $row['pilihan_c'] ?> | D. <?= $row['pilihan_d'] ?></p>
                                <span class="jawaban-benar">Kunci Jawaban: <?= strtoupper($row['jawaban_benar']) ?></span>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 5px;">
                                <a href="?edit=<?= $row['id_soal'] ?>" class="btn-edit text-center">Edit</a>
                                <a href="?delete=<?= $row['id_soal'] ?>" class="btn-delete"
                                    onclick="return confirm('Hapus soal ini?')">Hapus</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

            </div>
        </main>
    </div>
</body>

</html>