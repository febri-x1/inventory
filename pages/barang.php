<?php
session_start();
if (!isset($_SESSION['user']))
    header('Location: ../login.php');
include '../config/koneksi.php';

// Handle tambah, hapus
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_barang'];
    mysqli_query($conn, "INSERT INTO barang (nama_barang) VALUES ('$nama')");
    header('Location: barang.php');
}
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM barang WHERE id=$id");
    header('Location: barang.php');
}

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$query = "SELECT * FROM barang";
if ($cari) {
    $query .= " WHERE nama_barang LIKE '%$cari%'";
}
$barang = mysqli_query($conn, $query);

// Hitung stok dan cari yang kurang dari 15
$peringatan = [];
mysqli_data_seek($barang, 0);
while ($b = mysqli_fetch_assoc($barang)) {
    $id = $b['id'];
    $masuk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM barang_masuk WHERE id_barang=$id"))['total'] ?? 0;
    $keluar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM barang_keluar WHERE id_barang=$id"))['total'] ?? 0;
    $stok = $masuk - $keluar;

    if ($stok < 15) {
        $peringatan[] = [
            'nama' => $b['nama_barang'],
            'stok' => $stok
        ];
    }
}
mysqli_data_seek($barang, 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang | bakul scnd12</title>
    <style>
        body {
            background: #f5f5dc;
            color: #333;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }
        h2 {
            color: #556b2f;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-container {
            background: #fafad2;
            padding: 20px;
            border-radius: 12px;
            max-width: 600px;
            margin: 0 auto 30px auto;
            box-shadow: 0 0 10px rgba(85, 107, 47, 0.2);
        }
        .form-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .form-row input {
            flex: 1;
            min-width: 120px;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            background: #fff;
            color: #333;
        }
        .form-container button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            background: #6b8e23;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
        }
        .form-container button:hover {
            background: #556b2f;
        }
        form.search-form {
            text-align: right;
            margin-bottom: 20px;
        }
        form.search-form input {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        form.search-form button {
            padding: 8px 16px;
            background: #6b8e23;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        form.search-form button:hover {
            background: #556b2f;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        table th,
        table td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        table th {
            background: #cddc39;
            color: #333;
        }
        a {
            color: #6b8e23;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .back-link {
            display: block;
            margin-top: 30px;
            text-align: center;
        }
        .alert-warning {
            background-color: #ffdddd;
            border-left: 6px solid #f44336;
            padding: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h2>Data Barang</h2>

    <form class="form-container" method="post">
        <div class="form-row">
            <input type="text" name="nama_barang" placeholder="Nama Barang" required>
        </div>
        <button type="submit" name="tambah">Tambah Barang</button>
    </form>

    <form class="search-form" method="get">
        <input type="text" name="cari" placeholder="Cari Barang..." value="<?php echo htmlspecialchars($cari); ?>">
        <button type="submit">Cari</button>
    </form>

    <?php if (!empty($peringatan)): ?>
        <div class="alert-warning">
            <strong>Peringatan Stok Menipis!</strong><br>
            <?php foreach ($peringatan as $p): ?>
                Barang <strong><?= htmlspecialchars($p['nama']) ?></strong> tinggal <strong><?= $p['stok'] ?></strong><br>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php while ($b = mysqli_fetch_assoc($barang)): ?>
            <?php
            $id = $b['id'];
            $masuk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM barang_masuk WHERE id_barang=$id"))['total'] ?? 0;
            $keluar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM barang_keluar WHERE id_barang=$id"))['total'] ?? 0;
            $stok = $masuk - $keluar;
            ?>
            <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo htmlspecialchars($b['nama_barang']); ?></td>
                <td <?php if ($stok < 15) echo 'style="color: red; font-weight: bold"'; ?>>
                    <?php echo $stok; ?>
                </td>
                <td><a href="barang.php?hapus=<?php echo $id; ?>" onclick="return confirm('Hapus data?')">Hapus</a></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <div class="back-link">
        <a href="../index.php">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
