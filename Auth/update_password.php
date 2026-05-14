<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['update'])) {
    $p1 = $_POST['pass1'];
    $p2 = $_POST['pass2'];
    $user  = $_SESSION['reset_user'];
    $tabel = $_SESSION['reset_table'];

    // Cari bagian pengecekan password tidak cocok
if ($p1 != $p2) {
    // Kirim balik ke reset_password.php dengan tanda pesan=tidak_cocok
    header("Location: reset_password.php?pesan=tidak_cocok");
} else {
    // ... proses update ke SQL seperti biasa ...
}

        if (sqlsrv_query($conn, $sql)) {
            session_destroy(); // Hapus jejak reset
            echo "<script> window.location='login.php';</script>";
        }
    }

?>