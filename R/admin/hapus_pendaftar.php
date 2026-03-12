<?php
// File: admin/hapus_pendaftar.php
require_once '../config.php';

// Cek login admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Cek apakah parameter ID ada di URL
if (isset($_GET['id'])) {
    // Gunakan fungsi clean_input atau mysqli_real_escape_string untuk keamanan
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Query hapus
    $query = "DELETE FROM calon_mahasiswa WHERE id_calon = '$id'";

    if (mysqli_query($conn, $query)) {
        // Jika berhasil, kembali ke halaman list dengan pesan sukses (opsional)
        echo "<script>
                alert('Data pendaftar berhasil dihapus!');
                window.location.href = 'list_pendaftar.php';
              </script>";
    } else {
        // Jika gagal karena constraint database (misal data sudah dipakai di tabel lain)
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_error($conn) . "');
                window.location.href = 'list_pendaftar.php';
              </script>";
    }
} else {
    // Jika akses langsung tanpa ID
    header('Location: list_pendaftar.php');
}
?>