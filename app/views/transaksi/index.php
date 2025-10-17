<div class="container-fluid px-4">
    <!-- Header Banner -->
    <div class="header-banner mb-4">
        <div class="wave-pattern-top"></div>
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="header-content">
                    <div class="page-title-wrapper">
                        <div class="title-decoration mb-2">
                            <i class="bi bi-dot"></i>
                            <i class="bi bi-dot"></i>
                            <i class="bi bi-dot"></i>
                        </div>
                        <h3 class="mb-0">
                            <span class="menu-title">Riwayat Transaksi</span>
                        </h3>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="index.php" class="text-decoration-none">
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item active">Transaksi</li>
                        </ol>
                    </nav>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3">
                    <a class="btn btn-warning btn-action" href="index.php?controller=Transaksi&action=create">
                        <div class="btn-content">
                            <i class="bi bi-plus-circle"></i>
                            <span>Tambah Transaksi</span>
                        </div>
                    </a>
                    <a class="btn btn-outline-warning btn-action" href="index.php?controller=Transaksi&action=laporan">
                        <div class="btn-content">
                            <i class="bi bi-printer"></i>
                            <span>Cetak Laporan</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form class="row g-3" method="get" action="index.php">
                <input type="hidden" name="controller" value="Transaksi"/>
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-light">
                            <i class="bi bi-calendar3 text-muted"></i>
                        </span>
                        <input type="date" 
                               name="from" 
                               class="form-control border-0 bg-light shadow-none" 
                               value="<?php echo htmlspecialchars($_GET['from'] ?? ''); ?>"
                               aria-label="Tanggal Mulai"/>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-light">
                            <i class="bi bi-calendar3 text-muted"></i>
                        </span>
                        <input type="date" 
                               name="to" 
                               class="form-control border-0 bg-light shadow-none" 
                               value="<?php echo htmlspecialchars($_GET['to'] ?? ''); ?>"
                               aria-label="Tanggal Akhir"/>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <button class="btn btn-warning w-100" type="submit">
                        <i class="bi bi-funnel me-2"></i>Filter Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if(!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php echo htmlspecialchars($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if(empty($transaksis)): ?>
                <div class="empty-state">
                    <i class="bi bi-receipt display-1"></i>
                    <h4>Belum Ada Transaksi</h4>
                    <p>Belum ada data transaksi yang tercatat</p>
                    <p>Mulai dengan mencatat transaksi pertama Anda</p>
                    <a href="index.php?controller=Transaksi&action=create" class="btn btn-warning mt-3">
                        <i></i>Buat Transaksi Pertama
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th scope="col" class="border-0">ID</th>
                                <th scope="col" class="border-0">Pembeli</th>
                                <th scope="col" class="border-0">Barang</th>
                                <th scope="col" class="border-0">Jumlah</th>
                                <th scope="col" class="border-0">Total</th>
                                <th scope="col" class="border-0">Tanggal</th>
                                <th scope="col" class="border-0 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($transaksis as $t): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($t['id_transaksi']); ?></td>
                                <td><?php echo htmlspecialchars($t['nama_pembeli']); ?></td>
                                <td><?php echo htmlspecialchars($t['nama_barang']); ?></td>
                                <td><?php echo htmlspecialchars($t['jumlah']); ?></td>
                                <td class="fw-bold">Rp <?php echo number_format($t['total_harga'],2,',','.'); ?></td>
                                <td><?php echo htmlspecialchars($t['tanggal']); ?></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-danger" 
                                       href="index.php?controller=Transaksi&action=delete&id=<?php echo htmlspecialchars($t['id_transaksi']); ?>"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')"
                                       title="Hapus Transaksi">
                                        <i class="bi bi-trash me-1"></i>Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Header Styles */
    .header-banner {
        background: linear-gradient(135deg, #fff 0%, #fff9e6 100%);
        border-radius: 20px;
        padding: 2rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 3rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .wave-pattern-top {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--bs-warning) 0%, transparent 100%);
    }

    .title-decoration {
        text-align: center;
        margin-bottom: 0.5rem;
    }

    .title-decoration i {
        color: var(--bs-warning);
        font-size: 0.5rem;
        margin: 0 0.25rem;
        opacity: 0.7;
    }

    .menu-title {
        font-size: 2rem;
        color: var(--bs-warning);
        font-weight: 600;
        font-family: 'Zen Maru Gothic', sans-serif;
    }

    /* Card Styles */
    .card {
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    /* Filter Card */
    .card .input-group {
        position: relative;
    }

    /* Table Styles */
    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: linear-gradient(to bottom, #ffffff, #fff9e6);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        padding: 1rem;
        border-bottom: 2px solid rgba(255, 193, 7, 0.1);
        color: var(--bs-warning);
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    .table tbody tr:hover {
        background-color: rgba(255, 193, 7, 0.02);
    }

    /* Input Styles */
    .input-group-text,
    .form-control,
    .form-select {
        transition: all 0.3s ease-in-out;
    }
    
    .input-group:hover .input-group-text,
    .input-group:hover .form-control {
        background-color: #fff9e6 !important;
    }
    
    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25) !important;
    }

    /* Button Styles */
    .btn-action {
        transition: all 0.3s ease;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
    }

    .btn-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-content i {
        font-size: 1.25rem;
    }

    .btn-content span {
        font-size: 0.85rem;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.2);
    }
    
    .btn-warning {
        color: #fff;
        background-color: var(--bs-warning);
        border-color: var(--bs-warning);
    }
    
    .btn-outline-warning:hover {
        color: #fff;
        background-color: var(--bs-warning);
        border-color: var(--bs-warning);
    }

    /* Empty State */
    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
    }

    .empty-state i {
        font-size: 3rem;
        color: var(--bs-warning);
        opacity: 0.5;
        margin-bottom: 1rem;
    }

    .empty-state h4 {
        color: var(--bs-warning);
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .empty-state p {
        color: var(--bs-secondary);
        margin-bottom: 0.5rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Alert Styling */
    .alert {
        border-radius: 12px;
        border: none;
    }

    .alert-danger {
        background-color: #fee2e2;
        color: #dc2626;
    }
</style>