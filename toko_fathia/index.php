<?php
$page_title = "Dashboard - Beauty Glow Skincare";
require_once 'config/database.php';
require_once 'includes/header.php';

// Hitung Total Barang
$result_barang = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang");
$total_barang = mysqli_fetch_assoc($result_barang)['total'];

// Hitung Total Pembeli
$result_pembeli = mysqli_query($conn, "SELECT COUNT(*) as total FROM pembeli");
$total_pembeli = mysqli_fetch_assoc($result_pembeli)['total'];

// Hitung Total Transaksi
$result_transaksi = mysqli_query($conn, "SELECT COUNT(*) as total, SUM(total_harga) as pendapatan FROM transaksi");
$data_transaksi = mysqli_fetch_assoc($result_transaksi);
$total_transaksi = $data_transaksi['total'];
$total_pendapatan = $data_transaksi['pendapatan'] ?? 0;

// Barang Terlaris
$query_terlaris = "SELECT b.*, SUM(t.jumlah) as total_terjual 
                   FROM barang b 
                   LEFT JOIN transaksi t ON b.id_barang = t.id_barang 
                   GROUP BY b.id_barang 
                   ORDER BY total_terjual DESC 
                   LIMIT 1";
$result_terlaris = mysqli_query($conn, $query_terlaris);
$barang_terlaris = mysqli_fetch_assoc($result_terlaris);

// Transaksi Terbaru
$query_transaksi_terbaru = "SELECT t.*, p.nama_pembeli, b.nama_barang 
                            FROM transaksi t
                            JOIN pembeli p ON t.id_pembeli = p.id_pembeli
                            JOIN barang b ON t.id_barang = b.id_barang
                            ORDER BY t.created_at DESC
                            LIMIT 5";
$result_transaksi_terbaru = mysqli_query($conn, $query_transaksi_terbaru);

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>

<div class="fade-in">
    <div class="mb-4">
        <h2>Dashboard</h2>
        <p class="text-muted">Ringkasan data penjualan produk skincare</p>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Produk</p>
                        <h3 class="mb-1"><?php echo $total_barang; ?></h3>
                        <small class="text-muted">Jenis produk skincare</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Pelanggan</p>
                        <h3 class="mb-1"><?php echo $total_pembeli; ?></h3>
                        <small class="text-muted">Pelanggan terdaftar</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Transaksi</p>
                        <h3 class="mb-1"><?php echo $total_transaksi; ?></h3>
                        <small class="text-muted">Transaksi tercatat</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Pendapatan</p>
                        <h3 class="mb-1"><?php echo formatRupiah($total_pendapatan); ?></h3>
                        <small class="text-muted">Total penjualan</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barang Terlaris & Transaksi Terbaru -->
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card card-pink">
                <div class="card-header-pink">
                    <h5 class="mb-0">Produk Terlaris</h5>
                </div>
                <div class="card-body">
                    <?php if ($barang_terlaris): ?>
                        <div class="p-3 bg-light rounded">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><?php echo $barang_terlaris['nama_barang']; ?></h6>
                                    <small class="text-muted">
                                        Terjual: <?php echo $barang_terlaris['total_terjual'] ?? 0; ?> unit
                                    </small>
                                </div>
                                <div class="text-end">
                                    <p class="mb-0 fw-bold"><?php echo formatRupiah($barang_terlaris['harga']); ?></p>
                                    <small class="text-muted">Stok: <?php echo $barang_terlaris['stok']; ?></small>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">Belum ada transaksi</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-pink">
                <div class="card-header-pink">
                    <h5 class="mb-0">Transaksi Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="space-y-2">
                        <?php while ($row = mysqli_fetch_assoc($result_transaksi_terbaru)): ?>
                            <div class="p-3 bg-light rounded mb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="mb-0 fw-bold small"><?php echo $row['nama_pembeli']; ?></p>
                                        <small class="text-muted">
                                            <?php echo $row['nama_barang']; ?> × <?php echo $row['jumlah']; ?>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <p class="mb-0 fw-bold small"><?php echo formatRupiah($row['total_harga']); ?></p>
                                        <small class="text-muted"><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
