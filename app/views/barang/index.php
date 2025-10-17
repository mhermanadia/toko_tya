<div class="container-fluid px-4">
    <!-- Header Banner -->
    <div class="header-banner mb-4">
        <div class="wave-pattern-top"></div>
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="header-content">
                    <div class="page-title-wrapper">
                        <h3 class="mb-0 text-primary">
                            <span class="menu-title">Menu Sushi</span>
                        </h3>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="index.php" class="text-decoration-none">
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item active">Menu Sushi</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="d-flex flex-column flex-md-row gap-3 flex-grow-1">
                        <!-- Search Bar -->
                        <div class="flex-grow-1">
                            <form method="get" action="index.php" class="d-flex">
                                <input type="hidden" name="controller" value="Barang"/>
                                <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort ?? 'nama_asc'); ?>"/>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control border-0 bg-light shadow-none search-input" 
                                           name="q" 
                                           placeholder="Cari menu sushi..." 
                                           value="<?php echo htmlspecialchars($search ?? ''); ?>"
                                           aria-label="Cari menu sushi"
                                    />
                                    <button type="submit" class="btn btn-primary shadow-sm">
                                        <i class="bi bi-search me-1"></i>
                                        Cari
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Sort Dropdown -->
                        <div class="table-min-width">
                            <form method="get" action="index.php" class="d-flex" id="sortForm">
                                <input type="hidden" name="controller" value="Barang"/>
                                <input type="hidden" name="q" value="<?php echo htmlspecialchars($search ?? ''); ?>"/>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light">
                                        <i class="bi bi-sort-alpha-down text-muted"></i>
                                    </span>
                                    <select class="form-select border-0 bg-light shadow-none" 
                                            name="sort" 
                                            aria-label="Urutkan berdasarkan"
                                            onchange="this.form.submit()"
                                            class="text-body">
                                        <optgroup label="Urutan Waktu">
                                            <option value="terbaru" <?php echo ($sort ?? 'terbaru') === 'terbaru' ? 'selected' : ''; ?>>Terbaru</option>
                                            <option value="terlama" <?php echo ($sort ?? '') === 'terlama' ? 'selected' : ''; ?>>Terlama</option>
                                        </optgroup>
                                        <optgroup label="Urutan Nama">
                                            <option value="nama_asc" <?php echo ($sort ?? '') === 'nama_asc' ? 'selected' : ''; ?>>Nama (A-Z)</option>
                                            <option value="nama_desc" <?php echo ($sort ?? '') === 'nama_desc' ? 'selected' : ''; ?>>Nama (Z-A)</option>
                                        </optgroup>
                                        <optgroup label="Urutan Harga">
                                            <option value="harga_asc" <?php echo ($sort ?? '') === 'harga_asc' ? 'selected' : ''; ?>>Harga (Terendah)</option>
                                            <option value="harga_desc" <?php echo ($sort ?? '') === 'harga_desc' ? 'selected' : ''; ?>>Harga (Tertinggi)</option>
                                        </optgroup>
                                        <optgroup label="Urutan Stok">
                                            <option value="stok_asc" <?php echo ($sort ?? '') === 'stok_asc' ? 'selected' : ''; ?>>Stok (Terendah)</option>
                                            <option value="stok_desc" <?php echo ($sort ?? '') === 'stok_desc' ? 'selected' : ''; ?>>Stok (Tertinggi)</option>
                                        </optgroup>
                                    </select>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Add Button -->
                    <div>
                        <a href="index.php?controller=Barang&action=create" 
                           class="btn btn-primary shadow-sm w-100">
                            <i class="bi bi-plus-lg me-2"></i>Tambah Menu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .input-group-text,
        .form-control,
        .form-select {
            transition: all 0.3s ease-in-out;
        }

        /* Delete Confirmation Dialog */
        .delete-confirmation {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 9999;
        }

        .delete-confirmation.show {
            opacity: 1;
        }

        .confirmation-content {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            transform: translateY(20px);
            transition: transform 0.3s ease;
            max-width: 400px;
            width: 90%;
        }

        .delete-confirmation.show .confirmation-content {
            transform: translateY(0);
        }

        .confirmation-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .confirmation-content h4 {
            color: var(--text-dark);
            font-family: 'Zen Maru Gothic', sans-serif;
            margin-bottom: 1rem;
        }

        .confirmation-content p {
            color: var(--text-dark);
            opacity: 0.7;
        }

        .confirmation-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .confirmation-buttons .btn {
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .menu-card {
            opacity: 0;
            animation: fadeInUp 0.5s ease forwards;
            background: linear-gradient(to bottom, #ffffff, #f8f9fa);
            border: 1px solid rgba(0,0,0,0.05) !important;
        }

        .menu-card:nth-child(2) { animation-delay: 0.1s; }
        .menu-card:nth-child(3) { animation-delay: 0.2s; }
        .menu-card:nth-child(4) { animation-delay: 0.3s; }

        .input-group:hover .input-group-text,
        .input-group:hover .form-control,
        .input-group:hover .form-select {
            background-color: #f8f9fa !important;
        }
        
        .form-control:focus,
        .form-select:focus {
            background-color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(var(--primary-rgb), 0.25) !important;
        }
        
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        
                /* Header Styles */
        .header-banner {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            border-radius: 20px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
            margin-bottom: 3rem;
        }

        .wave-pattern-top {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--primary) 0%, transparent 100%);
        }

        .title-decoration {
            font-size: 1rem;
            color: var(--primary);
            opacity: 0.5;
        }

        .page-title-wrapper {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .menu-title {
            display: block;
            font-size: 2rem;
            color: var(--text-dark);
            font-weight: 600;
        }

        /* Menu Card Styles */
        .menu-card {
            transition: all 0.3s ease;
            background: linear-gradient(to bottom, #ffffff, #f8f9fa);
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
            border-color: rgba(var(--primary-rgb), 0.2);
        }
        
        .menu-title {
            font-size: 1.25rem;
            color: var(--text-dark);
            line-height: 1.3;
            margin-bottom: 0.5rem;
            font-family: 'Zen Maru Gothic', sans-serif;
        }
        
        .menu-title-wrapper {
            position: relative;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            z-index: 1;
        }

        .menu-title-wrapper {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .menu-stamp {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 40px;
            height: 40px;
            background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='20' cy='20' r='18' fill='none' stroke='%23D64545' stroke-width='2'/%3E%3Cpath d='M12 20h16M20 12v16' stroke='%23D64545' stroke-width='2'/%3E%3C/svg%3E") no-repeat;
            transform: rotate(15deg);
            opacity: 0.5;
        }

        /* Card Layout Styles */
        .menu-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            align-items: center;
        }

        /* Status Badge Styles */
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 12px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            font-weight: 500;
            text-align: center;
            width: 100%;
        }

        .status-badge.available {
            background: rgba(46, 204, 113, 0.1);
            color: #2ecc71;
        }

        .status-badge.limited {
            background: rgba(241, 196, 15, 0.1);
            color: #f1c40f;
        }

        .status-badge.sold-out {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }

        .status-badge i {
            font-size: 0.9rem;
        }

        /* Price Badge */
        .price-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 600;
            max-width: fit-content;
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.2);
            transition: all 0.3s ease;
        }
        
        .price-badge .currency {
            font-size: 0.9rem;
            margin-right: 0.25rem;
            font-weight: normal;
            opacity: 0.9;
        }
        
        .menu-card:hover .price-badge {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(var(--primary-rgb), 0.3);
        }

        /* Menu Status Wrapper */
        .menu-status-wrapper {
            margin-top: 1.5rem;
        }
        
        .status-badge {
            width: 100%;
            padding: 0.75rem;
            border-radius: 12px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .btn-action {
            border: none;
            background: transparent;
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
        }

        .btn-action i {
            font-size: 1.25rem;
            margin-bottom: 0.25rem;
        }

        .btn-action span {
            display: block;
            font-size: 0.8rem;
        }

        .btn-action.btn-edit {
            background: rgba(52, 152, 219, 0.1);
            color: #3498db;
        }

        .btn-action.btn-delete {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }

        .btn-action.btn-edit:hover {
            background: #3498db;
            color: white;
        }

        .btn-action.btn-delete:hover {
            background: #e74c3c;
            color: white;
        }

        .japanese-pattern-card {
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--primary) 0%, transparent 100%);
            opacity: 0.1;
            border-radius: 0 0 0 100%;
        }

        .menu-icon {
            text-align: center;
        }

        .menu-icon i {
            font-size: 0.5rem;
            color: var(--primary);
            margin: 0 0.25rem;
        }

        .menu-title {
            font-size: 1.25rem;
            color: var(--text-dark);
            font-weight: 600;
            position: relative;
        }

        .menu-price {
            color: var(--primary);
            font-weight: 600;
            font-size: 1.2rem;
        }

        .menu-price .currency {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-right: 0.25rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-badge.available {
            background: rgba(46, 204, 113, 0.1);
            color: #2ecc71;
        }

        .status-badge.limited {
            background: rgba(241, 196, 15, 0.1);
            color: #f1c40f;
        }

        .status-badge.sold-out {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }

        .stock-count {
            color: var(--text-dark);
            opacity: 0.6;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .menu-actions .btn {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            border-radius: 10px;
        }

        .menu-actions .btn span {
            font-size: 0.8rem;
            display: block;
            margin-top: 0.25rem;
        }

        .empty-state {
            padding: 3rem 1rem;
        }

        .empty-state i {
            color: var(--primary);
            opacity: 0.5;
        }

        .empty-state h4 {
            font-size: 1.5rem;
            margin: 1rem 0;
            color: var(--primary);
            font-weight: 600;
        }

        .empty-state p {
            font-size: 1rem;
            max-width: 500px;
            margin: 0 auto;
            color: var(--text-muted);
        }
    </style>

    <?php if (empty($barangs) && !empty($search)): ?>
    <div class="text-center my-5">
        <div class="empty-state">
            <i class="bi bi-search display-1 text-muted mb-3"></i>
            <h4 class="text-muted">Tidak Ditemukan</h4>
            <p class="text-muted">Tidak ada menu yang cocok dengan pencarian "<?php echo htmlspecialchars($search); ?>"</p>
            <p class="text-muted">Coba kata kunci lain atau ubah filter pencarian</p>
            <a href="index.php?controller=Barang" class="btn btn-outline-primary mt-3">
                <i class="bi bi-arrow-left me-2"></i>Tampilkan Semua Menu
            </a>
        </div>
    </div>
    <?php elseif (empty($barangs)): ?>
    <div class="text-center my-5">
        <div class="empty-state">
            <i class="bi bi-shop display-1 text-muted mb-3"></i>
            <h4 class="text-muted">Menu Kosong</h4>
            <p class="text-muted">Belum ada menu sushi yang tersedia</p>
            <p class="text-muted">Mulai dengan menambahkan menu sushi pertama Anda</p>
            <a href="index.php?controller=Barang&action=create" class="btn btn-primary mt-3">
                <i></i>Tambah Menu Sushi
            </a>
        </div>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach($barangs as $b): ?>
        <div class="col-md-4 col-lg-3">
            <div class="card menu-card h-100 border-0 shadow-sm">
                <div class="japanese-pattern-card"></div>
                <div class="card-body p-4">
                    <!-- Nama Menu -->
                    <div class="menu-title-wrapper text-center">
                      
                        <h5 class="menu-title fw-bold mb-3">
                            <?php echo $b['nama_barang']; ?>
                        </h5>
                        <div class="price-badge mx-auto mb-3">
                            <span class="currency">Rp</span>
                            <span class="amount"><?php echo number_format($b['harga'],0,',','.'); ?></span>
                        </div>
                    </div>

                    <!-- Status dan Stok -->
                    <div class="menu-status-wrapper mb-4">
                        <?php if($b['stok'] > 10): ?>
                            <div class="status-badge available">
                                <i class="bi bi-check-circle"></i>
                                <span>Tersedia (<?php echo $b['stok']; ?> porsi)</span>
                            </div>
                        <?php elseif($b['stok'] > 0): ?>
                            <div class="status-badge limited">
                                <i class="bi bi-exclamation-triangle"></i>
                                <span>Stok Terbatas (<?php echo $b['stok']; ?> porsi)</span>
                            </div>
                        <?php else: ?>
                            <div class="status-badge sold-out">
                                <i class="bi bi-x-circle"></i>
                                <span>Habis</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="menu-actions">
                        <div class="d-flex justify-content-center gap-2">
                            <a href="index.php?controller=Barang&action=edit&id=<?php echo $b['id_barang']; ?>" 
                               class="btn btn-action btn-edit">
                                <div class="btn-content">
                                    <i class="bi bi-pencil-square"></i>
                                    <span>Edit</span>
                                </div>
                            </a>
                            <button type="button" class="btn btn-action btn-delete" 
                                    onclick="confirmDelete(<?php echo $b['id_barang']; ?>)">
                                <div class="btn-content">
                                    <i class="bi bi-trash3"></i>
                                    <span>Hapus</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<link rel="stylesheet" href="/public/css/delete-confirmation.css">
<script src="/public/js/delete-confirmation.js"></script>