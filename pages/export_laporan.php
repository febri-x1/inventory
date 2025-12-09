<?php
// Include Koneksi
include '../config/koneksi.php';

// Menangkap Filter dari URL
$periode = isset($_GET['periode']) ? $_GET['periode'] : 'semua';
$where_clause = "";
$filename_part = "Semua_Data";

// Logika Filter yang SAMA PERSIS dengan halaman tampilan
switch ($periode) {
    case 'hari':
        $where_clause = "WHERE DATE(tanggal) = CURDATE()";
        $filename_part = "Harian_" . date('Y-m-d');
        break;
    case 'minggu':
        $where_clause = "WHERE tanggal BETWEEN DATE_SUB(NOW(), INTERVAL 1 WEEK) AND NOW()";
        $filename_part = "Mingguan";
        break;
    case 'bulan':
        $where_clause = "WHERE MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())";
        $filename_part = "Bulanan_" . date('F_Y');
        break;
    default:
        $where_clause = "";
        $filename_part = "Semua_Riwayat";
        break;
}

// Header agar browser membaca file ini sebagai Excel (.xls)
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Barang_Keluar_$filename_part.xls");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Export Laporan</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; }
        th { background-color: #D4DE95; }
    </style>
</head>
<body>
    <center>
        <h2>LAPORAN BARANG KELUAR - MANTAN STORE</h2>
        <p>Periode: <?= strtoupper($filename_part); ?></p>
    </center>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Transaksi</th>
                <th>Nama Barang</th>
                <th>Jumlah Keluar</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query Database
            $no = 1;
            $total = 0;
            $query = mysqli_query($conn, "SELECT k.*, b.nama_barang 
                                          FROM barang_keluar k 
                                          JOIN barang b ON k.id_barang = b.id 
                                          $where_clause 
                                          ORDER BY k.tanggal DESC");
            
            while($row = mysqli_fetch_assoc($query)){
                $total += $row['jumlah'];
            ?>
            <tr>
                <td style="text-align:center;"><?= $no++; ?></td>
                <td><?= $row['tanggal']; ?></td>
                <td><?= $row['nama_barang']; ?></td>
                <td style="text-align:center;"><?= $row['jumlah']; ?></td>
            </tr>
            <?php } ?>
            
            <tr>
                <td colspan="3" style="text-align:right; font-weight:bold;">TOTAL TERJUAL</td>
                <td style="text-align:center; font-weight:bold; background-color: #f0f0f0;"><?= $total; ?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>