<?php
session_start();
include '../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan | Bakul Scnd12</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0">Laporan Keuangan</h2>
                <p class="text-muted">Ringkasan pemasukan dari barang keluar.</p>
            </div>
            <div>
                <a href="export_laporan.php" class="btn btn-success"><i class="fas fa-file-excel"></i> Export Excel</a>
                <a href="../index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Jumlah Terjual</th>
                            <th class="text-end">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Contoh Query (Sesuaikan dengan tabel Anda sebenarnya)
                        // $sql = "SELECT * FROM barang_keluar JOIN stock ON ...";
                        $no = 1;
                        // while($r = mysqli_fetch_array($sql)){ ... }
                        ?>
                        <tr>
                            <td>1</td>
                            <td>2025-12-01</td>
                            <td>Kemeja Flannel</td>
                            <td>2</td>
                            <td class="text-end">Rp 150.000</td>
                        </tr>
                        <tr class="fw-bold table-warning">
                            <td colspan="4" class="text-center">TOTAL PEMASUKAN</td>
                            <td class="text-end">Rp 150.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>