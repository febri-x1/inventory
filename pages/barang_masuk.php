<?php
session_start();
include '../config/koneksi.php';

// Cek Login
if (!isset($_SESSION['user'])) { 
    header('Location: ../login.php'); 
    exit(); 
}

// --- PROSES SIMPAN DATA ---
if (isset($_POST['simpan'])) {
    $id_barang = $_POST['id_barang']; 
    $jumlah = $_POST['jumlah'];
    $harga_beli = $_POST['harga_beli']; // Menangkap input harga
    $tanggal = $_POST['tanggal'];

    // --- VALIDASI TAMBAHAN: HARGA TIDAK BOLEH NEGATIF ---
    if ($harga_beli < 0) {
        echo "<script>alert('Gagal! Harga beli tidak boleh negatif.'); window.location='barang_masuk.php';</script>";
        exit();
    }
    if ($jumlah < 0) {
        echo"<script>alert(Gagal! Jumlah barang tidak boleh negatif'); window.location='barang_masuk.php'</script>";
    }
    // ----------------------------------------------------

    // 1. Masukkan data ke tabel barang_masuk (termasuk harga_beli)
    $insert = mysqli_query($conn, "INSERT INTO barang_masuk (id_barang, jumlah, harga_beli, tanggal) VALUES ('$id_barang', '$jumlah', '$harga_beli', '$tanggal')");

    // ... (kode selanjutnya sama) ...
    if ($insert) {
        // 2. Update stok di tabel barang
        $update_stok = mysqli_query($conn, "UPDATE barang SET stok = stok + '$jumlah' WHERE id = '$id_barang'");
        
        if ($update_stok) {
            echo "<script>alert('Data berhasil disimpan! Stok bertambah.'); window.location='barang_masuk.php';</script>";
        } else {
            echo "<script>alert('Gagal update stok!');</script>";
        }
    } else {
        echo "<script>alert('Gagal menyimpan data masuk: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Masuk | MANTAN STORE</title>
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
            <a class="navbar-brand fw-bold" href="../index.php"><i class="fas fa-box-open me-2"></i>MANTAN STORE</a>
            <div class="ms-auto">
                <a href="../index.php" class="btn btn-outline-light btn-sm"><i class="fas fa-arrow-left"></i> Kembali Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 mb-4">
                <div class="card card-custom p-4">
                    <h4 class="fw-bold mb-4 text-success"><i class="fas fa-arrow-circle-down me-2"></i>Input Barang Masuk</h4>
                    
                    <form action="" method="POST">
    <div class="mb-3">
        <label class="form-label fw-bold">Pilih Barang</label>
        <select name="id_barang" class="form-select" required>
            <option value="" selected disabled>-- Pilih Barang --</option>
            <?php
            $ambil_barang = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");
            while($b = mysqli_fetch_assoc($ambil_barang)){
                echo "<option value='{$b['id']}'>{$b['nama_barang']} (Stok: {$b['stok']})</option>";
            }
            ?>
        </select>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Jumlah Masuk</label>
            <input type="number" name="jumlah" class="form-control" placeholder="0" min="1" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Harga Beli (Satuan)</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" 
                       name="harga_beli" 
                       class="form-control" 
                       placeholder="0" 
                       min="0" 
                       oninput="this.value = !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null"
                       required>
            </div>
            <div class="form-text text-danger d-none" id="error-msg">Harga tidak boleh negatif!</div>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Tanggal</label>
        <input type="datetime-local" name="tanggal" id="inputTanggal" class="form-control" required>
    </div>

    <button type="submit" name="simpan" class="btn btn-success w-100 fw-bold">
        <i class="fas fa-save me-1"></i> Simpan Transaksi
    </button>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mengambil waktu sekarang dari komputer user
        var now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        
        // Format menjadi YYYY-MM-DDTHH:MM (sesuai format datetime-local)
        var localDateTime = now.toISOString().slice(0, 16);
        
        // Set nilai input
        document.getElementById('inputTanggal').value = localDateTime;
    });
</script>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card card-custom p-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Riwayat Barang Masuk</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-sm" style="font-size: 0.9rem;">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Harga Beli</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Menampilkan data termasuk harga_beli
                                $query = mysqli_query($conn, "SELECT m.*, b.nama_barang 
                                                              FROM barang_masuk m 
                                                              JOIN barang b ON m.id_barang = b.id 
                                                              ORDER BY m.tanggal DESC LIMIT 10");
                                while($row = mysqli_fetch_assoc($query)){
                                    $total_harga = $row['jumlah'] * $row['harga_beli'];
                                ?>
                                <tr>
                                    <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($row['nama_barang']); ?></td>
                                    <td class="text-center text-success fw-bold">+ <?= $row['jumlah']; ?></td>
                                    <td class="text-end">Rp <?= number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                                    <td class="text-end fw-bold">Rp <?= number_format($total_harga, 0, ',', '.'); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <?php if(mysqli_num_rows($query) == 0) echo "<p class='text-center text-muted small'>Belum ada data barang masuk.</p>"; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>