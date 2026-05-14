<?php 
// Tambahkan di paling atas file
$error_class = "";
if(isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'){
    $error_class = "error-input";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | Petshop Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    .error-input {
    background-color: #e67e5d !important; /* Warna Salmon/Oranye sesuai gambar */
    color: white !important;
    border: 1px solid #c0392b !important;
}
.error-input::placeholder { color: rgba(255,255,255,0.8); }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(44, 62, 80, 0.7), rgba(44, 62, 80, 0.7)), 
                        url('https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1920&q=80');
            background-size: cover; background-position: center; height: 100vh;
            display: flex; align-items: center; justify-content: center; margin: 0;
        }
        .reset-card {
            width: 450px; background: white; border-radius: 25px; padding: 50px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3); text-align: center;
        }
        .icon-circle {
            width: 80px; height: 80px; background: #eef2f7; color: #2c3e50;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 25px; font-size: 35px;
        }
        .form-control {
            border-radius: 12px; padding: 12px 18px; border: none; background: #f8f9fa;
        }
        .btn-verify {
            background: #2c3e50; color: white; border-radius: 12px; padding: 14px;
            font-weight: 700; border: none; transition: 0.3s;
        }
        .btn-verify:hover { background: #1a252f; transform: translateY(-3px); color: #0dcaf0; }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="icon-circle shadow-sm">
            <i class="fas fa-key"></i>
        </div>
        <h3 class="fw-bold text-dark mb-1">Lupa Password?</h3>
        <p class="text-muted small mb-4">Jangan khawatir! Masukkan detail akun Anda untuk verifikasi identitas.</p>

        <form action="proses_lupa_password.php" method="POST">
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold">Username</label>
                <div class="input-group shadow-sm rounded-4">
                    <span class="input-group-text border-0 bg-light"><i class="fas fa-user text-muted"></i></span>
                    <input type="text" name="username" class="form-control <?php echo $error_class; ?>" placeholder="Username Anda" required>
                </div>
            </div>
            <div class="mb-4 text-start">
                <label class="form-label small fw-bold">Nomor HP Terdaftar</label>
                <div class="input-group shadow-sm rounded-4">
                    <span class="input-group-text border-0 bg-light"><i class="fas fa-phone text-muted"></i></span>
                    <input type="text" name="kontak" class="form-control <?php echo $error_class; ?>" placeholder="contoh: 0822112" required>
                </div>
            </div>
            <button type="submit" name="verifikasi" class="btn btn-verify w-100 mb-3">VERIFIKASI SEKARANG</button>
            <a href="login.php" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i> Kembali ke Login</a>
        </form>
    </div>
</body>
</html>