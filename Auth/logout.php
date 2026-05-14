<?php
// 1. Mulai session agar sistem tahu siapa yang mau keluar
session_start();

// 2. Hapus semua data yang tersimpan di session (Role, Nama, ID)
session_unset();

// 3. Hancurkan session secara total
session_destroy();

// 4. Usir atau pindahkan user kembali ke halaman login
echo "<script>
    
    window.location.href = 'login.php';
</script>";
?>