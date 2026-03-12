<?php
require_once '../config.php';

// Pastikan session sudah dimulai
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

function clean_input($data)
{
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8'));
}

/* --- LOGIKA DELETE --- */
if (isset($_GET['delete'])) {
    $id = clean_input($_GET['delete']);
    mysqli_query($conn, "DELETE FROM soal_test WHERE id_soal='$id'");
    header('Location: soal.php?msg=deleted');
    exit();
}

/* --- LOGIKA ADD / EDIT --- */
$success_msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id_soal'] ?? '';
    $pertanyaan = clean_input($_POST['pertanyaan']);
    $a = clean_input($_POST['pilihan_a']);
    $b = clean_input($_POST['pilihan_b']);
    $c = clean_input($_POST['pilihan_c']);
    $d = clean_input($_POST['pilihan_d']);
    $jawaban = clean_input($_POST['jawaban_benar']);
    $kategori = clean_input($_POST['kategori']);

    if ($id) {
        // Update data
        mysqli_query($conn, "UPDATE soal_test SET 
            pertanyaan='$pertanyaan', pilihan_a='$a', pilihan_b='$b', 
            pilihan_c='$c', pilihan_d='$d', jawaban_benar='$jawaban', 
            kategori='$kategori' WHERE id_soal='$id'");
        header('Location: soal.php?msg=success');
    } else {
        // Insert data
        mysqli_query($conn, "INSERT INTO soal_test 
            (pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_benar, kategori) 
            VALUES ('$pertanyaan', '$a', '$b', '$c', '$d', '$jawaban', '$kategori')");
        header('Location: soal.php?msg=success');
    }
    exit();
}

/* --- AMBIL DATA UNTUK FORM EDIT --- */
$edit = null;
if (isset($_GET['edit'])) {
    $id = clean_input($_GET['edit']);
    $res = mysqli_query($conn, "SELECT * FROM soal_test WHERE id_soal='$id'");
    $edit = mysqli_fetch_assoc($res);
}

/* --- AMBIL SEMUA DATA SOAL --- */
$soal_list = mysqli_query($conn, "SELECT * FROM soal_test ORDER BY id_soal DESC");
$page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Soal - PMB Portal</title>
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

        /* CONTAINER & LAYOUT */
        .container {
            max-width: 1250px;
            margin: 40px auto;
            padding: 0 30px;
        }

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
            text-transform: uppercase;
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

        input:focus,
        textarea:focus {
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
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(212, 163, 115, 0.2);
        }

        .btn-aesthetic:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        /* CARDS / LIST SOAL */
        .soal-scroll {
            max-height: 800px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .soal-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid #f8f9fa;
            transition: 0.3s;
        }

        .soal-card:hover {
            border-color: var(--primary-rose);
            transform: translateY(-3px);
        }

        .badge {
            font-size: 10px;
            font-weight: 800;
            padding: 6px 14px;
            border-radius: 50px;
            text-transform: uppercase;
            background: var(--soft-rose);
            color: var(--primary-rose);
        }

        .jawaban-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin: 20px 0;
            font-size: 13px;
        }

        .key-info {
            font-size: 12px;
            padding-top: 15px;
            border-top: 1px dashed #eee;
            color: #a5a58d;
        }

        .action-links {
            margin-top: 15px;
            display: flex;
            gap: 15px;
        }

        .action-links a {
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .link-edit {
            color: var(--primary-rose);
        }

        .link-delete {
            color: #bc6c25;
        }

        .notif {
            padding: 15px 25px;
            border-radius: 20px;
            margin-bottom: 30px;
            font-size: 14px;
            font-weight: 600;
            background: #e9edc9;
            color: #606c38;
            border: 1px solid rgba(0, 0, 0, 0.05);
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
            <li class="active"><a href="soal.php">Kelola Soal</a></li>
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
        <div style="margin-bottom: 30px;">
            <h1 style="color: #582f0e; font-size: 26px;">Question Bank</h1>
            <p style="opacity: 0.7; font-size: 14px;">Manage and organize entrance examination materials.</p>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="notif">
                <span>✔</span> <?= $_GET['msg'] == 'success' ? 'Changes saved successfully!' : 'Data has been removed.' ?>
            </div>
        <?php endif; ?>

        <div class="main-grid">
            <div class="glass-panel">
                <div class="panel-title"><?= $edit ? 'Edit Question' : 'Add New Question' ?></div>
                <form method="POST">
                    <?php if ($edit): ?>
                        <input type="hidden" name="id_soal" value="<?= $edit['id_soal'] ?>">
                    <?php endif; ?>

                    <div class="form-row">
                        <label>Question Text</label>
                        <textarea name="pertanyaan" rows="4" required
                            placeholder="Type the question here..."><?= $edit['pertanyaan'] ?? '' ?></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-row"><label>Option A</label><input name="pilihan_a" required
                                value="<?= $edit['pilihan_a'] ?? '' ?>"></div>
                        <div class="form-row"><label>Option B</label><input name="pilihan_b" required
                                value="<?= $edit['pilihan_b'] ?? '' ?>"></div>
                        <div class="form-row"><label>Option C</label><input name="pilihan_c" required
                                value="<?= $edit['pilihan_c'] ?? '' ?>"></div>
                        <div class="form-row"><label>Option D</label><input name="pilihan_d" required
                                value="<?= $edit['pilihan_d'] ?? '' ?>"></div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-row">
                            <label>Correct Answer</label>
                            <select name="jawaban_benar" required>
                                <option value="">Choose...</option>
                                <?php foreach (['a', 'b', 'c', 'd'] as $j): ?>
                                    <option value="<?= $j ?>" <?= (isset($edit) && $edit['jawaban_benar'] == $j) ? 'selected' : '' ?>>Option <?= strtoupper($j) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-row">
                            <label>Category</label>
                            <select name="kategori" required>
                                <option value="">Choose...</option>
                                <?php foreach (['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Sains', 'TIK'] as $k): ?>
                                    <option value="<?= $k ?>" <?= (isset($edit) && $edit['kategori'] == $k) ? 'selected' : '' ?>><?= $k ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit"
                        class="btn-aesthetic"><?= $edit ? 'Update Question' : 'Save Question' ?></button>

                    <?php if ($edit): ?>
                        <a href="soal.php"
                            style="display:block; text-align:center; margin-top:15px; font-size:12px; color: #a5a58d; text-decoration:none;">Cancel
                            Edit</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="glass-panel">
                <div class="panel-title">Available Questions</div>
                <div class="soal-scroll">
                    <?php if (mysqli_num_rows($soal_list) > 0):
                        $no = 1;
                        while ($r = mysqli_fetch_assoc($soal_list)): ?>
                            <div class="soal-card">
                                <span class="badge"><?= $r['kategori'] ?></span>
                                <div style="margin-top:15px; font-weight:700; font-size:15px; line-height:1.6; color: #582f0e;">
                                    <?= $no++ ?>. <?= $r['pertanyaan'] ?>
                                </div>
                                <div class="jawaban-grid">
                                    <div style="color: #6b705c;">A. <?= $r['pilihan_a'] ?></div>
                                    <div style="color: #6b705c;">B. <?= $r['pilihan_b'] ?></div>
                                    <div style="color: #6b705c;">C. <?= $r['pilihan_c'] ?></div>
                                    <div style="color: #6b705c;">D. <?= $r['pilihan_d'] ?></div>
                                </div>
                                <div class="key-info">
                                    Correct Answer: <strong
                                        style="color:var(--primary-rose)"><?= strtoupper($r['jawaban_benar']) ?></strong>
                                </div>
                                <div class="action-links">
                                    <a href="?edit=<?= $r['id_soal'] ?>" class="link-edit">Edit Details</a>
                                    <a href="?delete=<?= $r['id_soal'] ?>" class="link-delete"
                                        onclick="return confirm('Delete this question permanently?')">Remove</a>
                                </div>
                            </div>
                        <?php endwhile; else: ?>
                        <div style="text-align:center; opacity:0.5; padding: 60px 0;">
                            <p>No questions found in the database.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</body>

</html>