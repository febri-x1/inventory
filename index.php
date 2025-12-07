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
    <title>Dashboard | bakul scnd12</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: white;
            color: black;
        }
        header {
            background: #D4DE95;
            color: black;
            padding: 20px;
            text-align: center;
        }
        nav {
            background: #636B2F;
            display: flex;
            justify-content: center;
            padding: 10px 0;
        }
        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        nav a:hover {
            background-color: #556b2f;
        }
        .container {
            padding: 30px;
            text-align: center;
        }
        h1 {
            margin: 0;
            font-size: 24px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Sistem Persediaan Thrifting <br><span style="color:#3D4127">BAKUL SCND12</span></h1>
    </header>
    <nav>
        <a href="pages/barang.php">Stock Barang</a>
        <a href="pages/barang_masuk.php">Barang Masuk</a>
        <a href="pages/barang_keluar.php">Barang Keluar</a>
        <a href="pages/laporan_keuangan.php">Laporan Keuangan</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <p>Selamat datang di dashboard! Silakan pilih menu di atas.</p>
    </div>
</body>
</html>