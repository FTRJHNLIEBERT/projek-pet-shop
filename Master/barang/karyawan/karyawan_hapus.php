<?php
session_start();
include '../../config/koneksi.php';

// 1. Proteksi: Hanya Admin yang boleh hapus karyawan
if ($_SESSION['role'] != 'Admin') {
    header("Location: ../../dashboard/index.php");
    exit;
}

// 2. Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 3. AMBIL NAMA FOTO (Agar bisa dihapus file fisiknya)
    $sql_foto = "SELECT foto_karyawan FROM karyawan WHERE id_karyawan = '$id'";
    $query_foto = sqlsrv_query($conn, $sql_foto);
    $data_foto = sqlsrv_fetch_array($query_foto, SQLSRV_FETCH_ASSOC);

    if ($data_foto) {
        $file_name = $data_foto['foto_karyawan'];
        $folder_path = "../../assets/uploads/karyawan/";

        // 4. Hapus file fisik jika bukan foto default
        if ($file_name != 'default_user.jpg') {
            if (file_exists($folder_path . $file_name)) {
                unlink($folder_path . $file_name);
            }
        }

        // 5. HAPUS DATA DARI DATABASE
        $sql_hapus = "DELETE FROM karyawan WHERE id_karyawan = ?";
        $params = array($id);
        $stmt = sqlsrv_query($conn, $sql_hapus, $params);

        if ($stmt) {
            // Berhasil: Langsung balik ke halaman tampil dengan tanda sukses
            header("Location: karyawan_tampil.php?status=deleted");
            exit;
        } else {
            echo "Gagal menghapus data!";
            die(print_r(sqlsrv_errors(), true));
        }
    } else {
        header("Location: karyawan_tampil.php");
        exit;
    }

} else {
    header("Location: karyawan_tampil.php");
}
?>