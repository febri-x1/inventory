<?php
session_start();
include '../config/koneksi.php';

// Cek Login
if (!isset($_SESSION['user'])) { 
    header('Location: ../login.php'); 
    exit(); 
}

// --- PROSES SIMPAN BARANG KELUAR ---
if (isset($_POST['keluar'])) {
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];
    $harga_jual = $_POST['harga_jual'];
    $tanggal = $_POST['tanggal'];
    // Menangkap input penerima, jika kosong diisi tanda strip (-)
    $penerima = !empty($_POST['penerima']) ? $_POST['penerima'] : '-';

    // 1. Cek stok saat ini
    $cek_stok = mysqli_query($conn, "SELECT stok FROM barang WHERE id = '$id_barang'");
    $data_stok = mysqli_fetch_assoc($cek_stok);
    $stok_saat_ini = $data_stok['stok'];

    if ($stok_saat_ini >= $jumlah) {
        // 2. Simpan ke database (termasuk penerima)
        $insert = mysqli_query($conn, "INSERT INTO barang_keluar (id_barang, jumlah, harga_jual, tanggal, penerima) VALUES ('$id_barang', '$jumlah', '$harga_jual', '$tanggal', '$penerima')");
        
        if ($insert) {
            // 3. Kurangi stok
            $kurang_stok = mysqli_query($conn, "UPDATE barang SET stok = stok - '$jumlah' WHERE id = '$id_barang'");
            echo "<script>alert('Transaksi berhasil disimpan!'); window.location='barang_keluar.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data!');</script>";
        }
    } else {
        echo "<script>alert('Stok tidak cukup! Sisa stok hanya: $stok_saat_ini');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Keluar | Bakul Scnd12</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .navbar-custom { background-color: #636B2F; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php"><i class="fas fa-box-open me-2"></i>BAKUL SCND12</a>
            <div class="ms-auto">
                <a href="../index.php" class="btn btn-outline-light btn-sm"><i class="fas fa-arrow-left"></i> Kembali Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-md-5 mb-4">
                <div class="card card-custom p-4">
                    <h4 class="fw-bold mb-4 text-danger"><i class="fas fa-arrow-circle-up me-2"></i>Input Penjualan</h4>
                    
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Barang</label>
                            <select name="id_barang" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Barang --</option>
                                <?php
                                $ambil = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");
                                while($b = mysqli_fetch_assoc($ambil)){
                                    echo "<option value='{$b['id']}'>{$b['nama_barang']} (Sisa Stok: {$b['stok']})</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jumlah Keluar</label>
                                <input type="number" name="jumlah" class="form-control" placeholder="0" min="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Harga Jual</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga_jual" class="form-control" placeholder="0" min="0" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Keluar</label>
                            <input type="datetime-local" name="tanggal" class="form-control" value="<?= date('Y-m-d\TH:i'); ?>" required>
                        </div>

                        <div class="mb-3">
                           <label class="form-label fw-bold small">Penerima / Keterangan</label>
                           <input type="text" name="penerima" class="form-control" placeholder="Contoh: Nama Pembeli / Note">
                        </div>

                        <button type="submit" name="keluar" class="btn btn-danger w-100 fw-bold">
                            <i class="fas fa-cash-register me-1"></i> Simpan Transaksi
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card card-custom p-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Riwayat Barang Keluar</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-sm" style="font-size: 0.85rem;">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Barang</th>
                                    <th>Penerima/Ket</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Query mengambil semua kolom termasuk penerima
                                $query = mysqli_query($conn, "SELECT k.*, b.nama_barang 
                                                              FROM barang_keluar k 
                                                              JOIN barang b ON k.id_barang = b.id 
                                                              ORDER BY k.tanggal DESC LIMIT 10");
                                while($row = mysqli_fetch_assoc($query)){
                                    $total_harga = $row['jumlah'] * $row['harga_jual'];
                                ?>
                                <tr>
                                    <td class="text-center"><?= date('d/m/y H:i', strtotime($row['tanggal'])); ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($row['nama_barang']); ?></td>
                                    <td><?= htmlspecialchars($row['penerima']); ?></td>
                                    <td class="text-center text-danger fw-bold"><?= $row['jumlah']; ?></td>
                                    <td class="text-end fw-bold">Rp <?= number_format($total_harga, 0, ',', '.'); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <?php if(mysqli_num_rows($query) == 0) echo "<p class='text-center text-muted small'>Belum ada transaksi.</p>"; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>