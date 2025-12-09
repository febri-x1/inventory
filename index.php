<?php
session_start();
// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
include 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | MANTAN STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }
        .navbar-custom {
            background-color: #636B2F;
            padding: 12px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            color: white !important;
            font-weight: 600;
            font-size: 1.3rem;
            letter-spacing: 1px;
        }
        .welcome-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-left: 5px solid #636B2F;
        }
        /* Style untuk Menu Card */
        .menu-card {
            background: white;
            border-radius: 15px;
            padding: 30px 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            height: 100%;
            text-decoration: none;
            color: #333;
            display: block;
            position: relative;
            overflow: hidden;
        }
        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(99, 107, 47, 0.2);
            color: #636B2F;
        }
        .menu-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: #636B2F;
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        .menu-card:hover::after {
            transform: scaleX(1);
        }
        .icon-box {
            font-size: 40px;
            margin-bottom: 15px;
            color: #636B2F;
        }
        .menu-title {
            font-weight: 600;
            font-size: 1.1rem;
        }
        /* Style Dropdown User */
        .dropdown-menu {
            border-radius: 10px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 10px;
        }
        .dropdown-item {
            padding: 10px 20px;
            font-size: 0.95rem;
        }
        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #636B2F;
        }
        .dropdown-item.text-danger:hover {
            background-color: #fff5f5;
            color: #dc3545;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom mb-4 sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="fas fa-box-open me-2"></i> MANTAN STORE
            </a>

            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white d-flex align-items-center bg-white bg-opacity-10 rounded-pill px-3 py-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle fa-lg me-2"></i> 
                            <span>Admin</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end animate slideIn">
                            <li><span class="dropdown-item-text text-muted small">Logged in as<br><strong><?= $_SESSION['user']; ?></strong></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="pages/ganti_password.php">
                                    <i class="fas fa-key me-2 text-warning"></i> Ganti Password
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger fw-bold" href="logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-section d-flex justify-content-between align-items-center animate-fade-in">
            <div>
                <h2 class="fw-bold mb-1" style="color: #3D4127;">Dashboard Utama</h2>
                <p class="text-muted mb-0">Selamat datang kembali! Berikut ringkasan inventaris Anda.</p>
            </div>
            <div class="d-none d-md-block opacity-25">
                <i class="fas fa-warehouse fa-4x"></i>
            </div>
        </div>

        <div class="row g-4">
            
            <div class="col-6 col-md-3">
                <a href="pages/barang.php" class="menu-card">
                    <div class="icon-box"><i class="fas fa-boxes"></i></div>
                    <div class="menu-title">Stok Barang</div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="pages/barang_masuk.php" class="menu-card">
                    <div class="icon-box"><i class="fas fa-arrow-circle-down text-success"></i></div>
                    <div class="menu-title">Barang Masuk</div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="pages/barang_keluar.php" class="menu-card">
                    <div class="icon-box"><i class="fas fa-cash-register text-danger"></i></div>
                    <div class="menu-title">Penjualan</div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="pages/laporan_keuangan.php" class="menu-card">
                    <div class="icon-box"><i class="fas fa-file-invoice-dollar text-warning"></i></div>
                    <div class="menu-title">Laporan</div>
                </a>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>