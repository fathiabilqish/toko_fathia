<?php
$page_title = "Transaksi - Beauty Glow Skincare";
require_once 'config/database.php';
require_once 'config/functions.php';
require_once 'includes/header.php';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action == 'add' || $action == 'edit') {
            $id_pembeli = mysqli_real_escape_string($conn, $_POST['id_pembeli']);
            $id_barang = mysqli_real_escape_string($conn, $_POST['id_barang']);
            $jumlah = intval($_POST['jumlah']);
            $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
            
            // Get harga barang
            $result_barang = mysqli_query($conn, "SELECT harga, stok FROM barang WHERE id_barang = '$id_barang'");
            $barang = mysqli_fetch_assoc($result_barang);
            $total_harga = $barang['harga'] * $jumlah;
            
            // Validasi stok
            $stok_tersedia = $barang['stok'];
            
            if ($action == 'edit') {
                // Jika edit, kembalikan stok transaksi lama
                $id_transaksi = mysqli_real_escape_string($conn, $_POST['id_transaksi']);
                $result_old = mysqli_query($conn, "SELECT id_barang, jumlah FROM transaksi WHERE id_transaksi = '$id_transaksi'");
                $old_trans = mysqli_fetch_assoc($result_old);
                
                if ($old_trans['id_barang'] == $id_barang) {
                    $stok_tersedia += $old_trans['jumlah'];
                }
            }
            
            if ($jumlah > $stok_tersedia) {
                echo "<div class='alert alert-danger'>Stok tidak mencukupi! Stok tersedia: $stok_tersedia</div>";
            } else {
                if ($action == 'add') {
                    // Insert transaksi
                    $id_transaksi = generateTransaksiId($conn, $tanggal);
                    $query = "INSERT INTO transaksi (id_transaksi, id_pembeli, id_barang, jumlah, total_harga, tanggal) 
                              VALUES ('$id_transaksi', '$id_pembeli', '$id_barang', $jumlah, $total_harga, '$tanggal')";
                    if (mysqli_query($conn, $query)) {
                        // Update stok barang
                        mysqli_query($conn, "UPDATE barang SET stok = stok - $jumlah WHERE id_barang = '$id_barang'");
                        echo "<div class='alert alert-success'>Transaksi berhasil ditambahkan dengan ID: $id_transaksi</div>";
                    }
                } else {
                    // Kembalikan stok lama
                    if (isset($old_trans)) {
                        $old_id_barang = mysqli_real_escape_string($conn, $old_trans['id_barang']);
                        mysqli_query($conn, "UPDATE barang SET stok = stok + {$old_trans['jumlah']} WHERE id_barang = '$old_id_barang'");
                    }
                    
                    // Update transaksi
                    $query = "UPDATE transaksi SET id_pembeli='$id_pembeli', id_barang='$id_barang', 
                              jumlah=$jumlah, total_harga=$total_harga, tanggal='$tanggal' 
                              WHERE id_transaksi='$id_transaksi'";
                    if (mysqli_query($conn, $query)) {
                        // Kurangi stok baru
                        mysqli_query($conn, "UPDATE barang SET stok = stok - $jumlah WHERE id_barang = '$id_barang'");
                        echo "<div class='alert alert-success'>Transaksi berhasil diupdate!</div>";
                    }
                }
            }
        } elseif ($action == 'delete') {
            $id = mysqli_real_escape_string($conn, $_POST['id_transaksi']);
            
            // Get data transaksi untuk kembalikan stok
            $result = mysqli_query($conn, "SELECT id_barang, jumlah FROM transaksi WHERE id_transaksi = '$id'");
            $trans = mysqli_fetch_assoc($result);
            
            // Delete transaksi
            $query = "DELETE FROM transaksi WHERE id_transaksi='$id'";
            if (mysqli_query($conn, $query)) {
                // Kembalikan stok
                $trans_id_barang = mysqli_real_escape_string($conn, $trans['id_barang']);
                mysqli_query($conn, "UPDATE barang SET stok = stok + {$trans['jumlah']} WHERE id_barang = '$trans_id_barang'");
                echo "<div class='alert alert-success'>Transaksi berhasil dihapus dan stok dikembalikan!</div>";
            }
        }
    }
}

// Filter by date
$filter_date = isset($_GET['filter_date']) ? mysqli_real_escape_string($conn, $_GET['filter_date']) : '';
$query = "SELECT t.*, p.nama_pembeli, b.nama_barang 
          FROM transaksi t
          JOIN pembeli p ON t.id_pembeli = p.id_pembeli
          JOIN barang b ON t.id_barang = b.id_barang";
if ($filter_date) {
    $query .= " WHERE t.tanggal = '$filter_date'";
}
$query .= " ORDER BY t.created_at DESC";
$result = mysqli_query($conn, $query);

// Get pembeli dan barang untuk dropdown
$pembeli_list = mysqli_query($conn, "SELECT * FROM pembeli ORDER BY nama_pembeli");
$barang_list = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang");

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Data Transaksi</h2>
            <p class="text-muted mb-0">Kelola transaksi penjualan</p>
        </div>
        <button class="btn btn-pink" data-bs-toggle="modal" data-bs-target="#modalTransaksi" onclick="resetForm()">
            <i class="fas fa-plus me-2"></i> Tambah Transaksi
        </button>
    </div>

    <div class="card card-pink">
        <div class="card-header-pink">
            <h5 class="mb-3">Daftar Transaksi</h5>
            <form method="GET" class="d-flex gap-2">
                <input type="date" name="filter_date" class="form-control" value="<?php echo htmlspecialchars($filter_date); ?>">
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <?php if ($filter_date): ?>
                    <a href="transaksi.php" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-pink table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $count = 0;
                        while ($row = mysqli_fetch_assoc($result)): 
                            $count++;
                        ?>
                        <tr>
                            <td><?php echo $row['id_transaksi']; ?></td>
                            <td><?php echo $row['nama_pembeli']; ?></td>
                            <td><?php echo $row['nama_barang']; ?></td>
                            <td><?php echo $row['jumlah']; ?></td>
                            <td><?php echo formatRupiah($row['total_harga']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-pink" onclick="editTransaksi(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus? Stok akan dikembalikan.')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_transaksi" value="<?php echo $row['id_transaksi']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($count == 0): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada transaksi ditemukan</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalTransaksi" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Transaksi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formTransaksi">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="add">
                    <input type="hidden" name="id_transaksi" id="id_transaksi">
                    
                    <div class="mb-3">
                        <label for="id_pembeli" class="form-label">Pelanggan</label>
                        <select class="form-select" id="id_pembeli" name="id_pembeli" required>
                            <option value="">Pilih Pelanggan</option>
                            <?php while ($p = mysqli_fetch_assoc($pembeli_list)): ?>
                                <option value="<?php echo $p['id_pembeli']; ?>"><?php echo $p['nama_pembeli']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="id_barang" class="form-label">Produk Skincare</label>
                        <select class="form-select" id="id_barang" name="id_barang" required>
                            <option value="">Pilih Produk</option>
                            <?php while ($b = mysqli_fetch_assoc($barang_list)): ?>
                                <option value="<?php echo $b['id_barang']; ?>" 
                                        data-harga="<?php echo $b['harga']; ?>"
                                        data-stok="<?php echo $b['stok']; ?>">
                                    <?php echo $b['nama_barang']; ?> - Stok: <?php echo $b['stok']; ?> - <?php echo formatRupiah($b['harga']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" required>
                        <small class="text-muted" id="stok_info"></small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="p-3 bg-light rounded" id="total_preview" style="display:none;">
                        <p class="mb-1 small text-muted">Total Harga:</p>
                        <h4 class="mb-0 text-pink" id="total_harga_preview">Rp 0</h4>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pink">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('formTransaksi').reset();
    document.getElementById('action').value = 'add';
    document.getElementById('modalTitle').textContent = 'Tambah Transaksi Baru';
    document.getElementById('tanggal').value = '<?php echo date('Y-m-d'); ?>';
    document.getElementById('total_preview').style.display = 'none';
}

function editTransaksi(data) {
    document.getElementById('action').value = 'edit';
    document.getElementById('id_transaksi').value = data.id_transaksi;
    document.getElementById('id_pembeli').value = data.id_pembeli;
    document.getElementById('id_barang').value = data.id_barang;
    document.getElementById('jumlah').value = data.jumlah;
    document.getElementById('tanggal').value = data.tanggal;
    document.getElementById('modalTitle').textContent = 'Edit Transaksi';
    
    calculateTotal();
    
    var modal = new bootstrap.Modal(document.getElementById('modalTransaksi'));
    modal.show();
}

function calculateTotal() {
    const select = document.getElementById('id_barang');
    const option = select.options[select.selectedIndex];
    const harga = parseInt(option.getAttribute('data-harga')) || 0;
    const stok = parseInt(option.getAttribute('data-stok')) || 0;
    const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
    
    if (harga > 0 && jumlah > 0) {
        const total = harga * jumlah;
        document.getElementById('total_harga_preview').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('total_preview').style.display = 'block';
    }
    
    if (stok > 0) {
        document.getElementById('stok_info').textContent = 'Stok tersedia: ' + stok;
    }
}

document.getElementById('id_barang').addEventListener('change', calculateTotal);
document.getElementById('jumlah').addEventListener('input', calculateTotal);
</script>

<?php require_once 'includes/footer.php'; ?>
