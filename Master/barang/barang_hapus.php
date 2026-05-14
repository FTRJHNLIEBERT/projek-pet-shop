<?php
session_start();
include '../../config/koneksi.php';

// 1. Proteksi: Hanya Admin yang boleh hapus
if ($_SESSION['role'] != 'Admin') {
    header("Location: barang_tampil.php");
    exit;
}

// 2. Ambil ID dari URL
$id = $_GET['id'];

if (isset($id)) {
    // 3. AMBIL NAMA FOTO (Agar file fisiknya bisa dihapus dari folder)
    $sql_foto = "SELECT foto_barang FROM barang WHERE id_barang = '$id'";
    $query_foto = sqlsrv_query($conn, $sql_foto);
    $data_foto = sqlsrv_fetch_array($query_foto, SQLSRV_FETCH_ASSOC);

    if ($data_foto) {
        $file_path = "../../assets/uploads/barang/" . $data_foto['foto_barang'];
        
        // 4. Hapus file fotonya jika ada
        if (file_exists($file_path)) {
            unlink($file_path);
        }

        // 5. HAPUS DATA DI DATABASE
        $sql_hapus = "DELETE FROM barang WHERE id_barang = ?";
        $params = array($id);
        $stmt = sqlsrv_query($conn, $sql_hapus, $params);

        if ($stmt) {
            // Berhasil: Lempar balik ke tampil dengan tanda sukses
            header("Location: barang_tampil.php?status=deleted");
        } else {
            echo "Gagal menghapus data!";
            die(print_r(sqlsrv_errors(), true));
        }
    }
} else {
    header("Location: barang_tampil.php");
}
?>