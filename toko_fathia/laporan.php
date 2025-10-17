<?php
$page_title = "Laporan Penjualan - Beauty Glow Skincare";
require_once 'config/database.php';
require_once 'includes/header.php';

// Filter by date range
$start_date = isset($_GET['start_date']) ? mysqli_real_escape_string($conn, $_GET['start_date']) : '';
$end_date = isset($_GET['end_date']) ? mysqli_real_escape_string($conn, $_GET['end_date']) : '';

$where = "";
if ($start_date && $end_date) {
    $where = " WHERE t.tanggal BETWEEN '$start_date' AND '$end_date'";
} elseif ($start_date) {
    $where = " WHERE t.tanggal >= '$start_date'";
} elseif ($end_date) {
    $where = " WHERE t.tanggal <= '$end_date'";
}

// Total Transaksi & Pendapatan
$query_summary = "SELECT COUNT(*) as total_transaksi, SUM(total_harga) as total_pendapatan FROM transaksi t" . $where;
$result_summary = mysqli_query($conn, $query_summary);
$summary = mysqli_fetch_assoc($result_summary);

// Top 5 Barang Terlaris
$query_terlaris = "SELECT b.nama_barang, SUM(t.jumlah) as total_terjual, SUM(t.total_harga) as total_pendapatan
                   FROM transaksi t
                   JOIN barang b ON t.id_barang = b.id_barang
                   $where
                   GROUP BY t.id_barang
                   ORDER BY total_terjual DESC
                   LIMIT 5";
$result_terlaris = mysqli_query($conn, $query_terlaris);

// Detail Transaksi
$query_transaksi = "SELECT t.*, p.nama_pembeli, b.nama_barang
                    FROM transaksi t
                    JOIN pembeli p ON t.id_pembeli = p.id_pembeli
                    JOIN barang b ON t.id_barang = b.id_barang
                    $where
                    ORDER BY t.tanggal DESC, t.created_at DESC";
$result_transaksi = mysqli_query($conn, $query_transaksi);

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>

<div class="fade-in">
    <div class="mb-4">
        <h2>Laporan Penjualan</h2>
        <p class="text-muted mb-0">Lihat dan cetak laporan penjualan skincare</p>
    </div>

    <!-- Filter Card -->
    <div class="card card-pink mb-4 no-print">
        <div class="card-header-pink d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Filter Laporan</h5>
            <div class="btn-group">
                <button onclick="window.print()" class="btn btn-sm btn-pink">
                    <i class="fas fa-print me-1"></i> Cetak
                </button>
                <button onclick="exportToCSV('tableTransaksi', 'laporan-transaksi.csv')" class="btn btn-sm btn-outline-pink">
                    <i class="fas fa-download me-1"></i> Export CSV
                </button>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo htmlspecialchars($start_date); ?>">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo htmlspecialchars($end_date); ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-pink w-100">Filter</button>
                </div>
                <?php if ($start_date || $end_date): ?>
                <div class="col-12">
                    <a href="laporan.php" class="btn btn-secondary">Reset Filter</a>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Summary -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card card-pink-gradient">
                <div class="card-header-pink">
                    <h5 class="mb-0">Ringkasan</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-white rounded mb-3">
                        <span class="text-muted">Total Transaksi:</span>
                        <h3 class="mb-0 text-pink"><?php echo $summary['total_transaksi']; ?></h3>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-3 bg-white rounded">
                        <span class="text-muted">Total Pendapatan:</span>
                        <h3 class="mb-0 text-pink"><?php echo formatRupiah($summary['total_pendapatan'] ?? 0); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-pink">
                <div class="card-header-pink">
                    <h5 class="mb-0">Top 5 Produk Terlaris</h5>
                </div>
                <div class="card-body">
                    <?php 
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result_terlaris)): 
                    ?>
                    <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge badge-pink rounded-circle" style="width:30px;height:30px;display:flex;align-items:center;justify-content:center;">
                                <?php echo $no++; ?>
                            </span>
                            <div>
                                <p class="mb-0 small"><?php echo $row['nama_barang']; ?></p>
                                <small class="text-muted"><?php echo $row['total_terjual']; ?> unit terjual</small>
                            </div>
                        </div>
                        <p class="mb-0 small fw-bold"><?php echo formatRupiah($row['total_pendapatan']); ?></p>
                    </div>
                    <?php endwhile; ?>
                    <?php if (mysqli_num_rows($result_terlaris) == 0): ?>
                        <p class="text-center text-muted mb-0">Belum ada data</p>
                    <?php 
                    mysqli_data_seek($result_terlaris, 0); // Reset pointer
                    endif; 
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Transaksi -->
    <div class="card card-pink">
        <div class="card-header-pink">
            <h5 class="mb-0">Detail Transaksi</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-pink table-hover" id="tableTransaksi">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th class="text-end">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $count = 0;
                        while ($row = mysqli_fetch_assoc($result_transaksi)): 
                            $count++;
                        ?>
                        <tr>
                            <td><?php echo $row['id_transaksi']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                            <td><?php echo $row['nama_pembeli']; ?></td>
                            <td><?php echo $row['nama_barang']; ?></td>
                            <td><?php echo $row['jumlah']; ?></td>
                            <td class="text-end"><?php echo formatRupiah($row['total_harga']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($count == 0): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada transaksi dalam periode ini</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
