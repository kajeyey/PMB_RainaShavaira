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

// Hanya mahasiswa lulus dan sudah daftar ulang yang bisa cetak KTM
if ($user['status_test'] != 'lulus' || empty($user['nim'])) {
    header('Location: dashboard.php');
    exit();
}

$foto = (!empty($user['foto']) && file_exists('../uploads/' . $user['foto']))
    ? '../uploads/' . $user['foto']
    : 'https://ui-avatars.com/api/?name=' . urlencode($user['nama_lengkap']) . '&background=d4a373&color=582f0e&size=256';

$logo_web = '../assets/logo.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Tanda Mahasiswa | Portal PMB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-wood: #d4a373;
            --text-dark: #582f0e;
            --sage-dark: #6b705c;
            --bg-paper: #fdfcfb;
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg-paper); color: var(--text-dark); }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--text-dark), var(--primary-wood));
            color: #fff;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(88, 47, 14, 0.15);
        }
        .header h1 { font-size: 20px; font-weight: 700; }
        .btn-back {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: .3s;
        }
        .btn-back:hover { background: #fff; color: var(--text-dark); }

        .container {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* ===== KARTU MAHASISWA PREMIUM ===== */
        .student-card {
            width: 500px;
            height: 310px;
            background: var(--text-dark);
            background-image: 
                radial-gradient(circle at 100% 0%, rgba(212, 163, 115, 0.15) 0%, transparent 40%),
                url('https://www.transparenttextures.com/patterns/natural-paper.png');
            border-radius: 20px;
            position: relative;
            color: var(--white);
            padding: 30px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(88, 47, 14, 0.2);
            border: 1px solid rgba(212, 163, 115, 0.2);
        }

        /* Aksen Modern Wood */
        .student-card::before {
            content: "";
            position: absolute;
            bottom: 0; left: 0;
            width: 100%; height: 8px;
            background: var(--primary-wood);
        }

        .student-card::after {
            content: "";
            position: absolute;
            top: -20px; right: -20px;
            width: 100px; height: 100px;
            background: var(--primary-wood);
            border-radius: 50%;
            opacity: 0.1;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            z-index: 2;
            margin-bottom: 25px;
            border-bottom: 1px solid rgba(212, 163, 115, 0.3);
            padding-bottom: 15px;
        }

        .card-header img {
    width: 42px;
    height: 42px;
}


        .card-header h2 {
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            line-height: 1.2;
            font-weight: 800;
        }

        .card-body {
            display: flex;
            gap: 25px;
            z-index: 2;
        }

        .photo-frame {
            width: 105px;
            height: 135px;
            background: var(--bg-paper);
            padding: 4px;
            border-radius: 12px;
            flex-shrink: 0;
            box-shadow: 0 10px 20px rgba(0,0,0,0.4);
            border: 2px solid var(--primary-wood);
        }

        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .info {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .info-item label {
            display: block;
            font-size: 9px;
            text-transform: uppercase;
            color: var(--primary-wood);
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 2px;
        }

        .info-item span {
            font-size: 14px;
            font-weight: 600;
            display: block;
            letter-spacing: 0.5px;
        }


        .card-footer {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            z-index: 2;
            padding-bottom: 5px;
        }

        .footer-text { font-size: 9px; opacity: 0.6; font-weight: 400; line-height: 1.4; }
        
        .chip {
            width: 38px;
            height: 28px;
            background: linear-gradient(135deg, #d4a373, #a68a64);
            border-radius: 6px;
            position: relative;
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* Action Button */
        .btn-print {
            margin-top: 40px;
            background: var(--text-dark);
            color: #fff;
            padding: 16px 40px;
            border-radius: 15px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: .3s;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 10px 25px rgba(88, 47, 14, 0.2);
        }

        .btn-print:hover {
            background: var(--primary-wood);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(212, 163, 115, 0.3);
        }

        /* PRINT SETTINGS */
        @media print {
            @page { size: landscape; margin: 0; }
            body { background: white; }
            .header, .btn-print, .btn-back, .info-msg { display: none !important; }
            .container { margin: 0; padding: 0; height: 100vh; justify-content: center; }
            .student-card {
                box-shadow: none;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                width: 85.6mm;
                height: 54mm;
                border: 1px solid #eee;
            }
        }

        @media(max-width:550px){
            .student-card { width: 95vw; height: auto; padding: 20px; }
            .card-body { flex-direction: column; align-items: center; text-align: center; }
            .photo-frame { margin-bottom: 15px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fa-solid fa-address-card"></i> Kartu Mahasiswa Elektronik</h1>
        <a href="dashboard.php" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="container">
        <div class="student-card">
            <div class="card-header">
                <img src="../assets/logouj.png" alt="Logo">
                <h2>Kartu Mahasiswa<br>Universitas Jakarta</h2>
            </div>

            <div class="card-body">
                <div class="photo-frame">
                    <img src="<?= $foto ?>" alt="Foto Mahasiswa">
                </div>
                <div class="info">
                    <div class="info-item">
                        <label>Student ID / NIM</label>
                        <span style="color: var(--primary-wood); font-size: 18px; font-weight: 800;"><?= $user['nim']; ?></span>
                    </div>
                    <div class="info-item">
                        <label>Full Name</label>
                        <span style="font-size: 15px;"><?= strtoupper($user['nama_lengkap']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Major / Program Studi</label>
                        <span><?= $user['jurusan_pilihan'] ?? 'Teknik Informatika'; ?></span>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <div class="footer-text">
                    STATUS: MAHASISWA AKTIF<br>
                    VALID UNTIL: GRADUATION DATE<br>
                    PRINTED: <?= date('d M Y'); ?>
                </div>
                <div class="chip"></div>
            </div>
        </div>

        <button onclick="window.print()" class="btn-print">
            <i class="fa-solid fa-print"></i> CETAK KARTU (PDF/PVC)
        </button>
        
        <p class="info-msg" style="margin-top: 20px; color: var(--sage-dark); font-size: 13px;">
            <i class="fa-solid fa-lightbulb"></i> Tips: Gunakan opsi <b>"Background Graphics"</b> pada pengaturan print agar warna kartu muncul.
        </p>
    </div>
</body>
</html>