<?php
session_start();
include '../config/koneksi.php';

// Cek Login
if (!isset($_SESSION['user'])) { 
    header('Location: ../login.php'); 
    exit(); 
}

if (isset($_POST['simpan'])) {
    $nama_barang = $_POST['nama_barang'];
    $stok = $_POST['stok'];

    // --- VALIDASI TAMBAHAN: HANYA HURUF DAN SPASI ---
    if (!preg_match("/^[a-zA-Z\s]+$/", $nama_barang)) {
        echo "<script>alert('Gagal! Nama barang hanya boleh berisi huruf dan spasi.'); window.location='barang.php';</script>";
        exit();
    }
    // -----------------------------------------------

    // Query INSERT hanya untuk kolom yang tersedia di database Anda: nama_barang & stok
    $query_insert = mysqli_query($conn, "INSERT INTO barang (nama_barang, stok) VALUES ('$nama_barang', '$stok')");

    if ($query_insert) {
        echo "<script>alert('Barang berhasil ditambahkan!'); window.location='barang.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah barang: " . mysqli_error($conn) . "');</script>";
    } if ($query_insert) 
        {
        echo "<script>alert('Barang berhasil ditambahkan!'); window.location='barang.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah barang: " . mysqli_error($conn) . "');</script>";
    }
}


// --- PROSES HAPUS BARANG ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // Cek apakah barang sedang dipakai di tabel barang_masuk (opsional, untuk keamanan data)
    $cek_relasi = mysqli_query($conn, "SELECT * FROM barang_masuk WHERE id_barang = '$id'");
    if(mysqli_num_rows($cek_relasi) > 0){
        echo "<script>alert('Barang tidak bisa dihapus karena sudah ada riwayat transaksi barang masuk!'); window.location='barang.php';</script>";
    } else {
        $query_delete = mysqli_query($conn, "DELETE FROM barang WHERE id = '$id'");
        if ($query_delete) {
            echo "<script>alert('Barang berhasil dihapus!'); window.location='barang.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Stok Barang | MANTAN STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .navbar-custom { background-color: #636B2F; }
        .btn-primary-custom { background-color: #636B2F; border-color: #636B2F; }
        .btn-primary-custom:hover { background-color: #4e541f; }
        /* Style agar kolom aksi tidak terlalu lebar */
        .aksi-col { width: 150px; }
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-secondary"><i class="fas fa-boxes me-2"></i>Stok Barang</h3>
            <button class="btn btn-primary-custom text-white shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus-circle me-1"></i> Tambah Barang Baru
            </button>
        </div>

        <div class="card card-custom p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-bordered">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Barang</th>
                            <th width="20%">Stok Saat Ini</th>
                            <th class="aksi-col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        // Mengambil data dari tabel 'barang' untuk ditampilkan
                        $query = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
                        
                        while($row = mysqli_fetch_assoc($query)){
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($row['nama_barang']); ?></td>
                            <td class="text-center">
                                <?php if($row['stok'] == 0): ?>
                                    <span class="badge bg-secondary rounded-pill px-3">Habis</span>
                                <?php elseif($row['stok'] < 5): ?>
                                    <span class="badge bg-danger rounded-pill px-3"><?= $row['stok']; ?> Pcs</span>
                                <?php else: ?>
                                    <span class="badge bg-success rounded-pill px-3"><?= $row['stok']; ?> Pcs</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="barang.php?hapus=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                        
                        <?php if(mysqli_num_rows($query) == 0): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data barang. Silakan tambah barang baru agar muncul di menu Barang Masuk.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Input Data Barang Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
    <label class="form-label">Nama Barang</label>
    <input type="text" 
           name="nama_barang" 
           class="form-control" 
           placeholder="Contoh: Jaket Hoodie" 
           required
           pattern="[A-Za-z\s]+" 
           title="Hanya boleh diisi huruf dan spasi"
           oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')">
    <div class="form-text text-muted">Nama ini akan muncul di menu Barang Masuk.</div>
</div>
                        
                        <div class="mb-3">
                            <label class="form-label">Stok Awal</label>
                            <input type="number" name="stok" class="form-control" placeholder="0" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan" class="btn btn-primary-custom text-white">Simpan Barang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>