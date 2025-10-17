<?php
$page_title = "Data Pelanggan - Beauty Glow Skincare";
require_once 'config/database.php';
require_once 'config/functions.php';
require_once 'includes/header.php';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action == 'add' || $action == 'edit') {
            $nama_pembeli = mysqli_real_escape_string($conn, $_POST['nama_pembeli']);
            $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
            
            if ($action == 'add') {
                $id_pembeli = generatePembeliId($conn);
                $query = "INSERT INTO pembeli (id_pembeli, nama_pembeli, alamat) VALUES ('$id_pembeli', '$nama_pembeli', '$alamat')";
                if (mysqli_query($conn, $query)) {
                    echo "<div class='alert alert-success'>Pelanggan berhasil ditambahkan dengan ID: $id_pembeli</div>";
                }
            } else {
                $id = mysqli_real_escape_string($conn, $_POST['id_pembeli']);
                $query = "UPDATE pembeli SET nama_pembeli='$nama_pembeli', alamat='$alamat' WHERE id_pembeli='$id'";
                if (mysqli_query($conn, $query)) {
                    echo "<div class='alert alert-success'>Pelanggan berhasil diupdate!</div>";
                }
            }
        } elseif ($action == 'delete') {
            $id = mysqli_real_escape_string($conn, $_POST['id_pembeli']);
            $query = "DELETE FROM pembeli WHERE id_pembeli='$id'";
            if (mysqli_query($conn, $query)) {
                echo "<div class='alert alert-success'>Pelanggan berhasil dihapus!</div>";
            } else {
                echo "<div class='alert alert-danger'>Gagal menghapus! Pelanggan masih terkait dengan transaksi.</div>";
            }
        }
    }
}

// Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$query = "SELECT * FROM pembeli";
if ($search) {
    $query .= " WHERE nama_pembeli LIKE '%$search%'";
}
$query .= " ORDER BY id_pembeli DESC";
$result = mysqli_query($conn, $query);
?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Data Pelanggan</h2>
            <p class="text-muted mb-0">Kelola data pelanggan skincare</p>
        </div>
        <button class="btn btn-pink" data-bs-toggle="modal" data-bs-target="#modalPembeli" onclick="resetForm()">
            <i class="fas fa-plus me-2"></i> Tambah Pelanggan
        </button>
    </div>

    <div class="card card-pink">
        <div class="card-header-pink">
            <h5 class="mb-3">Daftar Pelanggan</h5>
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Cari pelanggan berdasarkan nama..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-search"></i>
                </button>
                <?php if ($search): ?>
                    <a href="pembeli.php" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-pink table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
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
                            <td><?php echo $row['id_pembeli']; ?></td>
                            <td><?php echo $row['nama_pembeli']; ?></td>
                            <td><?php echo $row['alamat']; ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-pink" onclick="editPembeli(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_pembeli" value="<?php echo $row['id_pembeli']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($count == 0): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">Tidak ada pelanggan ditemukan</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalPembeli" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Pelanggan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formPembeli">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="add">
                    <input type="hidden" name="id_pembeli" id="id_pembeli">
                    
                    <div class="mb-3">
                        <label for="nama_pembeli" class="form-label">Nama Pelanggan</label>
                        <input type="text" class="form-control" id="nama_pembeli" name="nama_pembeli" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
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
    document.getElementById('formPembeli').reset();
    document.getElementById('action').value = 'add';
    document.getElementById('modalTitle').textContent = 'Tambah Pelanggan Baru';
}

function editPembeli(data) {
    document.getElementById('action').value = 'edit';
    document.getElementById('id_pembeli').value = data.id_pembeli;
    document.getElementById('nama_pembeli').value = data.nama_pembeli;
    document.getElementById('alamat').value = data.alamat;
    document.getElementById('modalTitle').textContent = 'Edit Pelanggan';
    
    var modal = new bootstrap.Modal(document.getElementById('modalPembeli'));
    modal.show();
}
</script>

<?php require_once 'includes/footer.php'; ?>
