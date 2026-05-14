<?php
session_start();
include '../../config/koneksi.php';

// 1. Proteksi: Hanya Admin yang boleh edit karyawan
if ($_SESSION['role'] != 'Admin') {
    header("Location: ../../dashboard/index.php");
    exit;
}

$role = $_SESSION['role'];
$bg_img = "https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=1920&q=80";

// 2. AMBIL DATA STAFF BERDASARKAN ID
$id = $_GET['id'];
$sql_ambil = "SELECT * FROM karyawan WHERE id_karyawan = '$id'";
$query_ambil = sqlsrv_query($conn, $sql_ambil);
$data = sqlsrv_fetch_array($query_ambil, SQLSRV_FETCH_ASSOC);

if (!$data) {
    header("Location: karyawan_tampil.php");
    exit;
}

// 3. PROSES UPDATE DATA (Tanpa Alert)
if (isset($_POST['update'])) {
    $nama  = $_POST['nama_karyawan'];
    $jab   = $_POST['jabatan'];
    $telp  = $_POST['no_telp'];
    $user  = $_POST['username'];
    $pass  = $_POST['password'];
    $role_pilih = $_POST['role_karyawan'];

    // LOGIKA UPDATE FOTO PROFIL
    $nama_foto = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    $folder    = "../../assets/uploads/karyawan/";

    if ($nama_foto != "") {
        // Hapus foto lama jika bukan foto default
        if ($data['foto_karyawan'] != 'default_user.jpg' && file_exists($folder . $data['foto_karyawan'])) {
            unlink($folder . $data['foto_karyawan']);
        }
        move_uploaded_file($tmp_name, $folder . $nama_foto);
    } else {
        $nama_foto = $data['foto_karyawan'];
    }

    $sql_up = "UPDATE karyawan SET nama_karyawan=?, jabatan=?, no_telp=?, username=?, password=?, role=?, foto_karyawan=? WHERE id_karyawan=?";
    $params = array($nama, $jab, $telp, $user, $pass, $role_pilih, $nama_foto, $id);
    $stmt = sqlsrv_query($conn, $sql_up, $params);

    if ($stmt) {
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
    <title>Edit Staff | Petshop Pro</title>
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
        .form-control:focus { border-color: #2c3e50; box-shadow: none; background: white; }
        .btn-update { background: #2c3e50; color: white; border-radius: 50px; padding: 12px 40px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-update:hover { background: #1a252f; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        
        /* Gaya Pratinjau Foto Bulat */
        .avatar-preview {
            width: 100px; height: 100px; object-fit: cover; border-radius: 50%;
            border: 4px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .header-icon { width: 60px; height: 60px; background: #2c3e50; color: white; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <?php include '../../layouts/navbar.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="glass-card">
                    <div class="header-icon shadow-sm"><i class="fas fa-user-edit"></i></div>
                    <h2 class="fw-bold text-dark">Perbarui Data Staff</h2>
                    <p class="text-muted mb-4">Ubah informasi profil atau hak akses akun karyawan ini.</p>
                    <hr class="mb-5 opacity-50">
                    
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">
                            <!-- Foto Profil Saat Ini -->
                            <div class="col-12 text-center mb-2">
                                <img src="../../assets/uploads/karyawan/<?php echo $data['foto_karyawan']; ?>" class="avatar-preview mb-2">
                                <div class="small text-muted fw-bold">Foto Saat Ini</div>
                            </div>

                            <!-- Data Personal -->
                            <div class="col-md-4">
                                <label class="form-label text-uppercase small">ID Karyawan (Kunci)</label>
                                <input type="text" class="form-control bg-light text-muted fw-bold" value="<?php echo $data['id_karyawan']; ?>" readonly>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label text-uppercase small">Nama Lengkap</label>
                                <input type="text" name="nama_karyawan" class="form-control" value="<?php echo $data['nama_karyawan']; ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-uppercase small">Jabatan</label>
                                <input type="text" name="jabatan" class="form-control" value="<?php echo $data['jabatan']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-uppercase small">Nomor Telepon (WhatsApp)</label>
                                <input type="text" name="no_telp" class="form-control" value="<?php echo $data['no_telp']; ?>" required>
                            </div>

                            <!-- Data Akun -->
                            <div class="col-md-4">
                                <label class="form-label text-uppercase small">Username</label>
                                <input type="text" name="username" class="form-control" value="<?php echo $data['username']; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-uppercase small">Password Baru</label>
                                <input type="text" name="password" class="form-control" value="<?php echo $data['password']; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-uppercase small">Role Akses</label>
                                <select name="role_karyawan" class="form-select" required>
                                    <option value="Admin" <?php if($data['role'] == 'Admin') echo 'selected'; ?>>Admin</option>
                                    <option value="Karyawan" <?php if($data['role'] == 'Karyawan') echo 'selected'; ?>>Karyawan</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-uppercase small">Ganti Foto Profil</label>
                                <input type="file" name="foto" class="form-control" accept="image/*">
                                <div class="form-text small text-info"><i class="fas fa-info-circle me-1"></i> Kosongkan jika tidak ingin mengganti foto profil.</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-5">
                            <a href="karyawan_tampil.php" class="btn btn-light px-4 py-2 border rounded-pill fw-bold"><i class="fas fa-times me-2"></i>Batal</a>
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