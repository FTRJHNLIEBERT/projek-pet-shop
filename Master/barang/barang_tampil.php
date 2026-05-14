<?php
session_start();
include '../../config/koneksi.php';
if (!isset($_SESSION['role'])) { header("Location: ../../auth/login.php"); exit; }

$role = $_SESSION['role'];

// LOGIKA BACKGROUND (Sama dengan Dashboard agar Serasi)
if ($role == 'Admin') {
    $bg_img = "https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=1920&q=80";
    $accent = "#2c3e50"; 
} else {
    $bg_img = "https://images.unsplash.com/photo-1516733725897-1aa73b87c8e8?auto=format&fit=crop&w=1920&q=80";
    $accent = "#27ae60";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Barang | Petshop Pro</title>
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
            backdrop-filter: blur(10px);
            border-radius: 25px;
            border: none;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .table thead { background: <?php echo $accent; ?>; color: white; }
        .img-product { width: 65px; height: 65px; object-fit: cover; border-radius: 15px; transition: 0.3s; }
        .img-product:hover { transform: scale(1.1); }
        .btn-add { background: <?php echo $accent; ?>; color: white; border-radius: 50px; font-weight: 600; transition: 0.3s; }
        .btn-add:hover { background: #1a252f; color: #0dcaf0; transform: translateY(-3px); }
    </style>
</head>
<body>

    <?php include '../../layouts/navbar.php'; ?>

    <div class="container py-5">
        <div class="glass-card p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0"><i class="fas fa-boxes me-2" style="color: <?php echo $accent; ?>;"></i>Katalog Produk</h2>
                    <p class="text-muted">Kelola persediaan barang petshop dengan mudah.</p>
                </div>
                <?php if($role == 'Admin') : ?>
                    <a href="barang_tambah.php" class="btn btn-add px-4 py-2 shadow"><i class="fas fa-plus me-2"></i>Tambah Barang</a>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4 border-0">Foto</th>
                            <th class="border-0">Kode</th>
                            <th class="border-0">Nama Barang</th>
                            <th class="border-0">Kategori</th>
                            <th class="border-0">Harga Jual</th>
                            <th class="border-0">Stok</th>
                            <?php if($role == 'Admin') : ?><th class="text-center border-0">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT barang.*, kategori.nama_kategori FROM barang LEFT JOIN kategori ON barang.id_kategori = kategori.id_kategori ORDER BY id_barang DESC";
                        $query = sqlsrv_query($conn, $sql);
                        while($data = sqlsrv_fetch_array($query, SQLSRV_FETCH_ASSOC)) {
                        ?>
                        <tr class="border-bottom">
                            <td class="ps-4">
                                <img src="../../assets/uploads/barang/<?php echo $data['foto_barang']; ?>" class="img-product shadow-sm border">
                            </td>
                            <td class="fw-bold text-dark"><?php echo $data['id_barang']; ?></td>
                            <td class="fw-semibold"><?php echo $data['nama_barang']; ?></td>
                            <td><span class="badge bg-light text-dark border rounded-pill px-3"><?php echo $data['nama_kategori']; ?></span></td>
                            <td class="text-success fw-bold">Rp <?php echo number_format($data['harga_jual'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if($data['stok'] <= 5) : ?>
                                    <span class="badge bg-danger rounded-pill px-3">Kritis: <?php echo $data['stok']; ?></span>
                                <?php else : ?>
                                    <span class="badge bg-info text-dark rounded-pill px-3"><?php echo $data['stok']; ?> pcs</span>
                                <?php endif; ?>
                            </td>
                            <?php if($role == 'Admin') : ?>
                            <td class="text-center">
                                <a href="barang_edit.php?id=<?php echo $data['id_barang']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 border-2 fw-bold me-1">Edit</a>
                                <a href="barang_hapus.php?id=<?php echo $data['id_barang']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3 border-2 fw-bold" onclick="return confirm('Hapus barang ini?')">Hapus</a>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>