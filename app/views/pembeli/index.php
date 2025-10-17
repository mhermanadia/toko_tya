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
                            <span class="menu-title">Pelanggan Setia</span>
                        </h3>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="index.php" class="text-decoration-none">
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item active">Pelanggan</li>
                        </ol>
                    </nav>
                </div>
                
                <!-- Search, Sort, and Add Button -->
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="d-flex flex-column flex-md-row gap-3 flex-grow-1">
                        <!-- Search Bar -->
                        <div class="flex-grow-1">
                            <form method="get" action="index.php" class="d-flex">
                                <input type="hidden" name="controller" value="Pembeli"/>
                                <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort ?? 'terbaru'); ?>"/>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control border-0 bg-light shadow-none" 
                                           name="q" 
                                           placeholder="Cari nama atau alamat pelanggan..." 
                                           value="<?php echo htmlspecialchars($search ?? ''); ?>"
                                           aria-label="Cari pelanggan"
                                    />
                                    <button class="btn btn-success" type="submit">
                                        <i class="bi bi-search me-1"></i>
                                        Cari
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Sort Dropdown -->
                        <div class="table-min-width">
                            <form method="get" action="index.php" class="d-flex" id="sortForm">
                                <input type="hidden" name="controller" value="Pembeli"/>
                                <input type="hidden" name="q" value="<?php echo htmlspecialchars($search ?? ''); ?>"/>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light">
                                        <i class="bi bi-sort-alpha-down text-muted"></i>
                                    </span>
                                    <select class="form-select border-0 bg-light shadow-none" 
                                            name="sort" 
                                            aria-label="Urutkan berdasarkan"
                                            onchange="this.form.submit()"
                                            style="color: var(--bs-body-color);">
                                        <optgroup label="Urutan Waktu">
                                            <option value="terbaru" <?php echo ($sort ?? 'terbaru') === 'terbaru' ? 'selected' : ''; ?>>Terbaru Ditambahkan</option>
                                            <option value="terlama" <?php echo ($sort ?? '') === 'terlama' ? 'selected' : ''; ?>>Terlama Ditambahkan</option>
                                        </optgroup>
                                        <optgroup label="Urutan Nama">
                                            <option value="nama_asc" <?php echo ($sort ?? '') === 'nama_asc' ? 'selected' : ''; ?>>Nama (A-Z)</option>
                                            <option value="nama_desc" <?php echo ($sort ?? '') === 'nama_desc' ? 'selected' : ''; ?>>Nama (Z-A)</option>
                                        </optgroup>
                                        <optgroup label="Urutan Alamat">
                                            <option value="alamat_asc" <?php echo ($sort ?? '') === 'alamat_asc' ? 'selected' : ''; ?>>Alamat (A-Z)</option>
                                            <option value="alamat_desc" <?php echo ($sort ?? '') === 'alamat_desc' ? 'selected' : ''; ?>>Alamat (Z-A)</option>
                                        </optgroup>
                                    </select>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Add Button -->
                    <div>
                        <a class="btn btn-success shadow-sm w-100" 
                           href="index.php?controller=Pembeli&action=create">
                            <i class="bi bi-person-plus-fill me-2"></i>Tambah Pelanggan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Styles -->
    <style>
        /* Header Styles */
        .header-banner {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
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
            background: linear-gradient(90deg, var(--bs-success) 0%, transparent 100%);
        }

        .title-decoration {
            text-align: center;
            margin-bottom: 0.5rem;
        }

        .title-decoration i {
            color: var(--bs-success);
            font-size: 0.5rem;
            margin: 0 0.25rem;
            opacity: 0.7;
        }

        .menu-title {
            font-size: 2rem;
            color: var(--bs-success);
            font-weight: 600;
            font-family: 'Zen Maru Gothic', sans-serif;
        }

        /* Table Styles */
        .card {
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: linear-gradient(to bottom, #ffffff, #f8f9fa);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 1rem;
            border-bottom: 2px solid rgba(0,0,0,0.05);
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .table tbody tr:hover {
            background-color: rgba(25, 135, 84, 0.02);
        }

        /* Input Styles */
        .input-group-text,
        .form-control,
        .form-select {
            transition: all 0.3s ease-in-out;
        }
        
        .input-group:hover .input-group-text,
        .input-group:hover .form-control,
        .input-group:hover .form-select {
            background-color: #f8f9fa !important;
        }
        
        .form-control:focus,
        .form-select:focus {
            background-color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25) !important;
        }

        /* Button Styles */        
        .btn {
            transition: all 0.3s ease;
            border-radius: 12px;
            padding: 0.5rem 1rem;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .btn-group .btn {
            border-radius: 8px;
            margin: 0 0.25rem;
        }

        /* Empty State */
        .empty-state {
            padding: 3rem 1rem;
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--bs-success);
            opacity: 0.5;
        }

        .empty-state p {
            color: var(--bs-secondary);
            margin: 1rem 0;
        }
    </style>

    <!-- Main Content -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if (empty($pembelis) && !empty($search)): ?>
                <div class="empty-state">
                    <i class="bi bi-search display-1"></i>
                    <h4 class="text-success">Tidak Ditemukan</h4>
                    <p>Tidak ada pelanggan yang cocok dengan pencarian "<?php echo htmlspecialchars($search); ?>"</p>
                    <p>Coba kata kunci lain atau ubah filter pencarian</p>
                    <a href="index.php?controller=Pembeli" class="btn btn-outline-success mt-3">
                        <i class="bi bi-arrow-left me-2"></i>Tampilkan Semua Pelanggan
                    </a>
                </div>
            <?php elseif (empty($pembelis)): ?>
                <div class="empty-state">
                    <i class="bi bi-people display-1"></i>
                    <h4 class="text-success">Belum Ada Pelanggan</h4>
                    <a href="index.php?controller=Pembeli&action=create" class="btn btn-success mt-3">
                        <i></i>Tambah Pelanggan Pertama
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th scope="col" class="border-0">ID</th>
                                <th scope="col" class="border-0">Nama Pelanggan</th>
                                <th scope="col" class="border-0">Alamat</th>
                                <th scope="col" class="border-0 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($pembelis as $p): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['id_pembeli']); ?></td>
                                <td><?php echo htmlspecialchars($p['nama_pembeli']); ?></td>
                                <td><?php echo htmlspecialchars($p['alamat']); ?></td>
                                <td class="text-end">
                                    <div class="btn-group" role="group" aria-label="Aksi Pelanggan">
                                        <a class="btn btn-sm btn-outline-warning" 
                                           href="index.php?controller=Pembeli&action=edit&id=<?php echo htmlspecialchars($p['id_pembeli']); ?>"
                                           title="Edit Pelanggan">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                        </a>
                                        <a class="btn btn-sm btn-outline-danger" 
                                           href="index.php?controller=Pembeli&action=delete&id=<?php echo htmlspecialchars($p['id_pembeli']); ?>"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')"
                                           title="Hapus Pelanggan">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </a>
                                    </div>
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