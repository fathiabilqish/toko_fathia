<?php
$page_title = "Produk Skincare - Beauty Glow Skincare";
require_once 'config/database.php';
require_once 'config/functions.php';
require_once 'includes/header.php';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action == 'add' || $action == 'edit') {
            $nama_barang = strtoupper(mysqli_real_escape_string($conn, $_POST['nama_barang']));
            $harga = floatval($_POST['harga']);
            $stok = intval($_POST['stok']);
            
            // Validasi
            if ($stok < 0) {
                echo "<div class='alert alert-danger'>Stok tidak boleh negatif!</div>";
            } else {
                if ($action == 'add') {
                    $id_barang = generateBarangId($conn);
                    $query = "INSERT INTO barang (id_barang, nama_barang, harga, stok) VALUES ('$id_barang', '$nama_barang', $harga, $stok)";
                    if (mysqli_query($conn, $query)) {
                        echo "<div class='alert alert-success'>Produk berhasil ditambahkan dengan ID: $id_barang</div>";
                    }
                } else {
                    $id = mysqli_real_escape_string($conn, $_POST['id_barang']);
                    $query = "UPDATE barang SET nama_barang='$nama_barang', harga=$harga, stok=$stok WHERE id_barang='$id'";
                    if (mysqli_query($conn, $query)) {
                        echo "<div class='alert alert-success'>Produk berhasil diupdate!</div>";
                    }
                }
            }
        } elseif ($action == 'delete') {
            $id = mysqli_real_escape_string($conn, $_POST['id_barang']);
            $query = "DELETE FROM barang WHERE id_barang='$id'";
            if (mysqli_query($conn, $query)) {
                echo "<div class='alert alert-success'>Produk berhasil dihapus!</div>";
            } else {
                echo "<div class='alert alert-danger'>Gagal menghapus! Produk masih terkait dengan transaksi.</div>";
            }
        }
    }
}

// Get All Barang
$result = mysqli_query($conn, "SELECT * FROM barang ORDER BY id_barang DESC");

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Produk Skincare</h2>
            <p class="text-muted mb-0">Kelola data produk skincare</p>
        </div>
        <button class="btn btn-pink" data-bs-toggle="modal" data-bs-target="#modalBarang" onclick="resetForm()">
            <i class="fas fa-plus me-2"></i> Tambah Produk
        </button>
    </div>

    <div class="card card-pink">
        <div class="card-header-pink">
            <h5 class="mb-0">Daftar Produk Skincare</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-pink table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['id_barang']; ?></td>
                            <td><?php echo $row['nama_barang']; ?></td>
                            <td><?php echo formatRupiah($row['harga']); ?></td>
                            <td>
                                <span class="badge <?php echo $row['stok'] < 10 ? 'badge-danger' : 'badge-success'; ?>">
                                    <?php echo $row['stok']; ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-pink" onclick="editBarang(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_barang" value="<?php echo $row['id_barang']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalBarang" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formBarang">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="add">
                    <input type="hidden" name="id_barang" id="id_barang">
                    
                    <div class="mb-3">
                        <label for="nama_barang" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_barang" name="nama_barang" required>
                        <small class="text-muted">Akan disimpan dalam HURUF KAPITAL</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="harga" name="harga" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" id="stok" name="stok" min="0" required>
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
    document.getElementById('formBarang').reset();
    document.getElementById('action').value = 'add';
    document.getElementById('modalTitle').textContent = 'Tambah Produk Baru';
}

function editBarang(data) {
    document.getElementById('action').value = 'edit';
    document.getElementById('id_barang').value = data.id_barang;
    document.getElementById('nama_barang').value = data.nama_barang;
    document.getElementById('harga').value = data.harga;
    document.getElementById('stok').value = data.stok;
    document.getElementById('modalTitle').textContent = 'Edit Produk';
    
    var modal = new bootstrap.Modal(document.getElementById('modalBarang'));
    modal.show();
}
</script>

<?php require_once 'includes/footer.php'; ?>
