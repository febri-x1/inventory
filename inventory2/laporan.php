<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ambil semua data penjualan
$result = $conn->query("SELECT * FROM sales");

$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Laporan Keuangan</h2>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Nama Barang</th>
                <th>Jumlah Terjual</th>
                <th>Harga</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) {
                $subtotal = $row['qty'] * $row['price'];
                $total += $subtotal;
                echo "<tr>
                        <td>{$row['item']}</td>
                        <td>{$row['qty']}</td>
                        <td>Rp " . number_format($row['price'], 0, ',', '.') . "</td>
                        <td>Rp " . number_format($subtotal, 0, ',', '.') . "</td>
                    </tr>";
            } ?>
            <tr class="table-secondary">
                <td colspan="3"><strong>Total Pendapatan</strong></td>
                <td><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
            </tr>
        </tbody>
    </table>
    <a href="index.html" class="btn btn-secondary mt-3">Kembali</a>
</body>
</html>
