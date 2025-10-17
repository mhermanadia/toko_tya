    <!-- Wave Pattern Background -->
    <div class="wave-pattern"></div>

    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row">
            <div class="col-12">
                <div class="welcome-banner">
                    <div class="banner-content">
                        <div class="banner-icon">
                            <i class="bi bi-shop"></i>
                        </div>
                        <div class="banner-text">
                            <h1>Sushi Haven</h1>
                            <p>Sistem Manajemen Toko Sushi</p>
                            <div class="date-display">
                                <?php 
                                setlocale(LC_TIME, 'id_ID');
                                echo strftime('%A, %d %B %Y'); 
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <!-- Pesanan Card -->
        <div class="stats-card">
            <div class="stats-icon">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="stats-info">
                <div class="stats-label">Pesanan Hari Ini</div>
                <div class="stats-value"><?php echo $total_transaksi; ?></div>
            </div>
        </div>

        <!-- Pendapatan Card -->
        <div class="stats-card">
            <div class="stats-icon accent">
                <i class="bi bi-wallet2"></i>
            </div>
            <div class="stats-info">
                <div class="stats-label">Pendapatan</div>
                <div class="stats-value">Rp <?php echo number_format($total_pendapatan,0,',','.'); ?></div>
            </div>
        </div>

        <!-- Menu Terlaris Card -->
        <div class="stats-card">
            <div class="stats-icon success">
                <i class="bi bi-award"></i>
            </div>
            <div class="stats-info">
                <div class="stats-label">Menu Terlaris</div>
                <div class="stats-value">
                    <?php if ($barang_terlaris): ?>
                        <?php echo htmlspecialchars($barang_terlaris['nama_barang']); ?>
                        <span class="sales-count"><?php echo $barang_terlaris['terjual']; ?> terjual</span>
                    <?php else: ?>
                        <span class="no-data">Belum ada data</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        </div>
    </div>
    </div>

    <!-- Quick Actions -->
    <div class="action-cards mt-4">
        <div class="section-title">
            <span class="title-icon">⚡</span>
            <h2>Menu Utama</h2>
        </div>
        <div class="row g-4">
            <!-- Kelola Menu -->
            <div class="col-md-3">
                <a href="index.php?controller=Barang" class="menu-card">
                    <div class="menu-card-inner">
                        <div class="menu-icon">
                            <i class="bi bi-cup-hot-fill"></i>
                        </div>
                        <h3>Kelola Menu</h3>
                        <p>Manajemen Menu Sushi</p>
                        <div class="card-decoration">🍱</div>
                    </div>
                </a>
            </div>

            <!-- Kelola Pelanggan -->
            <div class="col-md-3">
                <a href="index.php?controller=Pembeli" class="menu-card">
                    <div class="menu-card-inner">
                        <div class="menu-icon customer">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h3>Pelanggan</h3>
                        <p>Data Pelanggan Setia</p>
                        <div class="card-decoration">🎎</div>
                    </div>
                </a>
            </div>

            <!-- Pesanan Baru -->
            <div class="col-md-3">
                <a href="index.php?controller=Transaksi" class="menu-card">
                    <div class="menu-card-inner">
                        <div class="menu-icon order">
                            <i class="bi bi-journal-plus"></i>
                        </div>
                        <h3>Pesanan Baru</h3>
                        <p>Catat Pesanan Sushi</p>
                        <div class="card-decoration">🍣</div>
                    </div>
                </a>
            </div>

            <!-- Laporan -->
            <div class="col-md-3">
                <a href="index.php?controller=Transaksi&action=laporan" class="menu-card">
                    <div class="menu-card-inner">
                        <div class="menu-icon report">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h3>Laporan</h3>
                        <p>Laporan Penjualan</p>
                        <div class="card-decoration">📊</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="recent-orders mt-5">
        <div class="section-title">
            <span class="title-icon">🔔</span>
            <h2>Pesanan Terbaru</h2>
        </div>
        <div class="order-card">
            <div class="table-wrapper">
                <table class="japanese-table">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Menu</th>
                            <th>Total</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transaksi_terbaru)): ?>
                        <tr>
                            <td colspan="5" class="empty-state">
                                <div class="empty-icon">🍽️</div>
                                <p>Belum ada pesanan saat ini</p>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach($transaksi_terbaru as $t): ?>
                            <tr>
                                <td>
                                    <div class="order-number">
                                        #<?php echo str_pad($t['id_transaksi'], 5, '0', STR_PAD_LEFT); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="customer-info">
                                        <i class="bi bi-person-circle"></i>
                                        <?php echo htmlspecialchars($t['nama_pembeli']); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="menu-info">
                                        <span class="menu-name"><?php echo htmlspecialchars($t['nama_barang']); ?></span>
                                        <span class="menu-quantity">×<?php echo $t['jumlah']; ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="price-tag">
                                        Rp <?php echo number_format($t['total_harga'],0,',','.'); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                    $tanggal = strtotime($t['tanggal']);
                                    if (date('Y-m-d') === date('Y-m-d', $tanggal)): ?>
                                        <div class="time-badge today">Hari Ini</div>
                                    <?php else: ?>
                                        <div class="time-badge">
                                            <?php echo date('d/m/Y', $tanggal); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="order-footer">
                <a href="index.php?controller=Transaksi" class="view-all-button">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                    Lihat Semua Pesanan
                </a>
            </div>
        </div>
    </div>
</div>

