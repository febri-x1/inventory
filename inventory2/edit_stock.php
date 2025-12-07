<?php
include "db.php";
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM stock WHERE id=$id")->fetch_assoc();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item = $_POST['item'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];
    $conn->query("UPDATE stock SET item='$item', qty=$qty, price=$price WHERE id=$id");
    header("Location: stock.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Stok</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-5">
<h2>Edit Barang</h2>
<form method="POST">
<input name="item" class="form-control" value="<?= $data['item'] ?>" required><br>
<input name="qty" type="number" class="form-control" value="<?= $data['qty'] ?>" required><br>
<input name="price" type="number" class="form-control" value="<?= $data['price'] ?>" required><br>
<button class="btn btn-primary">Simpan</button>
<a href="stock.php" class="btn btn-secondary">Batal</a>
</form></body></html>
