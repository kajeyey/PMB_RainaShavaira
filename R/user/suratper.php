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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pernyataan Penerimaan Mahasiswa Baru</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            background: #eaeaea;
            padding: 30px 0;
        }

        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: auto;
            background: #fff;
            padding: 25mm;
            box-shadow: 0 0 10px rgba(0,0,0,.15);
        }

        /* LOGO */
        .logo {
            max-width: 110px;
            max-height: 110px;
            width: auto;
            height: auto;
        }

        /* KOP */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-text {
            text-align: center;
        }

        .kop-univ {
            font-size: 14pt;
            font-weight: bold;
            margin-top: 4px;
        }

        .kop-alamat {
            font-size: 10.5pt;
            margin-top: 6px;
        }

        /* GARIS */
        .line-bold {
            border-top: 3px solid #000;
            margin-top: 15mm;
        }

        .line-thin {
            border-top: 1px solid #000;
            margin-top: 2mm;
            margin-bottom: 10mm;
        }

        /* ISI */
        p {
            font-size: 12pt;
            line-height: 1.8;
            text-align: justify;
            margin: 10px 0;
        }

        .nomor {
            font-size: 12pt;
            margin-bottom: 20mm;
        }

        h3 {
            text-align: center;
            text-transform: uppercase;
            font-size: 13.5pt;
            text-decoration: underline;
            margin-bottom: 15mm;
        }

        table.data {
            font-size: 12pt;
            margin: 20px 0;
        }

        table.data td {
            padding: 4px 6px;
            vertical-align: top;
        }

        /* TTD */
        .ttd {
            margin-top: 40mm;
            display: flex;
            justify-content: space-between;
        }

        .ttd-box{
            width: 45%;
            text-align: center;
            font-size: 12pt;
        }
        .spasi-ttd {
            height: 40mm;
}

        /* TOMBOL CETAK */
        .btn-print {
            text-align: center;
            margin-top: 30px;
        }

        button {
        background :blue;
            padding: 10px 30px;
            font-size: 12pt;
            cursor: pointer;
            color:#ffff;
        }

        /* MODE PRINT */
        @page {
            size: A4;
            margin: 25mm;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }

            .sheet {
                box-shadow: none;
                padding: 0;
                margin: 0;
            }

            .btn-print {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="sheet">

    <!-- KOP SURAT -->
    <table class="kop-table">
        <tr>
            <td width="15%" style="text-align:center; vertical-align:middle;">
                <img src="../assets/logoo.png" class="logo" alt="Logo Universitas">
            </td>
            <td width="85%" class="kop-text">
                </div>
                <div class="kop-univ">
                    UNIVERSITAS JAKARTA
                </div>
                <div class="kop-alamat">
                    Jl. Pendidikan No. 123 Jakarta 12345<br>
                    Telp. (021) 1234567 | Email: info@universitasjakarta.ac.id<br>
                    Website: www.universitasjakarta.ac.id
                </div>
            </td>
        </tr>
    </table>

    <div class="line-bold"></div>
    <div class="line-thin"></div>
    <!-- JUDUL -->
    <h3>Surat Pernyataan Penerimaan Mahasiswa Baru</h3>

    <p>Yang bertanda tangan di bawah ini:</p>

    <!-- DATA -->
    <table class="data">
        <tr>
            <td width="30%">Nama Lengkap</td>
            <td width="5%">:</td>
            <td><?= $user['nama_lengkap']; ?></td>
        </tr>
        <tr>
            <td>NIM</td>
            <td>:</td>
            <td><?= $user['nim']; ?></td>
        </tr>
        <tr>
            <td>Nomor Tes</td>
            <td>:</td>
            <td><?= $user['nomor_test']; ?></td>
        </tr>
    </table>

    <p>
        Dengan ini menyatakan bahwa saya telah dinyatakan
        <b>DITERIMA</b> sebagai Mahasiswa Baru Universitas Jakarta
        dan bersedia mengikuti seluruh ketentuan akademik, tata tertib,
        serta peraturan yang berlaku di lingkungan Universitas Jakarta.
    </p>

    <p>
        Apabila di kemudian hari saya melanggar pernyataan ini, maka saya
        bersedia menerima sanksi sesuai dengan ketentuan yang berlaku.
    </p>

    <p>
        Demikian surat pernyataan ini saya buat dengan sebenar-benarnya
        tanpa adanya paksaan dari pihak manapun.
    </p>

    <!-- TTD -->
    <div class="ttd">
    <div class="ttd-box">
        Mengetahui,<br>
        Ketua Panitia PMB
        <div class="spasi-ttd"></div>
        <b>Nama Pejabat</b><br>
        NIP. 197XXXXXXXX
    </div>

    <div class="ttd-box">
        Jakarta, <?= date('d F Y'); ?><br>
        Yang Membuat Pernyataan
        <div class="spasi-ttd"></div>
        <b><?= $user['nama_lengkap']; ?></b>
    </div>
</div>

    <!-- TOMBOL CETAK -->
    <div class="btn-print">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

</div>

</body>
</html>
