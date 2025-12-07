<?php
include '../config/koneksi.php';

$from = isset($_GET['from']) ? $_GET['from'] : '';
$to = isset($_GET['to']) ? $_GET['to'] : '';

$total_modal = 0;
$total_penjualan = 0;

if ($from && $to) {
    $where = "WHERE tanggal BETWEEN '$from 00:00:00' AND '$to 23:59:59'";

    // Hitung total modal dari pembelian
    $pembelian = mysqli_query($conn, "SELECT jumlah, harga_beli FROM barang_masuk $where");
    while ($p = mysqli_fetch_assoc($pembelian)) {
        $total_modal += $p['jumlah'] * $p['harga_beli'];
    }

    // Hitung total penjualan
    $penjualan = mysqli_query($conn, "SELECT jumlah, harga_jual FROM barang_keluar $where");
    while ($k = mysqli_fetch_assoc($penjualan)) {
        $total_penjualan += $k['jumlah'] * $k['harga_jual'];
    }

    $keuntungan = $total_penjualan - $total_modal;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan | bakul scnd12</title>
    <style>
        body {
            background: #ffffff;
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        h2 {
            color: #3D4127;
            text-align: center;
            margin-bottom: 30px;
        }
        form.filter-periode {
            text-align: center;
            margin-bottom: 30px;
        }
        form.filter-periode input[type="date"] {
            padding: 10px;
            margin: 0 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }
        form.filter-periode button {
            padding: 10px 20px;
            background-color: olive;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
        form.filter-periode button:hover {
            background-color: #708238;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #f6f8e6;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            margin-top: 20px;
        }
        table th, table td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }
        table th {
            background: #D4DE95;
            color: #3D4127;
        }
        .print-export-buttons {
            text-align: center;
            margin-top: 20px;
        }
        .print-export-buttons button,
        .print-export-buttons a button {
            margin: 5px;
            padding: 10px 20px;
            background-color: olive;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
        .print-export-buttons button:hover,
        .print-export-buttons a button:hover {
            background-color: #708238;
        }
        a.back-link {
            display: block;
            margin-top: 30px;
            text-align: center;
            color: #636B2F;
            font-weight: bold;
            text-decoration: none;
        }
        a.back-link:hover {
            color: #4e541f;
        }
        @media print {
            form.filter-periode,
            .print-export-buttons,
            a.back-link {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <h2>Laporan Keuangan</h2>

    <form method="get" class="filter-periode">
        <label>Dari tanggal:</label>
        <input type="date" name="from" value="<?= htmlspecialchars($from) ?>" required>
        <label>Sampai tanggal:</label>
        <input type="date" name="to" value="<?= htmlspecialchars($to) ?>" required>
        <button type="submit">Tampilkan</button>
    </form>

    <?php if ($from && $to): ?>
        <div class="print-export-buttons">
            <button onclick="window.print()">🖨️ Cetak</button>
            <a href="export_laporan.php?from=<?= $from ?>&to=<?= $to ?>" target="_blank">
                <button type="button">📄 Export Excel</button>
            </a>
        </div>

        <table>
            <tr>
                <th>Periode</th>
                <td><?= htmlspecialchars($from) ?> s/d <?= htmlspecialchars($to) ?></td>
            </tr>
            <tr>
                <th>Total Modal Pembelian</th>
                <td>Rp <?= number_format($total_modal, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <th>Total Penjualan</th>
                <td>Rp <?= number_format($total_penjualan, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <th><?= ($keuntungan >= 0) ? 'Laba' : 'Rugi' ?></th>
                <td>Rp <?= number_format(abs($keuntungan), 0, ',', '.') ?></td>
            </tr>
        </table>
    <?php endif; ?>

    <a href="../index.php" class="back-link">← Kembali ke Dashboard</a>

</body>
</html>