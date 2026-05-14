<?php
session_start();
include '../../config/koneksi.php';

// 1. Proteksi: Hanya Admin yang boleh tambah karyawan
if ($_SESSION['role'] != 'Admin') {
    header("Location: ../../dashboard/index.php");
    exit;
}

$role = $_SESSION['role'];
$bg_img = "https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=1920&q=80";

// 2. PROSES SIMPAN DATA (Tanpa Alert)
if (isset($_POST['simpan'])) {
    $id    = $_POST['id_karyawan'];
    $nama  = $_POST['nama_karyawan'];
    $jab   = $_POST['jabatan'];
    $telp  = $_POST['no_telp'];
    $user  = $_POST['username'];
    $pass  = $_POST['password'];
    $role_pilih = $_POST['role_karyawan'];

    // LOGIKA UPLOAD FOTO PROFIL
    $nama_foto = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    $folder    = "../../assets/uploads/karyawan/";

    if ($nama_foto != "") {
        move_uploaded_file($tmp_name, $folder . $nama_foto);
    } else {
        $nama_foto = "default_user.jpg";
    }

    $sql = "INSERT INTO karyawan (id_karyawan, nama_karyawan, jabatan, no_telp, username, password, role, foto_karyawan) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $params = array($id, $nama, $jab, $telp, $user, $pass, $role_pilih, $nama_foto);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt) {
        // Langsung Redirect ke halaman tampil
        header("Location: karyawan_tampil.php");
        exit;
    } else {
        die(print_r(sqlsrv_errors(), true));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Staff | Petshop Pro</title>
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
        .form-label { font-weight: 600; color: #2c3e50; font-size: 0.85rem; letter-spacing: 0.5px; }
        .form-control, .form-select {
            border-radius: 12px; padding: 12px 15px; border: 1px solid #dee2e6; background: #fbfbfb;
        }
        .input-group-text { border-radius: 12px 0 0 12px; background: #f1f3f5; border: 1px solid #dee2e6; }
        .form-control:focus { border-color: #2c3e50; box-shadow: none; background: white; }
        .btn-save { background: #2c3e50; color: white; border-radius: 50px; padding: 12px 40px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-save:hover { background: #1a252f; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .header-icon { width: 60px; height: 60px; background: #2c3e50; color: white; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <?php include '../../layouts/navbar.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="glass-card">
                    <div class="header-icon shadow-sm"><i class="fas fa-user-plus"></i></div>
                    <h2 class="fw-bold text-dark">Registrasi Staff Baru</h2>
                    <p class="text-muted mb-4">Tambahkan anggota tim baru untuk mengelola operasional Petshop.</p>
                    <hr class="mb-5 opacity-50">
                    
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">
                            <!-- Data Personal -->
                            <div class="col-md-4">
                                <label class="form-label text-uppercase">ID Karyawan</label>
                                <input type="text" name="id_karyawan" class="form-control" placeholder="K00X" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label text-uppercase">Nama Lengkap</label>
                                <input type="text" name="nama_karyawan" class="form-control" placeholder="Nama asli staff" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-uppercase">Jabatan</label>
                                <input type="text" name="jabatan" class="form-control" placeholder="Kasir / Groomer / Admin" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-uppercase">Nomor Telepon (WhatsApp)</label>
                                <input type="text" name="no_telp" class="form-control" placeholder="085778240372" required>
                            </div>

                            <!-- Data Akun Login -->
                            <div class="col-md-4">
                                <label class="form-label text-uppercase">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-at"></i></span>
                                    <input type="text" name="username" class="form-control" placeholder="User login" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-uppercase">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-uppercase">Role Sistem</label>
                                <select name="role_karyawan" class="form-select" required>
                                    <option value="">-- Pilih Akses --</option>
                                    <option value="Admin">Admin (Akses Penuh)</option>
                                    <option value="Karyawan">Karyawan (Terbatas)</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-uppercase">Foto Profil</label>
                                <input type="file" name="foto" class="form-control" accept="image/*">
                                <div class="form-text small text-info"><i class="fas fa-info-circle me-1"></i> Gunakan foto formal dengan latar belakang polos.</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-5">
                            <a href="karyawan_tampil.php" class="btn btn-light px-4 py-2 border rounded-pill fw-bold"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
                            <button type="submit" name="simpan" class="btn btn-save shadow">SIMPAN DATA STAFF <i class="fas fa-check-circle ms-2"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>