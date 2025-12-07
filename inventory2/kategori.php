<?php
include "db.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $conn->query("INSERT INTO kategori (name) VALUES ('$name')");
}
$data = $conn->query("SELECT * FROM kategori");
?>
<!DOCTYPE html>
<html>
<head><title>Kelola Kategori</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-5">
<h2>Kelola Kategori</h2>
<form method="POST" class="d-flex gap-2 mb-3">
    <input name="name" class="form-control" placeholder="Nama Kategori" required>
    <button class="btn btn-primary">Tambah</button>
</form>
<table class="table">
    <tr><th>ID</th><th>Nama</th></tr>
    <?php while ($row = $data->fetch_assoc()) { echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td></tr>"; } ?>
</table>
<a href="index.html" class="btn btn-secondary">Kembali</a>
</body></html>
