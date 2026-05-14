<?php
session_start();
include '../../config/koneksi.php';
if ($_SESSION['role'] != 'Admin') { header("Location: ../../dashboard/index.php"); exit; }

$role = $_SESSION['role'];
$bg_img = "https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=1920&q=80";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Staff | Petshop Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(rgba(244, 247, 246, 0.8), rgba(244, 247, 246, 0.8)), url('<?php echo $bg_img; ?>'); background-size: cover; background-attachment: fixed; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-radius: 25px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .avatar-img { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 2px solid #2c3e50; }
        .btn-add { background: #2c3e50; color: white; border-radius: 50px; font-weight: 600; }
    </style>
</head>
<body>

    <?php include '../../layouts/navbar.php'; ?>

    <div class="container py-5">
        <div class="glass-card p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0 text-dark"><i class="fas fa-user-tie me-2"></i>Direktori Staff</h2>
                    <p class="text-muted">Kelola akun akses karyawan dan admin toko.</p>
                </div>
                <a href="karyawan_tambah.php" class="btn btn-add px-4 shadow"><i class="fas fa-user-plus me-2"></i>Tambah Staff</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">Profil</th>
                            <th>ID Staff</th>
                            <th>Nama Lengkap</th>
                            <th>Jabatan</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM karyawan ORDER BY id_karyawan ASC";
                        $query = sqlsrv_query($conn, $sql);
                        while($data = sqlsrv_fetch_array($query, SQLSRV_FETCH_ASSOC)) {
                        ?>
                        <tr class="border-bottom">
                            <td class="ps-4">
                                <img src="../../assets/uploads/karyawan/<?php echo $data['foto_karyawan']; ?>" class="avatar-img shadow-sm">
                            </td>
                            <td class="fw-bold"><?php echo $data['id_karyawan']; ?></td>
                            <td><?php echo $data['nama_karyawan']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo $data['jabatan']; ?></span></td>
                            <td class="text-muted small"><?php echo $data['username']; ?></td>
                            <td>
                                <span class="badge <?php echo ($data['role']=='Admin') ? 'bg-primary' : 'bg-success'; ?> rounded-pill px-3">
                                    <?php echo $data['role']; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="karyawan_edit.php?id=<?php echo $data['id_karyawan']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 border-2 fw-bold">Edit</a>
                                <button onclick="konfirmasiHapus('<?php echo $data['id_karyawan']; ?>')" class="btn btn-sm btn-outline-danger rounded-pill px-3 border-2 fw-bold ms-1">Hapus</button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function konfirmasiHapus(id) {
            Swal.fire({
                title: 'Hapus Akun?',
                text: "Staff ini tidak akan bisa login lagi!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#2c3e50',
                confirmButtonText: 'Ya, Hapus!',
                borderRadius: '20px'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "karyawan_hapus.php?id=" + id;
                }
            })
        }
    </script>
</body>
</html>