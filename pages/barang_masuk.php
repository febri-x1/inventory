<?php
session_start();
if (!isset($_SESSION['user'])) header('Location: ../login.php');
include '../config/koneksi.php';

// Tambah data barang masuk
if (isset($_POST['tambah'])) {
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];
    $harga_beli = $_POST['harga_beli'];
    $tanggal = $_POST['tanggal'];
    mysqli_query($conn, "INSERT INTO barang_masuk (id_barang, jumlah, harga_beli, tanggal) VALUES ('$id_barang', '$jumlah', '$harga_beli', '$tanggal')");
    header('Location: barang_masuk.php');
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM barang_masuk WHERE id=$id");
    header('Location: barang_masuk.php');
}

// Edit data
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];
    $harga_beli = $_POST['harga_beli'];
    $tanggal = $_POST['tanggal'];
    mysqli_query($conn, "UPDATE barang_masuk SET id_barang='$id_barang', jumlah='$jumlah', harga_beli='$harga_beli', tanggal='$tanggal' WHERE id='$id'");
    header('Location: barang_masuk.php');
}

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$query = "SELECT bm.*, b.nama_barang FROM barang_masuk bm JOIN barang b ON bm.id_barang = b.id";
if ($cari) {
    $query .= " WHERE b.nama_barang LIKE '%$cari%'";
}
$result = mysqli_query($conn, $query);

// Untuk data edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang_masuk WHERE id=$id"));
}
$barang_list = mysqli_query($conn, "SELECT * FROM barang");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Barang Masuk</title>
     <style>
        body {
            background: #f5f5dc;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
            color: #333;
        }
        h2 {
            text-align: center;
            color: #556b2f;
        }
        form, table {
            margin: 20px auto;
            max-width: 800px;
        }
        form select, form input {
            padding: 10px;
            margin: 5px 0;
            width: 100%;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        form button {
            padding: 10px;
            background: #6b8e23;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        form button:hover {
            background: #556b2f;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        table th, table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        table th {
            background: #cddc39;
        }
        .search-form {
            text-align: right;
            margin-bottom: 10px;
        }
        .search-form input {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .search-form button {
            padding: 8px 16px;
            background: #6b8e23;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .back-link {
            text-align: center;
            margin-top: 30px;
        }
        a {
            color: #6b8e23;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<h2>Data Barang Masuk</h2>

<form method="post">
    <input type="hidden" name="id" value="<?= $edit_data['id'] ?? '' ?>">
    <select name="id_barang" required>
        <option value="">-- Pilih Barang --</option>
        <?php while ($b = mysqli_fetch_assoc($barang_list)): ?>
            <option value="<?= $b['id'] ?>" <?= isset($edit_data['id_barang']) && $edit_data['id_barang'] == $b['id'] ? 'selected' : '' ?>>
                <?= $b['nama_barang'] ?>
            </option>
        <?php endwhile; ?>
    </select>
    <input type="number" name="jumlah" placeholder="Jumlah" required value="<?= $edit_data['jumlah'] ?? '' ?>">
    <input type="number" name="harga_beli" placeholder="Harga Beli" required value="<?= $edit_data['harga_beli'] ?? '' ?>">
    <input type="date" name="tanggal" required value="<?= $edit_data['tanggal'] ?? date('Y-m-d') ?>">
    <button type="submit" name="<?= $edit_data ? 'update' : 'tambah' ?>">
        <?= $edit_data ? 'Update' : 'Tambah' ?>
    </button>
</form>

<form method="get">
    <input type="text" name="cari" placeholder="Cari Barang..." value="<?= htmlspecialchars($cari) ?>">
    <button type="submit">Cari</button>
</form>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nama Barang</th>
        <th>Jumlah</th>
        <th>Harga Beli</th>
        <th>Total</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
            <td><?= $row['jumlah'] ?></td>
            <td>Rp<?= number_format($row['harga_beli']) ?></td>
            <td>Rp<?= number_format($row['jumlah'] * $row['harga_beli']) ?></td>
            <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
            <td>
                <a href="?edit=<?= $row['id'] ?>">Edit</a> |
                <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<a href="barang.php">← Kembali ke Barang</a>
</body>
</html>