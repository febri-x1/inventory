<?php
session_start();
include '../config/koneksi.php';

// Cek Login
if (!isset($_SESSION['user'])) { 
    header('Location: ../login.php'); 
    exit(); 
}

// --- LOGIKA FILTER WAKTU ---
$periode = isset($_GET['periode']) ? $_GET['periode'] : 'semua';
$where_clause = "";
$label_periode = "Semua Data";

switch ($periode) {
    case 'hari':
        $where_clause = "WHERE DATE(tanggal) = CURDATE()";
        $label_periode = "Hari Ini (" . date('d M Y') . ")";
        break;
    case 'minggu':
        // Data 7 hari terakhir
        $where_clause = "WHERE tanggal BETWEEN DATE_SUB(NOW(), INTERVAL 1 WEEK) AND NOW()";
        $label_periode = "7 Hari Terakhir";
        break;
    case 'bulan':
        $where_clause = "WHERE MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())";
        $label_periode = "Bulan Ini (" . date('F Y') . ")";
        break;
    default:
        $where_clause = ""; // Semua data
        $label_periode = "Semua Riwayat";
        break;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan | Bakul Scnd12</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .navbar-custom { background-color: #636B2F; }
        .btn-filter { background-color: #636B2F; color: white; }
        .btn-filter:hover { background-color: #4e541f; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php"><i class="fas fa-file-invoice me-2"></i>MANTAN STORE</a>
            <div class="ms-auto">
                <a href="../index.php" class="btn btn-outline-light btn-sm"><i class="fas fa-arrow-left"></i> Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h3 class="fw-bold text-secondary mb-0">Laporan Barang Keluar</h3>
                <p class="text-muted small">Periode: <strong><?= $label_periode; ?></strong></p>
            </div>
            <div class="d-flex gap-2">
                <a href="export_laporan.php?periode=<?= $periode; ?>" class="btn btn-success shadow-sm">
                    <i class="fas fa-file-excel me-1"></i> Export Excel
                </a>
                <button onclick="window.print()" class="btn btn-secondary shadow-sm">
                    <i class="fas fa-print me-1"></i> Print
                </button>
            </div>
        </div>

        <div class="card card-custom p-4">
            
            <form action="" method="GET" class="mb-4 p-3 bg-light rounded border">
                <div class="row align-items-end g-2">
                    <div class="col-md-3">
                        <label class="form-label fw-bold small">Pilih Periode Laporan:</label>
                        <select name="periode" class="form-select">
                            <option value="semua" <?= $periode == 'semua' ? 'selected' : '' ?>>Semua Data</option>
                            <option value="hari" <?= $periode == 'hari' ? 'selected' : '' ?>>Hari Ini</option>
                            <option value="minggu" <?= $periode == 'minggu' ? 'selected' : '' ?>>7 Hari Terakhir</option>
                            <option value="bulan" <?= $periode == 'bulan' ? 'selected' : '' ?>>Bulan Ini</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-filter w-100"><i class="fas fa-filter me-1"></i> Tampilkan</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle table-hover">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>Tanggal & Waktu</th>
                            <th>Nama Barang</th>
                            <th width="15%">Jumlah Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $total_item = 0;
                        
                        // Query Dinamis berdasarkan Filter
                        $query_sql = "SELECT k.*, b.nama_barang 
                                      FROM barang_keluar k 
                                      JOIN barang b ON k.id_barang = b.id 
                                      $where_clause 
                                      ORDER BY k.tanggal DESC";
                                      
                        $query = mysqli_query($conn, $query_sql);
                        
                        while($row = mysqli_fetch_assoc($query)){
                            $total_item += $row['jumlah'];
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><?= date('d M Y, H:i', strtotime($row['tanggal'])); ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($row['nama_barang']); ?></td>
                            <td class="text-center">
                                <span class="badge bg-danger rounded-pill px-3">- <?= $row['jumlah']; ?></span>
                            </td>
                        </tr>
                        <?php } ?>
                        
                        <?php if(mysqli_num_rows($query) > 0): ?>
                        <tr class="table-warning fw-bold">
                            <td colspan="3" class="text-end text-uppercase">Total Barang Keluar (<?= $label_periode; ?>)</td>
                            <td class="text-center fs-5"><?= $total_item; ?> Pcs</td>
                        </tr>
                        <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                <i class="fas fa-info-circle me-1"></i> Tidak ada data penjualan pada periode ini.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        @media print {
            .navbar, .btn, form { display: none !important; }
            body { background-color: white; }
            .card-custom { box-shadow: none; border: 1px solid #ccc; }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>