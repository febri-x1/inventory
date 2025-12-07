<?php
session_start();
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
    <title>Dashboard | Bakul Scnd12</title>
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
            padding: 15px 0;
        }
        .navbar-brand {
            color: white !important;
            font-weight: 600;
            font-size: 1.2rem;
        }
        .welcome-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-left: 5px solid #636B2F;
        }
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
        }
        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(99, 107, 47, 0.2);
            background-color: #fff;
            color: #636B2F;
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
    </style>
</head>
<body>

    <nav class="navbar navbar-custom mb-4">
        <div class="container">
            <span class="navbar-brand"><i class="fas fa-box-open me-2"></i>MANTAN STORE</span>
            <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-section d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1">Selamat Datang, Admin!</h4>
                <p class="text-muted mb-0">Kelola stok barang thrifting Anda dengan mudah di sini.</p>
            </div>
            <div class="d-none d-md-block">
                <i class="fas fa-user-circle fa-3x text-muted opacity-25"></i>
            </div>
        </div>

        <div class="row g-4">
            
            <div class="col-6 col-md-3">
                <a href="pages/barang.php" class="menu-card">
                    <div class="icon-box">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="menu-title">Stok Barang</div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="pages/barang_masuk.php" class="menu-card">
                    <div class="icon-box">
                        <i class="fas fa-arrow-circle-down text-success"></i>
                    </div>
                    <div class="menu-title">Barang Masuk</div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="pages/barang_keluar.php" class="menu-card">
                    <div class="icon-box">
                        <i class="fas fa-arrow-circle-up text-danger"></i>
                    </div>
                    <div class="menu-title">Barang Keluar</div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="pages/laporan_keuangan.php" class="menu-card">
                    <div class="icon-box">
                        <i class="fas fa-file-invoice-dollar text-warning"></i>
                    </div>
                    <div class="menu-title">Laporan</div>
                </a>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>