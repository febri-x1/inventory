<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "db.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Stok</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Kelola Stok Barang</h2>

    <form action="add_stock.php" method="POST" class="row g-3">
        <div class="col-md-4">
            <input type="text" name="item" class="form-control" placeholder="Nama Barang" required>
        </div>
        <div class="col-md-3">
            <input type="number" name="qty" class="form-control" placeholder="Jumlah" required>
        </div>
        <div class="col-md-3">
            <input type="number" name="price" class="form-control" placeholder="Harga Satuan" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Tambah</button>
        </div>
    </form>

    <table class="table mt-4 table-bordered">
        <thead class="table-light">
            <tr>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM stock");
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".htmlspecialchars($row['item'])."</td>
                        <td>{$row['qty']}</td>
                        <td>Rp " . number_format($row['price'], 0, ',', '.') . "</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>

    <a href="index.html" class="btn btn-secondary mt-3">Kembali ke Beranda</a>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
