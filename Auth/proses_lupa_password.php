<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['verifikasi'])) {
    $user   = $_POST['username'];
    $kontak = $_POST['kontak'];

    // 1. Cek di tabel KARYAWAN
    $sql_karyawan = "SELECT * FROM karyawan WHERE username = '$user' AND no_telp = '$kontak'";
    $query_karyawan = sqlsrv_query($conn, $sql_karyawan);
    $data_karyawan = sqlsrv_fetch_array($query_karyawan, SQLSRV_FETCH_ASSOC);

    if ($data_karyawan) {
        $_SESSION['reset_user'] = $user;
        $_SESSION['reset_table'] = 'karyawan';
        header("Location: reset_password.php");
    } else {
        // 2. Cek di tabel PELANGGAN
        $sql_cust = "SELECT * FROM pelanggan WHERE username = '$user' AND no_hp = '$kontak'";
        $query_cust = sqlsrv_query($conn, $sql_cust);
        $data_cust = sqlsrv_fetch_array($query_cust, SQLSRV_FETCH_ASSOC);

        if ($data_cust) {
            $_SESSION['reset_user'] = $user;
            $_SESSION['reset_table'] = 'pelanggan';
            header("Location: reset_password.php");
        } else {
            // Kirim balik ke halaman lupa password dengan tanda pesan=gagal
            header("Location: lupa_password.php?pesan=gagal");
        }
    }
}
?>