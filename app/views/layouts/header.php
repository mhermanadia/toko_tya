<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sushi Haven - Sistem Manajemen Toko Sushi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Zen+Maru+Gothic:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="/toko_tya/public/css/sushi-theme.css" rel="stylesheet">
    <link href="/toko_tya/public/css/icons.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <!-- Sidebar Brand -->
        <div class="sidebar-brand">
            <h5>寿司天国</h5>
            <p>Sushi Haven</p>
        </div>
        
        <div class="sidebar-sticky">
            <!-- Main Navigation -->
            <div class="sidebar-heading">Main Navigation</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= !isset($_GET['controller']) ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-house-fill"></i>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>
            </ul>

            <!-- Data Master -->
            <div class="sidebar-divider"></div>
            <div class="sidebar-heading">Data Master</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= isset($_GET['controller']) && $_GET['controller'] == 'Barang' ? 'active' : '' ?>" 
                       href="index.php?controller=Barang">
                        <i class="bi bi-cup-hot-fill"></i>
                        <span class="menu-text">Menu Sushi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isset($_GET['controller']) && $_GET['controller'] == 'Pembeli' ? 'active' : '' ?>" 
                       href="index.php?controller=Pembeli">
                        <i class="bi bi-person-fill"></i>
                        <span class="menu-text">Pelanggan</span>
                    </a>
                </li>
            </ul>

            <!-- Transaksi -->
            <div class="sidebar-divider"></div>
            <div class="sidebar-heading">Transaksi</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= isset($_GET['controller']) && $_GET['controller'] == 'Transaksi' && !isset($_GET['action']) ? 'active' : '' ?>" 
                       href="index.php?controller=Transaksi">
                        <i class="bi bi-cart-fill"></i>
                        Transaksi
                    </a>
                </li>
            </ul>

            <!-- Laporan -->
            <div class="sidebar-divider"></div>
            <div class="sidebar-heading">Laporan</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= isset($_GET['controller']) && $_GET['controller'] == 'Transaksi' && isset($_GET['action']) && $_GET['action'] == 'laporan' ? 'active' : '' ?>" 
                       href="index.php?controller=Transaksi&action=laporan">
                        <i class="bi bi-file-earmark-text-fill"></i>
                        Laporan Penjualan
                    </a>
                </li>
            </ul>

            
        </div>
    </nav>

    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-top">
        <div class="container-fluid">
            <button class="btn btn-link btn-sm text-secondary d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                <i class="bi bi-list fs-4"></i>
            </button>

           

    

        </div>
    </nav>

    <!-- Main content -->
    <main class="main-content">
        <div class="content-wrapper">