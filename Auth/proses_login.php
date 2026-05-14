<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // 1. Cek di tabel KARYAWAN (Untuk Admin & Staff)
    $sql_karyawan = "SELECT * FROM karyawan WHERE username = '$user' AND password = '$pass'";
    $query_karyawan = sqlsrv_query($conn, $sql_karyawan);
    $data_karyawan = sqlsrv_fetch_array($query_karyawan, SQLSRV_FETCH_ASSOC);

    if ($data_karyawan) {
        $_SESSION['id_user'] = $data_karyawan['id_karyawan'];
        $_SESSION['nama']    = $data_karyawan['nama_karyawan'];
        $_SESSION['role']    = $data_karyawan['role']; // Isinya 'Admin' atau 'Karyawan'
        
        header("Location: ../dashboard/index.php");
    } else {
        // 2. Jika tidak ada di karyawan, cek di tabel PELANGGAN (Untuk Customer)
        $sql_cust = "SELECT * FROM pelanggan WHERE username = '$user' AND password = '$pass'";
        $query_cust = sqlsrv_query($conn, $sql_cust);
        $data_cust = sqlsrv_fetch_array($query_cust, SQLSRV_FETCH_ASSOC);

        if ($data_cust) {
            $_SESSION['id_user'] = $data_cust['id_pelanggan'];
            $_SESSION['nama']    = $data_cust['nama_pelanggan'];
            $_SESSION['role']    = 'Customer';
            
            header("Location: ../dashboard/index.php");
        // Cari bagian pengecekan terakhir yang menampilkan alert "Login Gagal"
// Ganti kodingan alert tersebut menjadi seperti ini:

            } else {
                // Jika login gagal di kedua tabel (Karyawan & Pelanggan)
                // Kirim balik ke login.php dengan tanda ?pesan=gagal
                header("Location: login.php?pesan=gagal");
            }
    }
}
?>