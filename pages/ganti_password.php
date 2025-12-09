<?php
session_start();
include '../config/koneksi.php';

// Cek Login
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit();
}

$alert_msg = "";
$alert_type = "";

// --- PROSES GANTI PASSWORD ---
if (isset($_POST['simpan'])) {
    $email = $_SESSION['user'];
    
    // Ambil input mentah untuk validasi kesamaan
    $pass_lama_input = $_POST['pass_lama']; 
    $pass_baru = $_POST['pass_baru'];
    $konfirmasi = $_POST['konfirmasi_pass'];

    // Hash password lama untuk pengecekan ke database
    $pass_lama_hash = md5($pass_lama_input); 

    // 1. Cek Password Lama apakah benar sesuai database
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$pass_lama_hash'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        
        // --- VALIDASI 1: Cek apakah Password Baru SAMA dengan Password Lama ---
        if ($pass_lama_input == $pass_baru) {
            $alert_msg = "Gagal! Password baru tidak boleh sama dengan password lama.";
            $alert_type = "warning";
        }
        // --- VALIDASI 2: Cek Panjang Password Minimal 5 Karakter ---
        elseif (strlen($pass_baru) < 5) {
            $alert_msg = "Gagal! Password baru minimal harus 5 karakter.";
            $alert_type = "warning";
        }
        // --- VALIDASI 3: Cek Kesesuaian Konfirmasi Password ---
        elseif ($pass_baru !== $konfirmasi) {
            $alert_msg = "Gagal! Konfirmasi password tidak cocok.";
            $alert_type = "danger";
        }
        else {
            // Jika semua validasi lolos, Update Database
            $pass_baru_hash = md5($pass_baru);
            $update = mysqli_query($conn, "UPDATE users SET password='$pass_baru_hash' WHERE email='$email'");
            
            if ($update) {
                $alert_msg = "Password berhasil diubah! Mengarahkan ke halaman login...";
                $alert_type = "success";
                // Redirect otomatis setelah 2 detik
                echo "<meta http-equiv='refresh' content='2;url=../logout.php'>";
            } else {
                $alert_msg = "Terjadi kesalahan koneksi ke database.";
                $alert_type = "danger";
            }
        }
    } else {
        $alert_msg = "Gagal! Password lama yang Anda masukkan salah.";
        $alert_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password | MANTAN STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .navbar-custom { background-color: #636B2F; }
        .btn-primary-custom { background-color: #636B2F; border-color: #636B2F; padding: 10px; font-size: 16px; }
        .btn-primary-custom:hover { background-color: #4e541f; }
        .input-group-text { background-color: #fff; border-right: none; color: #636B2F; }
        .form-control { border-left: none; box-shadow: none !important; }
        .input-group:focus-within { box-shadow: 0 0 0 0.25rem rgba(99, 107, 47, 0.25); border-radius: 0.375rem; }
        .input-group:focus-within .form-control, .input-group:focus-within .input-group-text { border-color: #636B2F; }
        .btn-toggle-pass { border-left: none; border-color: #ced4da; background: white; color: #6c757d; }
        .btn-toggle-pass:hover { background: #f8f9fa; color: #333; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php"><i class="fas fa-lock me-2"></i>MANTAN STORE</a>
            <div class="ms-auto">
                <a href="../index.php" class="btn btn-outline-light btn-sm rounded-pill px-3"><i class="fas fa-arrow-left"></i> Batal</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                
                <?php if (!empty($alert_msg)): ?>
                    <div class="alert alert-<?= $alert_type ?> alert-dismissible fade show shadow-sm" role="alert">
                        <?php if($alert_type == 'success') echo '<i class="fas fa-check-circle me-2"></i>'; ?>
                        <?php if($alert_type == 'danger' || $alert_type == 'warning') echo '<i class="fas fa-exclamation-circle me-2"></i>'; ?>
                        <?= $alert_msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card card-custom p-4">
                    <div class="text-center mb-4 mt-2">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-key fa-2x text-warning"></i>
                        </div>
                        <h4 class="fw-bold text-dark">Ganti Password</h4>
                        <p class="text-muted small">Amankan akun Anda secara berkala.</p>
                    </div>

                    <form action="" method="POST">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Password Lama</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="pass_lama" class="form-control" id="passLama" placeholder="Ketik password saat ini" required>
                                <button class="btn btn-toggle-pass" type="button" onclick="togglePass('passLama')"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                                <input type="password" name="pass_baru" class="form-control" id="passBaru" placeholder="Minimal 5 karakter" minlength="5" required>
                                <button class="btn btn-toggle-pass" type="button" onclick="togglePass('passBaru')"><i class="fas fa-eye"></i></button>
                            </div>
                            <div class="form-text text-muted" style="font-size: 0.8rem;">*Min. 5 karakter & berbeda dari password lama.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted">Ulangi Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                <input type="password" name="konfirmasi_pass" class="form-control" id="passKonfirm" placeholder="Ketik ulang password baru" required>
                                <button class="btn btn-toggle-pass" type="button" onclick="togglePass('passKonfirm')"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>

                        <button type="submit" name="simpan" class="btn btn-primary-custom text-white w-100 fw-bold rounded-3 shadow-sm">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePass(id) {
            var input = document.getElementById(id);
            var icon = event.currentTarget.querySelector('i');
            
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>