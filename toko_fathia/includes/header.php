<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Beauty Glow Skincare'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-pink-light">
    <!-- Header -->
    <header class="header-pink sticky-top shadow-sm">
        <div class="container-fluid px-4 py-3">
            <div class="d-flex align-items-center">
                <button class="btn btn-link d-lg-none text-pink me-3" id="sidebarToggle">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
                <div class="d-flex align-items-center">
                    <div class="logo-box">
                        <i class="fas fa-sparkles"></i>
                    </div>
                    <div class="ms-2">
                        <h1 class="h5 mb-0">Beauty Glow Skincare</h1>
                        <small class="text-muted">Sistem Manajemen Penjualan Skincare</small>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="d-flex">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <nav class="p-3">
                <a href="index.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="barang.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'barang.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>Produk Skincare</span>
                </a>
                <a href="pembeli.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'pembeli.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Data Pelanggan</span>
                </a>
                <a href="transaksi.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'transaksi.php' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Transaksi</span>
                </a>
                <a href="laporan.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan</span>
                </a>
            </nav>
        </aside>

        <!-- Overlay untuk mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Main Content -->
        <main class="main-content">
            <div class="container-fluid p-4">
