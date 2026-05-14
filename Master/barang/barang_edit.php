<?php
session_start();
include '../../config/koneksi.php';

// 1. Proteksi: Hanya Admin yang boleh edit
if ($_SESSION['role'] != 'Admin') {
    header("Location: barang_tampil.php");
    exit;
}

$role = $_SESSION['role'];

// LOGIKA BACKGROUND BERDASARKAN ROLE
if ($role == 'Admin') {
    $bg_img = "https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=1920&q=80";
    $accent = "#2c3e50"; 
} else {
    $bg_img = "https://images.unsplash.com/photo-1516733725897-1aa73b87c8e8?auto=format&fit=crop&w=1920&q=80";
    $accent = "#27ae60";
}

// 2. AMBIL DATA LAMA BERDASARKAN ID
$id = $_GET['id'];
$sql_ambil = "SELECT * FROM barang WHERE id_barang = '$id'";
$query_ambil = sqlsrv_query($conn, $sql_ambil);
$data = sqlsrv_fetch_array($query_ambil, SQLSRV_FETCH_ASSOC);

if (!$data) {
    echo "<script> window.location='barang_tampil.php';</script>";
}

// 3. PROSES UPDATE DATA
if (isset($_POST['update'])) {
    $nama      = $_POST['nama_barang'];
    $id_kat    = $_POST['id_kategori'];
    $harga     = $_POST['harga_jual'];
    $stok      = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $nama_foto = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    $folder    = "../../assets/uploads/barang/";

    if ($nama_foto != "") {
        // Hapus foto lama dari folder assets
        if (file_exists($folder . $data['foto_barang'])) {
            unlink($folder . $data['foto_barang']);
        }
        // Upload foto baru
        move_uploaded_file($tmp_name, $folder . $nama_foto);
    } else {
        // Tetap pakai foto lama jika tidak upload baru
        $nama_foto = $data['foto_barang'];
    }

    $sql_up = "UPDATE barang SET id_kategori=?, nama_barang=?, harga_jual=?, stok=?, deskripsi=?, foto_barang=? WHERE id_barang=?";
    $params = array($id_kat, $nama, $harga, $stok, $deskripsi, $nama_foto, $id);
    $stmt = sqlsrv_query($conn, $sql_up, $params);

    if ($stmt) {
        echo "<script> window.location.href='barang_tampil.php';</script>";
    } else {
        die(print_r(sqlsrv_errors(), true));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk | Petshop Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(244, 247, 246, 0.8), rgba(244, 247, 246, 0.8)), url('<?php echo $bg_img; ?>');
            background-size: cover; background-attachment: fixed; min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            border-radius: 30px;
            border: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            padding: 50px;
        }
        .form-label { font-weight: 600; color: #2c3e50; font-size: 0.9rem; }
        .form-control, .form-select {
            border-radius: 12px; padding: 12px 15px; border: 1px solid #dee2e6; background: #fbfbfb;
        }
        .form-control:focus { box-shadow: 0 0 10px rgba(13, 202, 240, 0.2); border-color: #0dcaf0; }
        .btn-update { background: <?php echo $accent; ?>; color: white; border-radius: 50px; padding: 12px 40px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-update:hover { background: #1a252f; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .current-img { width: 120px; height: 120px; object-fit: cover; border-radius: 20px; border: 4px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .header-icon { width: 60px; height: 60px; background: <?php echo $accent; ?>; color: white; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <?php include '../../layouts/navbar.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="glass-card">
                    <div class="header-icon shadow-sm"><i class="fas fa-edit"></i></div>
                    <h2 class="fw-bold text-dark">Perbarui Informasi Produk</h2>
                    <p class="text-muted mb-4">Ubah detail barang sesuai dengan perubahan stok atau harga terbaru.</p>
                    <hr class="mb-5 opacity-50">
                    
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">
                            <!-- ID Barang (Read Only) -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase small">ID / Kode Barang (Kunci)</label>
                                <input type="text" class="form-control bg-light text-muted fw-bold" value="<?php echo $data['id_barang']; ?>" readonly>
                            </div>
                            
                            <!-- Pilih Kategori -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase small">Kategori Produk</label>
                                <select name="id_kategori" class="form-select" required>
                                    <?php
                                    $sql_kat = "SELECT * FROM kategori";
                                    $query_kat = sqlsrv_query($conn, $sql_kat);
                                    while($kat = sqlsrv_fetch_array($query_kat, SQLSRV_FETCH_ASSOC)) {
                                        $selected = ($kat['id_kategori'] == $data['id_kategori']) ? "selected" : "";
                                        echo "<option value='".$kat['id_kategori']."' $selected>".$kat['nama_kategori']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Nama Barang -->
                            <div class="col-12">
                                <label class="form-label text-uppercase small">Nama Lengkap Produk</label>
                                <input type="text" name="nama_barang" class="form-control" value="<?php echo $data['nama_barang']; ?>" required>
                            </div>

                            <!-- Harga & Stok -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase small">Harga Jual (IDR)</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-0">Rp</span>
                                    <input type="number" name="harga_jual" class="form-control border-0" value="<?php echo (int)$data['harga_jual']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-uppercase small">Persediaan Stok</label>
                                <input type="number" name="stok" class="form-control shadow-sm" value="<?php echo $data['stok']; ?>" required>
                            </div>

                            <!-- Deskripsi -->
                            <div class="col-12">
                                <label class="form-label text-uppercase small">Deskripsi Produk</label>
                                <textarea name="deskripsi" class="form-control" rows="3"><?php echo $data['deskripsi']; ?></textarea>
                            </div>

                            <!-- Manajemen Foto -->
                            <div class="col-12">
                                <label class="form-label text-uppercase small d-block mb-3">Foto Produk</label>
                                <div class="d-flex align-items-center bg-white p-3 rounded-4 border">
                                    <div class="text-center me-4">
                                        <img src="../../assets/uploads/barang/<?php echo $data['foto_barang']; ?>" class="current-img mb-2">
                                        <div class="small text-muted fw-bold">Foto Saat Ini</div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="small text-muted mb-2">Ingin mengganti foto? Pilih file baru di bawah ini:</p>
                                        <input type="file" name="foto" class="form-control" accept="image/*">
                                        <p class="text-info small mt-2 mb-0"><i class="fas fa-info-circle me-1"></i> Kosongkan jika tidak ingin mengganti foto.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-5">
                            <a href="barang_tampil.php" class="btn btn-light px-4 py-2 border rounded-pill"><i class="fas fa-times me-2"></i>Batal</a>
                            <button type="submit" name="update" class="btn btn-update shadow">SIMPAN PERUBAHAN <i class="fas fa-check-circle ms-2"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>