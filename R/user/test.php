<?php
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT * FROM calon_mahasiswa WHERE id_calon='$user_id'"
));

if ($user['status_test'] != 'belum_test') {
    header('Location: dashboard.php');
    exit();
}

/* ======================
   CEK NOMOR TEST
====================== */
$nomor_valid = false;
$error_nomor = '';

if (isset($_POST['cek_nomor'])) {
    $nomor_input = clean($_POST['nomor_test']);

    if ($nomor_input === $user['nomor_test']) {
        $_SESSION['nomor_test_ok'] = true;
        $nomor_valid = true;
    } else {
        $error_nomor = 'Nomor test tidak valid! Periksa kembali kartu pendaftaran Anda.';
    }
}

if (isset($_SESSION['nomor_test_ok'])) {
    $nomor_valid = true;
}

/* ======================
   SUBMIT JAWABAN
====================== */
if (isset($_POST['submit_test']) && isset($_SESSION['nomor_test_ok'])) {
    $soal = mysqli_query($conn, "SELECT * FROM soal_test");
    $total = mysqli_num_rows($soal);
    $benar = 0;

    mysqli_query($conn, "DELETE FROM hasil_test WHERE id_calon='$user_id'");

    while ($s = mysqli_fetch_assoc($soal)) {
        $jawaban = $_POST['jawaban_' . $s['id_soal']] ?? '';
        $is_benar = ($jawaban == $s['jawaban_benar']) ? 1 : 0;
        if ($is_benar)
            $benar++;

        mysqli_query(
            $conn,
            "INSERT INTO hasil_test (id_calon,id_soal,jawaban_user,benar)
             VALUES ('$user_id','{$s['id_soal']}','$jawaban','$is_benar')"
        );
    }

    $nilai = ($total > 0) ? ($benar / $total) * 100 : 0;
    $status = ($nilai >= 60) ? 'lulus' : 'tidak_lulus';

    mysqli_query(
        $conn,
        "UPDATE calon_mahasiswa
         SET nilai_test='$nilai', status_test='$status'
         WHERE id_calon='$user_id'"
    );

    unset($_SESSION['nomor_test_ok']);
    header('Location: hasil_test.php');
    exit();
}

$soal_list = mysqli_query($conn, "SELECT * FROM soal_test ORDER BY id_soal ASC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Ujian Seleksi Online | Portal PMB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            padding-bottom: 80px;
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, #582f0e, #d4a373);
            color: #fff;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(88, 47, 14, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header h1 { font-size: 18px; font-weight: 800; letter-spacing: 0.5px; }

        .btn-back {
            background: rgba(255,255,255,0.15);
            color: #fff;
            padding: 8px 18px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            border: 1px solid rgba(255,255,255,0.3);
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover { background: var(--white); color: var(--text-dark); }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* NOMOR TEST BOX */
        .nomor-test-box {
            max-width: 480px;
            margin: 60px auto;
            background: #fff;
            padding: 50px 40px;
            border-radius: 30px;
            text-align: center;
            box-shadow: 0 25px 50px rgba(88, 47, 14, 0.08);
            border: 1px solid rgba(212, 163, 115, 0.2);
        }

        .nomor-test-box i { font-size: 60px; color: var(--primary-rose); margin-bottom: 25px; }
        .nomor-test-box h2 { font-weight: 800; margin-bottom: 15px; color: var(--text-dark); }
        .nomor-test-box p { font-size: 14px; color: var(--sage); margin-bottom: 35px; line-height: 1.6; }

        .nomor-test-box input {
            width: 100%;
            padding: 18px;
            border-radius: 15px;
            border: 2px solid #f1f1f1;
            text-align: center;
            font-size: 20px;
            font-weight: 800;
            color: var(--text-dark);
            background: var(--bg-cream);
            transition: 0.3s;
        }

        .nomor-test-box input:focus { outline: none; border-color: var(--primary-rose); background: #fff; }

        .btn-start {
            margin-top: 30px;
            width: 100%;
            background: var(--text-dark);
            color: #fff;
            border: none;
            padding: 18px;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            letter-spacing: 1px;
        }

        .btn-start:hover { background: var(--primary-rose); transform: translateY(-3px); }

        /* INFO & TIMER */
        .info-wrapper {
            display: grid;
            grid-template-columns: 1fr 220px;
            gap: 25px;
            margin-bottom: 40px;
        }

        .info-card {
            background: #fff;
            padding: 25px 30px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(88, 47, 14, 0.04);
            border-left: 6px solid var(--primary-rose);
        }

        .info-card h2 { font-size: 16px; font-weight: 800; margin-bottom: 15px; color: var(--text-dark); display: flex; align-items: center; gap: 10px; }
        .info-card ul { padding-left: 18px; font-size: 13px; color: var(--sage); line-height: 1.8; }

        .time-box {
            background: var(--text-dark);
            color: #fff;
            padding: 20px;
            border-radius: 25px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(88, 47, 14, 0.2);
        }

        .time-box small { font-size: 10px; text-transform: uppercase; opacity: 0.7; letter-spacing: 2px; margin-bottom: 5px; }
        .time-box span { font-size: 36px; font-weight: 800; color: var(--primary-rose); }

        /* QUESTION CARD */
        .question-card {
            background: #fff;
            padding: 40px;
            border-radius: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(88, 47, 14, 0.04);
            transition: 0.3s;
            border: 1px solid rgba(212, 163, 115, 0.1);
        }

        .question-card:hover { border-color: var(--primary-rose); }

        .question-text {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .question-text .category-badge {
            display: inline-block;
            background: var(--soft-rose);
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 11px;
            color: var(--text-dark);
            font-weight: 800;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .option-item {
            border: 2px solid #f8f8f8;
            padding: 18px;
            border-radius: 15px;
            cursor: pointer;
            transition: 0.2s ease;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 14px;
            font-weight: 600;
            color: var(--sage);
        }

        .option-item:hover { background: var(--bg-cream); border-color: var(--primary-rose); }

        .option-item input[type="radio"] { 
            accent-color: var(--primary-rose);
            transform: scale(1.3);
        }

        /* Checked state via CSS */
        .option-item:has(input:checked) {
            background: var(--soft-rose);
            border-color: var(--primary-rose);
            color: var(--text-dark);
        }

        /* SUBMIT BUTTON */
        .submit-area { text-align: center; margin-top: 50px; }
        .btn-finish {
            background: var(--success);
            color: white;
            border: none;
            padding: 20px 60px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 15px 30px rgba(45, 106, 79, 0.2);
            transition: 0.3s;
            letter-spacing: 1px;
        }

        .btn-finish:hover { background: #1b4332; transform: translateY(-5px); }

        @media (max-width: 768px) {
            .info-wrapper { grid-template-columns: 1fr; }
            .options-grid { grid-template-columns: 1fr; }
            .header { padding: 15px 20px; }
            .question-card { padding: 25px; }
        }
    </style>
</head>

<body>

    <div class="header">
        <h1><i class="fa-solid fa-graduation-cap"></i> SELEKSI MASUK UNIVERSITAS</h1>
        <a href="dashboard.php" class="btn-back"><i class="fa-solid fa-house"></i> Dashboard</a>
    </div>

    <div class="container">

        <?php if (!$nomor_valid): ?>
                <form method="POST">
                    <div class="nomor-test-box">
                        <i class="fa-solid fa-key"></i>
                        <h2>Verifikasi Keamanan</h2>
                        <p>Ujian ini bersifat rahasia. Masukkan Nomor Test yang tertera pada halaman dashboard anda untuk melakukan validasi akses.</p>

                        <input type="text" name="nomor_test" placeholder="Masukkan Nomor Test" required autocomplete="off">

                        <?php if ($error_nomor): ?>
                                <p style="color:var(--danger); margin-top:20px; font-weight:700; background:#fff5f5; padding:15px; border-radius:12px; border: 1px solid rgba(197, 48, 48, 0.2);">
                                    <i class="fa-solid fa-triangle-exclamation"></i> <?= $error_nomor ?>
                                </p>
                        <?php endif; ?>

                        <button type="submit" name="cek_nomor" class="btn-start">KONFIRMASI & MULAI</button>
                    </div>
                </form>
        <?php endif; ?>

        <?php if ($nomor_valid): ?>
                <div class="info-wrapper">
                    <div class="info-card">
                        <h2><i class="fa-solid fa-lightbulb"></i> Instruksi Ujian</h2>
                        <ul>
                            <li>Gunakan waktu sebaik mungkin, sistem akan menutup otomatis dalam 30 menit.</li>
                            <li>Jangan memuat ulang (*refresh*) halaman atau Anda akan kehilangan progres.</li>
                            <li>Jawaban yang sudah dipilih dapat diubah sebelum menekan tombol selesai.</li>
                            <li>Pastikan daya baterai dan koneksi internet Anda cukup stabil.</li>
                        </ul>
                    </div>
                    <div class="time-box">
                        <small>Sisa Waktu</small>
                        <span id="timer">30:00</span>
                    </div>
                </div>

                <form method="POST" id="testForm">
                    <?php $no = 1;
                    while ($s = mysqli_fetch_assoc($soal_list)): ?>
                            <div class="question-card">
                                <div class="category-badge"><?= $s['kategori'] ?></div>
                                <div class="question-text">
                                    <?= $no ?>. <?= $s['pertanyaan'] ?>
                                </div>
                                <div class="options-grid">
                                    <label class="option-item">
                                        <input type="radio" required name="jawaban_<?= $s['id_soal'] ?>" value="a">
                                        <span><b>A.</b> <?= $s['pilihan_a'] ?></span>
                                    </label>
                                    <label class="option-item">
                                        <input type="radio" required name="jawaban_<?= $s['id_soal'] ?>" value="b">
                                        <span><b>B.</b> <?= $s['pilihan_b'] ?></span>
                                    </label>
                                    <label class="option-item">
                                        <input type="radio" required name="jawaban_<?= $s['id_soal'] ?>" value="c">
                                        <span><b>C.</b> <?= $s['pilihan_c'] ?></span>
                                    </label>
                                    <label class="option-item">
                                        <input type="radio" required name="jawaban_<?= $s['id_soal'] ?>" value="d">
                                        <span><b>D.</b> <?= $s['pilihan_d'] ?></span>
                                    </label>
                                </div>
                            </div>
                        <?php $no++; endwhile; ?>

                    <div class="submit-area">
                        <button type="submit" name="submit_test" class="btn-finish" onclick="return confirm('Apakah Anda sudah yakin dengan semua jawaban Anda?')">
                            <i class="fa-solid fa-paper-plane"></i> KIRIM JAWABAN SEKARANG
                        </button>
                    </div>
                </form>
        <?php endif; ?>

    </div>

    <?php if ($nomor_valid): ?>
            <script>
                let time = 1800; // 30 Menit
                const timerDisplay = document.getElementById('timer');

                const countdown = setInterval(() => {
                    let m = Math.floor(time / 60);
                    let s = time % 60;
            
                    timerDisplay.innerText = m.toString().padStart(2, '0') + ':' + s.toString().padStart(2, '0');
            
                    if(time <= 300) {
                        timerDisplay.style.color = "#ff6b6b";
                    }

                    if (time <= 0) {
                        clearInterval(countdown);
                        alert('Waktu habis! Sistem akan mengirim jawaban Anda secara otomatis.');
                        document.getElementById('testForm').submit();
                    }
                    time--;
                }, 1000);
            </script>
    <?php endif; ?>

</body>

</html>