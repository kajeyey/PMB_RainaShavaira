<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// =======================
// AMBIL DATA USER
// =======================
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM calon_mahasiswa WHERE id_calon='$user_id'")
);

// =======================
// UPLOAD / GANTI FOTO
// =======================
if (isset($_POST['update'])) {
    if (!empty($_FILES['foto']['name'])) {

        if (!empty($user['foto']) && file_exists('../uploads/' . $user['foto'])) {
            unlink('../uploads/' . $user['foto']);
        }

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array($ext, $allowed)) {
            $namaFoto = 'foto_' . $user_id . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/' . $namaFoto);

            mysqli_query($conn, "UPDATE calon_mahasiswa SET foto='$namaFoto' WHERE id_calon='$user_id'");
            header("Location: profil.php");
            exit();
        }
    }
}

// =======================
// HAPUS FOTO
// =======================
if (isset($_POST['hapus_foto'])) {
    if (!empty($user['foto']) && file_exists('../uploads/' . $user['foto'])) {
        unlink('../uploads/' . $user['foto']);
    }

    mysqli_query($conn, "UPDATE calon_mahasiswa SET foto=NULL WHERE id_calon='$user_id'");
    header("Location: profil.php");
    exit();
}

$foto = !empty($user['foto']) && file_exists('../uploads/' . $user['foto'])
    ? '../uploads/' . $user['foto']
    : 'https://ui-avatars.com/api/?name=' . urlencode($user['nama_lengkap']) . '&background=d4a373&color=582f0e&size=128';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Profil Saya | Portal PMB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-wood: #d4a373;
            --soft-cream: #faedcd;
            --text-dark: #582f0e;
            --sage-muted: #6b705c;
            --bg-paper: #fdfcfb;
            --white: #ffffff;
            --success-green: #2d6a4f;
            --danger-red: #9e2a2b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-paper);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, var(--text-dark), var(--primary-wood));
            color: #fff;
            padding: 25px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(88, 47, 14, 0.15);
        }

        .header h1 { font-size: 20px; font-weight: 700; }

        .btn-dashboard {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: 0.3s;
        }

        .btn-dashboard:hover { background: #fff; color: var(--text-dark); }

        /* MAIN CARD */
        .card {
            max-width: 850px;
            background: var(--white);
            margin: 40px auto;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(88, 47, 14, 0.05);
            border: 1px solid rgba(212, 163, 115, 0.1);
        }

        /* PROFILE TOP */
        .profile-header {
            background: linear-gradient(to bottom, #faf9f6, var(--white));
            padding: 50px 40px 30px;
            text-align: center;
            border-bottom: 1px solid var(--soft-cream);
        }

        .profile-header .img-wrapper {
            position: relative;
            width: 140px;
            height: 140px;
            margin: 0 auto 20px;
        }

        .profile-header img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--white);
            box-shadow: 0 10px 25px rgba(88, 47, 14, 0.15);
        }

        .profile-header h2 {
            color: var(--text-dark);
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .profile-header p {
            color: var(--sage-muted);
            font-size: 14px;
            font-weight: 500;
        }

        /* SECTIONS */
        .content { padding: 40px; }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 16px;
            color: var(--text-dark);
            font-weight: 800;
            margin-bottom: 25px;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--soft-cream);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-title i { color: var(--primary-wood); }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }

        .box {
            background: #fdfcfb;
            padding: 18px 22px;
            border-radius: 15px;
            border: 1px solid #f0efeb;
            transition: 0.3s;
        }

        .box:hover { border-color: var(--primary-wood); background: #fff; }

        .box span {
            color: var(--sage-muted);
            font-size: 10px;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .box p {
            margin-top: 6px;
            font-size: 15px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .full { grid-column: 1 / -1; }

        /* STATUS BADGE */
        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            margin-top: 8px;
        }

        .lulus { background: #e9edc9; color: var(--success-green); }
        .tidak { background: #fde2e2; color: var(--danger-red); }
        .belum { background: #f1f5f9; color: #475569; }

        /* UPLOAD FORM */
        .upload-form {
            background: #fafafa;
            padding: 35px 40px;
            text-align: center;
            border-top: 1px solid var(--soft-cream);
        }

        .file-input-wrapper { margin-bottom: 25px; }

        .custom-file-upload {
            display: inline-block;
            padding: 10px 20px;
            cursor: pointer;
            background: var(--soft-cream);
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            transition: 0.3s;
        }

        .custom-file-upload:hover { background: var(--primary-wood); color: #fff; }

        .btn-group {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .btn-action {
            border: none;
            padding: 14px 28px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-save { background: var(--text-dark); color: #fff; box-shadow: 0 8px 20px rgba(88, 47, 14, 0.15); }
        .btn-save:hover { background: var(--primary-wood); transform: translateY(-2px); }

        .btn-delete { background: transparent; color: var(--danger-red); border: 1.5px solid var(--danger-red); }
        .btn-delete:hover { background: var(--danger-red); color: #fff; }

        @media (max-width: 600px) {
            .grid { grid-template-columns: 1fr; }
            .header { padding: 20px; }
            .content { padding: 25px; }
            .btn-group { flex-direction: column; }
        }
    </style>
</head>

<body>

    <div class="header">
        <h1><i class="fa-solid fa-circle-user"></i> Personal Profile</h1>
        <a href="dashboard.php" class="btn-dashboard"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
    </div>

    <div class="card">
        <div class="profile-header">
            <div class="img-wrapper">
                <img src="<?= $foto ?>" alt="Foto Profil">
            </div>
            <h2><?= htmlspecialchars($user['nama_lengkap']) ?></h2>
            <p><i class="fa-regular fa-envelope" style="margin-right: 5px;"></i> <?= htmlspecialchars($user['email']) ?></p>
        </div>

        <div class="content">
            <div class="section-title">
                <i class="fa-solid fa-address-card"></i> Data Identitas
            </div>
            <div class="grid">
                <div class="box"><span>No. Registrasi</span>
                    <p><?= $user['nomor_test'] ?: '-' ?></p>
                </div>
                <div class="box"><span>Kontak WhatsApp</span>
                    <p><?= $user['no_hp'] ?></p>
                </div>
                <div class="box"><span>Institusi Asal</span>
                    <p><?= $user['asal_sekolah'] ?></p>
                </div>
                <div class="box"><span>Program Studi</span>
                    <p><?= $user['jurusan_pilihan'] ?></p>
                </div>
                <div class="box full"><span>Alamat Domisili</span>
                    <p><?= $user['alamat'] ?></p>
                </div>
            </div>

            <div class="section-title">
                <i class="fa-solid fa-clipboard-check"></i> Status Akademik
            </div>
            <div class="grid">
                <div class="box">
                    <span>Hasil Seleksi</span><br>
                    <?php
                    if ($user['status_test'] == 'lulus')
                        echo '<span class="status lulus"><i class="fa-solid fa-circle-check"></i> LULUS</span>';
                    elseif ($user['status_test'] == 'tidak_lulus')
                        echo '<span class="status tidak"><i class="fa-solid fa-circle-xmark"></i> TIDAK LULUS</span>';
                    else
                        echo '<span class="status belum"><i class="fa-solid fa-clock"></i> MENUNGGU HASIL</span>';
                    ?>
                </div>

                <div class="box">
                    <span>Pendaftaran Ulang</span><br>
                    <?= $user['status_daftar_ulang'] == 'sudah'
                        ? '<span class="status lulus"><i class="fa-solid fa-check-double"></i> TERVERIFIKASI</span>'
                        : '<span class="status belum"><i class="fa-solid fa-hourglass-half"></i> BELUM PROSES</span>' ?>
                </div>

                <div class="box full">
                    <span>Nomor Induk Mahasiswa (NIM)</span>
                    <p style="letter-spacing: 2px; color: var(--primary-wood); font-size: 18px;"><?= $user['nim'] ?: 'Belum Diterbitkan' ?></p>
                </div>
            </div>
        </div>

        <form method="post" enctype="multipart/form-data" class="upload-form">
            <div class="file-input-wrapper">
                <p style="margin-bottom:15px; font-weight:800; font-size:12px; color:var(--text-dark); text-transform:uppercase; letter-spacing:1px;">
                    Update Foto Profil
                </p>
                <input type="file" name="foto" id="foto" accept="image/png, image/jpeg" style="font-size: 12px; color: var(--sage-muted);">
            </div>

            <div class="btn-group">
                <button name="update" class="btn-action btn-save">
                    <i class="fa-solid fa-upload"></i> Update Foto
                </button>

                <?php if (!empty($user['foto'])): ?>
                    <button name="hapus_foto" class="btn-action btn-delete"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus foto profil?')">
                        <i class="fa-solid fa-trash-alt"></i> Hapus Foto
                    </button>
                <?php endif; ?>
            </div>
        </form>
    </div>

</body>

</html>