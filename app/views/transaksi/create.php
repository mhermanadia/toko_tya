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
                            <span class="menu-title">Pesanan Baru</span>
                        </h3>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="index.php" class="text-decoration-none">
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="index.php?controller=Transaksi" class="text-decoration-none">
                                    <span>Transaksi</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item active">Pesanan Baru</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm form-card">
                <div class="card-header bg-white py-3">
                    <div class="d-flex align-items-center">
                        <div class="header-icon">
                            <i class="bi bi-cart-plus-fill"></i>
                        </div>
                        <h5 class="mb-0">Detail Pesanan</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form method="post" class="needs-validation custom-form" novalidate>
                        <!-- Pilih Pelanggan -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-person-circle me-2"></i>Pelanggan
                            </label>
                            <select name="id_pembeli" class="form-select" required>
                                <option value="">Pilih Pelanggan</option>
                                <?php foreach($pembelis as $p): ?>
                                    <option value="<?php echo $p['id_pembeli']; ?>">
                                        <?php echo $p['nama_pembeli']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Silakan pilih pelanggan</div>
                        </div>

                        <!-- Pilih Menu  -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-cake2 me-2"></i>Pilih Menu 
                            </label>
                            <select name="id_barang" class="form-select" required>
                                <option value="">Pilih Menu </option>
                                <?php foreach($barangs as $b): ?>
                                    <option value="<?php echo $b['id_barang']; ?>" <?php echo $b['stok'] <= 0 ? 'disabled' : ''; ?>>
                                        <?php echo $b['nama_barang']; ?> - Rp <?php echo number_format($b['harga'],2,',','.'); ?>
                                        (Stok: <?php echo $b['stok']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Silakan pilih menu</div>
                        </div>

                        <!-- Jumlah Pesanan -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-123 me-2"></i>Jumlah
                            </label>
                            <input name="jumlah" 
                                   type="number" 
                                   min="1" 
                                   class="form-control" 
                                   required 
                                   placeholder="Masukkan jumlah pesanan" />
                            <div class="invalid-feedback">Jumlah harus lebih dari 0</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-warning">
                                <i class="bi bi-save me-2"></i>Simpan Pesanan
                            </button>
                            <a class="btn btn-outline-secondary" href="index.php?controller=Transaksi">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Shopping Cart Preview -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm summary-card">
                <div class="card-header bg-white py-3">
                    <div class="d-flex align-items-center">
                        <div class="header-icon">
                            <i class="bi bi-cart-check"></i>
                        </div>
                        <h5 class="mb-0">Ringkasan Pesanan</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="text-center empty-summary">
                        <div class="summary-icon">
                            <i class="bi bi-cart3"></i>
                        </div>
                        <p class="text-muted">Pilih menu dan jumlah pesanan untuk melihat ringkasan</p>
                    </div>
                </div>
            </div>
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

    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    .header-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(255, 193, 7, 0.1);
        border-radius: 12px;
        margin-right: 1rem;
    }

    .header-icon i {
        font-size: 1.25rem;
        color: var(--bs-warning);
    }

    /* Form Styles */
    .custom-form .form-label {
        font-weight: 500;
        color: var(--bs-gray-700);
        margin-bottom: 0.5rem;
    }

    .custom-form .form-label i {
        color: var(--bs-warning);
    }

    .custom-form .form-control,
    .custom-form .form-select {
        border-radius: 10px;
        padding: 0.75rem 1rem;
        border: 1px solid rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .custom-form .form-control:hover,
    .custom-form .form-select:hover {
        background-color: #fff9e6;
    }

    .custom-form .form-control:focus,
    .custom-form .form-select:focus {
        border-color: var(--bs-warning);
        box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
    }

    /* Button Styles */
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .btn-warning {
        color: #fff;
        background-color: var(--bs-warning);
        border-color: var(--bs-warning);
    }

    .btn-warning:hover {
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
    }

    /* Summary Card Styles */
    .summary-card {
        background: linear-gradient(to bottom right, #fff, #fff9e6);
    }

    .empty-summary {
        padding: 2rem 1rem;
    }

    .summary-icon {
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(255, 193, 7, 0.1);
        border-radius: 50%;
        margin: 0 auto 1.5rem;
    }

    .summary-icon i {
        font-size: 2rem;
        color: var(--bs-warning);
    }

    .empty-summary p {
        font-size: 0.95rem;
        opacity: 0.8;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    // Enable Bootstrap form validation
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>