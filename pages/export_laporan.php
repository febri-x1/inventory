<?php
include '../config/koneksi.php';

$from = isset($_GET['from']) ? $_GET['from'] : '';
$to = isset($_GET['to']) ? $_GET['to'] : '';

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=laporan_keuangan_{$from}_sampai_{$to}.csv");
header("Pragma: no-cache");
header("Expires: 0");

$output = fopen("php://output", "w");

// Header kolom CSV
fputcsv($output, ['Laporan Keuangan']);
fputcsv($output, ['Periode', "$from s/d $to"]);
fputcsv($output, []);

// Inisialisasi total
$total_modal = 0;
$total_penjualan = 0;

// Query data sesuai tanggal
if ($from && $to) {
    $where = "WHERE tanggal BETWEEN '$from 00:00:00' AND '$to 23:59:59'";

    // Total modal
    $pembelian = mysqli_query($conn, "SELECT jumlah, harga_beli FROM barang_masuk $where");
    while ($p = mysqli_fetch_assoc($pembelian)) {
        $total_modal += $p['jumlah'] * $p['harga_beli'];
    }

    // Total penjualan
    $penjualan = mysqli_query($conn, "SELECT jumlah, harga_jual FROM barang_keluar $where");
    while ($k = mysqli_fetch_assoc($penjualan)) {
        $total_penjualan += $k['jumlah'] * $k['harga_jual'];
    }

    $keuntungan = $total_penjualan - $total_modal;

    fputcsv($output, ['Total Modal Pembelian', $total_modal]);
    fputcsv($output, ['Total Penjualan', $total_penjualan]);
    fputcsv($output, [($keuntungan >= 0 ? 'Laba' : 'Rugi'), abs($keuntungan)]);
} else {
    fputcsv($output, ['Data tidak ditemukan untuk periode ini.']);
}

fclose($output);
exit;