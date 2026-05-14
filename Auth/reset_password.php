<?php 
// Tambahkan di paling atas file
$error_class = "";
if(isset($_GET['pesan']) && $_GET['pesan'] == 'tidak_cocok'){
    $error_class = "error-input";
}
?>
<?php session_start(); if(!isset($_SESSION['reset_user'])) { header("Location: lupa_password.php"); } ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Set Password Baru | Petshop Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .error-input {
    background-color: #e67e5d !important;
    color: white !important;
    border: 1px solid #c0392b !important;
}
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(13, 202, 240, 0.8), rgba(44, 62, 80, 0.9)), 
                        url('https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=1920&q=80');
            background-size: cover; background-position: center; height: 100vh;
            display: flex; align-items: center; justify-content: center; margin: 0;
        }
        .reset-card {
            width: 450px; background: white; border-radius: 25px; padding: 50px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3); text-align: center;
        }
        .icon-circle {
            width: 80px; height: 80px; background: #d1f7ff; color: #0dcaf0;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 25px; font-size: 35px;
        }
        .form-control { border-radius: 12px; padding: 12px 18px; border: none; background: #f8f9fa; }
        .btn-save { background: #0dcaf0; color: white; border-radius: 12px; padding: 14px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-save:hover { background: #0bb5d8; transform: scale(1.02); box-shadow: 0 10px 20px rgba(13, 202, 240, 0.3); }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="icon-circle">
            <i class="fas fa-lock-open"></i>
        </div>
        <h3 class="fw-bold text-dark mb-1">Password Baru</h3>
        <p class="text-muted small mb-4">Akun terverifikasi! Silakan buat kata sandi baru yang aman.</p>

        <form action="update_password.php" method="POST">
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold">Password Baru</label>
                <input type="password" name="pass1" class="form-control <?php echo $error_class; ?>" placeholder="Password Baru" required>
            </div>
            <div class="mb-4 text-start">
                <label class="form-label small fw-bold">Konfirmasi Password</label>
                <input type="password" name="pass2" class="form-control <?php echo $error_class; ?>" placeholder="Konfirmasi Password" required>
            </div>
            <button type="submit" name="update" class="btn btn-save w-100 fw-bold shadow">SIMPAN & LOGIN ULANG</button>
        </form>
    </div>
</body>
</html>
<?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'tidak_cocok'): ?>
    <p class="text-danger small mt-2 fw-bold">Password tidak cocok! Silakan ulangi.</p>
<?php endif; ?>