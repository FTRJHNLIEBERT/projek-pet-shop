<?php 
// Cek apakah ada kiriman pesan gagal dari proses_login
$error_class = "";
if(isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'){
    $error_class = "is-invalid error-input"; // CSS untuk warna merah
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Petshop Pro</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Warna input saat salah (Mirip gambar) */
        .error-input {
            background-color: #e67e5d !important; /* Warna oranye kemerahan */
            color: white !important;
            border: 1px solid #c0392b !important;
        }

        /* Mengubah warna teks placeholder saat error agar tetap kelihatan */
        .error-input::placeholder {
            color: rgba(255,255,255,0.8);
        }

        /* Animasi getar saat salah (Opsional tapi keren) */
        .error-input {
            animation: shake 0.2s ease-in-out 0s 2;
        }

        @keyframes shake {
            0% { margin-left: 0rem; }
            25% { margin-left: 0.5rem; }
            75% { margin-left: -0.5rem; }
            100% { margin-left: 0rem; }
        }
        body {
            font-family: 'Poppins', sans-serif;
            /* Background Gambar Anabul yang Berwarna */
            background: linear-gradient(rgba(44, 62, 80, 0.6), rgba(44, 62, 80, 0.6)), 
                        url('https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-container {
            width: 950px;
            background: #fff;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            display: flex;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Bagian Kiri (Branding Visual) */
        .login-visual {
            background: #2c3e50;
            width: 45%;
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .login-visual i {
            font-size: 100px;
            margin-bottom: 25px;
            color: #0dcaf0;
            filter: drop-shadow(0 5px 15px rgba(13, 202, 240, 0.4));
        }

        .login-visual h2 {
            letter-spacing: 2px;
            font-weight: 700;
        }

        /* Bagian Kanan (Form Input) */
        .login-form {
            width: 55%;
            padding: 60px;
            background: white;
        }

        .form-label {
            color: #2c3e50;
            font-weight: 600;
        }

        .input-group-text {
            background-color: #f8f9fa;
            border: none;
            color: #adb5bd;
            border-radius: 12px 0 0 12px;
        }

        .form-control {
            border-radius: 0 12px 12px 0;
            padding: 12px 18px;
            border: none;
            background: #f8f9fa;
            transition: all 0.3s;
        }

        .form-control:focus {
            box-shadow: none;
            background: #fff;
            border: 1px solid #0dcaf0;
        }

        .btn-login {
            background: #2c3e50;
            color: white;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            border: none;
            transition: 0.4s;
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            background: #1a252f;
            color: #0dcaf0;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .role-badge {
            font-size: 11px;
            padding: 6px 14px;
            border-radius: 50px;
            background: #f1f3f5;
            color: #495057;
            margin-right: 8px;
            margin-bottom: 8px;
            display: inline-block;
            border: 1px solid #dee2e6;
        }

        /* Responsive untuk HP */
        @media (max-width: 992px) {
            .login-visual { display: none; }
            .login-form { width: 100%; padding: 40px; }
            .login-container { width: 90%; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Bagian Visual (Kiri) -->
        <div class="login-visual">
            <i class="fas fa-paw"></i>
            <h2 class="mb-3">PETSHOP<br><span class="text-info">PRO</span></h2>
            <div class="w-75 h-1 bg-info mb-4" style="height: 3px; border-radius: 10px;"></div>
            <p class="opacity-75">Solusi cerdas manajemen toko hewan peliharaan dengan sistem yang modern dan terintegrasi.</p>
        </div>

        <!-- Bagian Form (Kanan) -->
        <div class="login-form">
            <h3 class="fw-bold mb-1 text-dark">Selamat Datang!</h3>
            <p class="text-muted mb-5">Silakan masuk untuk mengelola sistem Anda.</p>

            <form action="proses_login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label small">Username</label>
                    <div class="input-group shadow-sm rounded-4">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="username" class="form-control <?php echo $error_class; ?>" placeholder="Username" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small">Password</label>
                    <div class="input-group shadow-sm rounded-4">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control <?php echo $error_class; ?>" placeholder="Password" required>
                    </div>
                <!-- Tambahkan di bawah input password di login.php -->
                <div class="text-end mb-3">
                    <a href="lupa_password.php" class="text-muted small text-decoration-none">Lupa kata sandi?</a>
                </div>
                </div>

                <button type="submit" name="login" class="btn btn-login w-100 mb-4">
                    LOGIN SEKARANG <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <!-- Info Akun untuk Demo Kampus -->
            <div class="pt-4 border-top">
                <p class="text-muted small fw-bold mb-2 text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Akses Cepat (Demo):</p>
                <div class="d-flex flex-wrap">
                    <span class="role-badge"><i class="fas fa-user-shield me-1 text-primary"></i> Admin: admin</span>
                    <span class="role-badge"><i class="fas fa-user-tie me-1 text-success"></i> Staff: kasir1</span>
                    <span class="role-badge"><i class="fas fa-user me-1 text-info"></i> Cust: andi_member</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>