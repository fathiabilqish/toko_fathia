<?php
// Helper functions untuk generate ID unik

function generateBarangId($conn) {
    $query = "SELECT id_barang FROM barang ORDER BY id_barang DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $lastId = $row['id_barang'];
        $num = intval(substr($lastId, 4)); // Ambil angka setelah SKN-
        $newNum = $num + 1;
    } else {
        $newNum = 1;
    }
    
    return 'SKN-' . str_pad($newNum, 3, '0', STR_PAD_LEFT);
}

function generatePembeliId($conn) {
    $query = "SELECT id_pembeli FROM pembeli ORDER BY id_pembeli DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $lastId = $row['id_pembeli'];
        $num = intval(substr($lastId, 5)); // Ambil angka setelah CUST-
        $newNum = $num + 1;
    } else {
        $newNum = 1;
    }
    
    return 'CUST-' . str_pad($newNum, 3, '0', STR_PAD_LEFT);
}

function generateTransaksiId($conn, $tanggal) {
    $dateStr = str_replace('-', '', $tanggal);
    
    $query = "SELECT id_transaksi FROM transaksi WHERE id_transaksi LIKE 'TRX-$dateStr-%' ORDER BY id_transaksi DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $lastId = $row['id_transaksi'];
        $parts = explode('-', $lastId);
        $num = intval($parts[2]);
        $newNum = $num + 1;
    } else {
        $newNum = 1;
    }
    
    return 'TRX-' . $dateStr . '-' . str_pad($newNum, 3, '0', STR_PAD_LEFT);
}
?>
