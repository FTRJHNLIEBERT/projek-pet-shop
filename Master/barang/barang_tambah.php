<?php
session_start();
include '../../config/koneksi.php';

// Proteksi: Hanya Admin yang boleh tambah barang
if ($_SESSION['role'] != 'Admin') {
    header("Location: barang_tampil.php");
    exit;
}

$role = $_SESSION['role'];

// KONSEP BACKGROUND (Sama dengan Tampil agar Serasi)
if ($role == 'Admin') {
    $bg_img = "https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=1920&q=80";
    $accent = "#2c3e50"; 
} else {
    $bg_img = "https://images.unsplash.com/photo-1516733725897-1aa73b87c8e8?auto=format&fit=crop&w=1920&q=80";
    $accent = "#27ae60";
}

// LOGIKA PROSES SIMPAN
if (isset($_POST['simpan'])) {
    $id_barang   = $_POST['id_barang'];
    $id_kategori = $_POST['id_kategori'];
    $nama_barang = $_POST['nama_barang'];
    $harga_jual  = $_POST['harga_jual'];
    $stok        = $_POST['stok'];
    $deskripsi   = $_POST['deskripsi'];

    $nama_foto = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    $folder    = "../../assets/uploads/barang/";

    if (!is_dir($folder)) { mkdir($folder, 0777, true); }
    move_uploaded_file($tmp_name, $folder . $nama_foto);

    $sql = "INSERT INTO barang (id_barang, id_kategori, nama_barang, harga_jual, stok, deskripsi, foto_barang) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $params = array($id_barang, $id_kategori, $nama_barang, $harga_jual, $stok, $deskripsi, $nama_foto);
    $stmt = sqlsrv_query($conn, $sql, $params);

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
    <title>Tambah Produk | Petshop Pro</title>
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
        .btn-save { background: <?php echo $accent; ?>; color: white; border-radius: 50px; padding: 12px 40px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-save:hover { background: #1a252f; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .btn-back { border-radius: 50px; padding: 12px 30px; font-weight: 600; }
        .header-icon { width: 60px; height: 60px; background: <?php echo $accent; ?>; color: white; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <?php include '../../layouts/navbar.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="glass-card">
                    <div class="header-icon shadow-sm"><i class="fas fa-cart-plus"></i></div>
                    <h2 class="fw-bold text-dark">Tambah Produk Baru</h2>
                    <p class="text-muted mb-4">Pastikan semua data terisi dengan benar untuk stok toko.</p>
                    <hr class="mb-5 opacity-50">
                    
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-uppercase small">ID / Kode Barang</label>
                                <input type="text" name="id_barang" class="form-control" placeholder="Contoh: BRG001" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-uppercase small">Pilih Kategori</label>
                                <select name="id_kategori" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <?php
                                    $sql_kat = "SELECT * FROM kategori";
                                    $query_kat = sqlsrv_query($conn, $sql_kat);
                                    while($kat = sqlsrv_fetch_array($query_kat, SQLSRV_FETCH_ASSOC)) {
                                        echo "<option value='".$kat['id_kategori']."'>".$kat['nama_kategori']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-uppercase small">Nama Lengkap Produk</label>
                                <input type="text" name="nama_barang" class="form-control" placeholder="Nama barang yang akan dijual" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-uppercase small">Harga Jual (IDR)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">Rp</span>
                                    <input type="number" name="harga_jual" class="form-control border-start-0" placeholder="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-uppercase small">Jumlah Stok Awal</label>
                                <input type="number" name="stok" class="form-control" value="0" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-uppercase small">Deskripsi Produk</label>
                                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Keterangan singkat tentang barang..."></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-uppercase small">Foto Unggulan Produk</label>
                                <input type="file" name="foto" class="form-control" accept="image/*" required>
                                <div class="form-text mt-2 text-info small"><i class="fas fa-info-circle me-1"></i> Pastikan gambar jelas dan berformat .jpg atau .png</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-5">
                            <a href="barang_tampil.php" class="btn btn-light btn-back border"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
                            <button type="submit" name="simpan" class="btn btn-save shadow">SIMPAN PRODUK <i class="fas fa-paper-plane ms-2"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>