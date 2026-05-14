<?php 
$role = $_SESSION['role']; 
$nama = $_SESSION['nama'];
?>
<!-- FontAwesome untuk Icon Modern -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm py-3">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="../dashboard/index.php">
      <i class="fas fa-paw me-2"></i>PETSHOP <span class="text-info">PRO</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-4">
        
        <!-- DASHBOARD (Semua Role) -->
        <li class="nav-item">
          <a class="nav-link px-3" href="../dashboard/index.php"><i class="fas fa-home me-1"></i> Dashboard</a>
        </li>

        <!-- MENU ADMIN -->
        <?php if($role == 'Admin') { ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle px-3" href="#" role="button" data-bs-toggle="dropdown">
              <i class="fas fa-database me-1"></i> Pusat Data
            </a>
            <ul class="dropdown-menu shadow border-0">
              <li><a class="dropdown-item" href="../master/karyawan/karyawan_tampil.php">👤 Staff Karyawan</a></li>
              <li><a class="dropdown-item" href="../master/pelanggan/pelanggan_tampil.php">👥 Member Pelanggan</a></li>
              <li><a class="dropdown-item" href="../master/supplier/supplier_tampil.php">🚚 Mitra Supplier</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="../master/barang/barang_tampil.php">📦 Katalog Barang</a></li>
              <li><a class="dropdown-item" href="../master/layanan/layanan_tampil.php">✂️ Daftar Layanan</a></li>
              <li><a class="dropdown-item" href="../master/kategori/kategori_tampil.php">🏷️ Kategori Produk</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle px-3" href="#" role="button" data-bs-toggle="dropdown">
              <i class="fas fa-exchange-alt me-1"></i> Aktivitas Bisnis
            </a>
            <ul class="dropdown-menu shadow border-0">
              <li><a class="dropdown-item" href="../transaksi/penjualan/penjualan.php">💰 Kasir Penjualan</a></li>
              <li><a class="dropdown-item" href="../transaksi/booking/booking.php">📅 Jadwal Booking</a></li>
              <li><a class="dropdown-item" href="../transaksi/stok_masuk/stok_masuk.php">📥 Inventori Masuk</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link px-3" href="../laporan/lap_penjualan.php"><i class="fas fa-chart-line me-1"></i> Laporan</a>
          </li>
        <?php } ?>

        <!-- MENU KARYAWAN -->
        <?php if($role == 'Karyawan') { ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle px-3" href="#" role="button" data-bs-toggle="dropdown">
              <i class="fas fa-store me-1"></i> Kelola Toko
            </a>
            <ul class="dropdown-menu shadow border-0">
              <li>
                  <a class="dropdown-item" href="../master/karyawan/karyawan_tampil.php">
                      <i class="fas fa-user-tie me-2"></i> Staff Karyawan
                  </a>
              </li>
              <li><a class="dropdown-item" href="../master/barang/barang_tampil.php">📦 Cek Stok Barang</a></li>
              <li><a class="dropdown-item" href="../master/pelanggan/pelanggan_tampil.php">👥 Data Member</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link px-3" href="../transaksi/penjualan/penjualan.php"><i class="fas fa-cash-register me-1"></i> Kasir</a>
          </li>
        <?php } ?>

        <!-- MENU CUSTOMER -->
        <?php if($role == 'Customer') { ?>
        <li>
              <a class="dropdown-item" href="../master/barang/barang_tampil.php">
                  <i class="fas fa-boxes me-2"></i> Katalog Barang
              </a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-3" href="../master/barang/barang_tampil.php"><i class="fas fa-shopping-bag me-1"></i> Belanja</a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-3" href="../master/layanan/layanan_tampil.php"><i class="fas fa-cut me-1"></i> Booking Grooming</a>
          </li>
        <?php } ?>

      </ul>

      <!-- USER PROFILE & LOGOUT -->
      <div class="d-flex align-items-center">
        <span class="text-light me-3 small">Halo, <b><?php echo $nama; ?></b></span>
        <a href="../auth/logout.php" class="btn btn-outline-info btn-sm rounded-pill px-3">
          <i class="fas fa-sign-out-alt me-1"></i> Logout
        </a>
      </div>
    </div>
  </div>
</nav>

<style>
  .navbar-dark .navbar-nav .nav-link { color: rgba(255,255,255,0.8); transition: 0.3s; }
  .navbar-dark .navbar-nav .nav-link:hover { color: #0dcaf0; }
  .dropdown-menu { border-radius: 12px; padding: 10px; margin-top: 10px; }
  .dropdown-item { border-radius: 8px; padding: 8px 20px; transition: 0.2s; }
  .dropdown-item:hover { background-color: #f8f9fa; color: #0dcaf0; }
  body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
</style>