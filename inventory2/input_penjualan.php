<?php
include "db.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $item = $_POST['item'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];
    $conn->query("INSERT INTO sales (item, qty, price) VALUES ('$item', $qty, $price)");
    header("Location: laporan.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Input Penjualan</h2>
    <form action="" method="POST" class="row g-3">
        <div class="col-md-4">
            <input type="text" name="item" class="form-control" placeholder="Nama Barang" required>
        </div>
        <div class="col-md-3">
            <input type="number" name="qty" class="form-control" placeholder="Jumlah Terjual" required>
        </div>
        <div class="col-md-3">
            <input type="number" name="price" class="form-control" placeholder="Harga Jual" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100">Simpan</button>
        </div>
    </form>
    <a href="index.html" class="btn btn-secondary mt-3">Kembali</a>
</body>
</html>
