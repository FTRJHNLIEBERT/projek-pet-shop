<?php
session_start();

// Cek jika belum login
if (!isset($_SESSION['role'])) { 
    header("Location: ../auth/login.php"); 
    exit;
}


$role = $_SESSION['role'];
$nama = $_SESSION['nama'];

// Jika belum login, tendang ke halaman login
if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit;
}

$role = $_SESSION['role'];

// Tampilkan Navbar satu kali saja di sini
include '../layouts/navbar.php';

// LOGIKA PEMBAGIAN VIEW
if ($role == 'Admin') {
    include 'view_admin.php';
} else if ($role == 'Karyawan') {
    include 'view_karyawan.php';
} else {
    include 'view_customer.php';
}

// KONSEP: Menentukan Gambar & Warna Aksen berdasarkan Role
if ($role == 'Admin') {
    $bg_img = "https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=1920&q=80"; // Gambar Kantor/Modern
    $accent_color = "#2c3e50"; 
} else if ($role == 'Karyawan') {
    $bg_img = "https://images.unsplash.com/photo-1516733725897-1aa73b87c8e8?auto=format&fit=crop&w=1920&q=80"; // Gambar Toko/Grooming
    $accent_color = "#27ae60";
} else { // Customer
    $bg_img = "https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1920&q=80"; // Gambar Anabul Ceria
    $accent_color = "#e67e22";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Petshop Pro</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            /* BACKGROUND DINAMIS BERDASARKAN ROLE */
            background: linear-gradient(rgba(244, 247, 246, 0.85), rgba(244, 247, 246, 0.85)), 
                        url('<?php echo $bg_img; ?>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .welcome-card {
            background: white;
            border-radius: 20px;
            border-left: 10px solid <?php echo $accent_color; ?>;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 40px;
            transition: 0.3s;
        }

        /* Gaya Kartu Statistik (Glassmorphism) */
        .stat-card {
            border: none;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }

        .stat-card:hover {
            transform: translateY(-10px);
            background: white;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: <?php echo $accent_color; ?>;
            color: white;
            font-size: 24px;
        }

        .role-badge {
            background: <?php echo $accent_color; ?>;
            color: white;
            padding: 5px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
        }
    </style>
</head>
<body>

   

    <div class="container py-5">
        <!-- HEADER WELCOME -->
        <div class="welcome-card mb-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="role-badge mb-3 d-inline-block text-uppercase"><?php echo $role; ?> MODE</span>
                    <h1 class="fw-bold text-dark">Halo, <?php echo $nama; ?>! 🐾</h1>
                    <p class="text-muted fs-5">Senang melihat Anda kembali. Mari kelola Petshop Pro hari ini dengan penuh semangat!</p>
                </div>
                <div class="col-md-4 text-center d-none d-md-block">
                    <i class="fas fa-paw fa-6x opacity-25" styl
                    e="color: <?php echo $accent_color; ?>;"></i>
                </div>
            </div>
        </div>

        <!-- STATISTIK (Hanya Muncul Untuk Admin & Karyawan) -->
        <?php if($role != 'Customer') { ?>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card stat-card p-3">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-box me-4"><i class="fas fa-box"></i></div>
                        <div>
                            <h6 class="text-muted small fw-bold mb-1">TOTAL PRODUK</h6>
                            <h3 class="fw-bold mb-0">1.248</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card p-3">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-box me-4" style="background: #27ae60;"><i class="fas fa-wallet"></i></div>
                        <div>
                            <h6 class="text-muted small fw-bold mb-1">OMSET HARI INI</h6>
                            <h3 class="fw-bold mb-0">Rp 3.5jt</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card p-3">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-box me-4" style="background: #e67e22;"><i class="fas fa-calendar-check"></i></div>
                        <div>
                            <h6 class="text-muted small fw-bold mb-1">BOOKING AKTIF</h6>
                            <h3 class="fw-bold mb-0">8 Hewan</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } else { ?>
        <!-- KHUSUS CUSTOMER VIEW -->
        <div class="row g-4 text-center">
            <div class="col-md-6">
                <div class="card stat-card p-4">
                    <i class="fas fa-shopping-basket fa-3x mb-3 text-info"></i>
                    <h5 class="fw-bold">Belanja Produk</h5>
                    <p class="text-muted">Cari pakan, vitamin, dan perlengkapan anabul terbaik di sini.</p>
                    <a href="#" class="btn btn-info text-white rounded-pill">Lihat Katalog</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card p-4">
                    <i class="fas fa-scissors fa-3x mb-3 text-warning"></i>
                    <h5 class="fw-bold">Pesan Grooming</h5>
                    <p class="text-muted">Bikin anabul makin ganteng dan cantik dengan jasa grooming kami.</p>
                    <a href="#" class="btn btn-warning text-white rounded-pill">Pesan Sekarang</a>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
    <!-- Tombol Cepat ke Master Barang -->
    <div class="col-md-4">
        <a href="../master/barang/barang_read.php" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white text-center">
                <div class="card-body">
                    <i class="fas fa-boxes fa-3x text-info mb-3"></i>
                    <h5 class="fw-bold">Kelola Barang</h5>
                    <p class="text-muted small">Cek stok dan tambah produk baru</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Tombol Cepat ke Penjualan -->
    <div class="col-md-4">
        <a href="../transaksi/penjualan/penjualan.php" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white text-center">
                <div class="card-body">
                    <i class="fas fa-cash-register fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Transaksi Kasir</h5>
                    <p class="text-muted small">Mulai penjualan baru hari ini</p>
                </div>
            </div>
        </a>
    </div>

        <?php } ?>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>