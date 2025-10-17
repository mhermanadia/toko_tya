<?php
// Check if barang exists
if (!isset($barang) || !$barang) {
    echo '<div class="alert alert-danger">Data barang tidak ditemukan</div>';
    exit;
}

// Initialize error array
$errors = isset($errors) ? $errors : [];
?>
<div class="container-fluid px-4">
    <!-- Header Banner -->
    <div class="header-banner mb-4">
        <div class="wave-pattern-top"></div>
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="header-content">
                    <div class="page-title-wrapper">
                        <div class="title-decoration">⚪</div>
                        <h3 class="mb-0 zen-maru text-primary">
                            <span class="japanese-title">メニューを編集</span>
                            <span class="english-title">Edit Menu Sushi</span>
                        </h3>
                        <div class="title-decoration">⚪</div>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="index.php" class="text-decoration-none">
                                    <span class="english-text">Dashboard</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="index.php?controller=Barang" class="text-decoration-none">
                                    <span class="english-text">Menu Sushi</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item active">Edit Menu</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h5 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Error!</h5>
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-book fs-4 me-2" style="color: #D64545;"></i>
                        <h5 class="mb-0 zen-maru">
                            <span class="english-text">Detail Menu</span>
                        </h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form method="post" class="needs-validation" novalidate id="editBarangForm">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <input type="hidden" name="id" value="<?php echo $barang['id_barang']; ?>" />
                        
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <input type="text" 
                                           class="form-control shadow-none border-0 bg-light <?php echo isset($errors['nama_barang']) ? 'is-invalid' : ''; ?>" 
                                           id="nama_barang" 
                                           name="nama_barang" 
                                           value="<?php echo htmlspecialchars($barang['nama_barang']); ?>"
                                           placeholder="Nama Menu Sushi"
                                           required
                                           pattern=".{3,}"
                                           title="Minimal 3 karakter">
                                    <label for="nama_barang">Nama Menu Sushi</label>
                                    <div class="invalid-feedback">
                                        <?php echo isset($errors['nama_barang']) ? $errors['nama_barang'] : 'Nama barang harus diisi (minimal 3 karakter)'; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="number" 
                                           class="form-control shadow-none border-0 bg-light <?php echo isset($errors['harga']) ? 'is-invalid' : ''; ?>" 
                                           id="harga" 
                                           name="harga" 
                                           step="100" 
                                           min="0"
                                           value="<?php echo $barang['harga']; ?>"
                                           placeholder="Harga Menu"
                                           required>
                                    <label for="harga">Harga Menu (Rp)</label>
                                    <div class="invalid-feedback">
                                        <?php echo isset($errors['harga']) ? $errors['harga'] : 'Harga harus diisi dengan angka valid'; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="number" 
                                           class="form-control shadow-none border-0 bg-light <?php echo isset($errors['stok']) ? 'is-invalid' : ''; ?>" 
                                           id="stok" 
                                           name="stok" 
                                           min="0"
                                           value="<?php echo $barang['stok']; ?>"
                                           placeholder="Stok"
                                           required>
                                    <label for="stok">Stok (Porsi)</label>
                                    <div class="invalid-feedback">
                                        <?php echo isset($errors['stok']) ? $errors['stok'] : 'Stok harus diisi dengan angka valid'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="index.php?controller=Barang" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="japanese-pattern-card"></div>
                    <div class="menu-decoration mb-4">
                        <span class="decoration-line"></span>
                        <i class="bi bi-circle-fill"></i>
                        <span class="decoration-line"></span>
                    </div>
                    <h5 class="card-title mb-4 zen-maru text-center">
                        <span class="english-text">Informasi Menu</span>
                    </h5>
                    <div class="mb-4">
                        <div class="text-center mb-3">
                            <small class="text-muted d-block mb-1">ID Menu</small>
                            <strong class="fs-5"><?php echo $barang['id_barang']; ?></strong>
                        </div>
                        <div class="text-center">
                            <small class="text-muted d-block mb-2">Status Stok</small>
                            <?php if($barang['stok'] > 10): ?>
                                <div class="status-badge available d-inline-flex">
                                    <div class="status-icon">⭕</div>
                                    <div class="status-text">
                                        <span class="english">Tersedia</span>
                                    </div>
                                </div>
                            <?php elseif($barang['stok'] > 0): ?>
                                <div class="status-badge limited d-inline-flex">
                                    <div class="status-icon">⚠️</div>
                                    <div class="status-text">
                                        <span class="english">Terbatas</span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="status-badge sold-out d-inline-flex">
                                    <div class="status-icon">❌</div>
                                    <div class="status-text">
                                        <span class="japanese">完売</span>
                                        <span class="english">Habis</span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="alert alert-primary border-0 text-center mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Pastikan semua data sudah benar sebelum menyimpan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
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

.japanese-title {
    display: block;
    font-size: 1.5rem;
    color: var(--primary);
    margin-bottom: 0.25rem;
}

.english-title {
    display: block;
    font-size: 2rem;
    color: var(--text-dark);
}

.japanese-text {
    display: block;
    font-size: 0.9rem;
    color: var(--primary);
    margin-bottom: 0.25rem;
}

.english-text {
    display: block;
    color: var(--text-dark);
}

/* Form Styles */
.form-control {
    transition: all 0.3s ease;
}

.form-control:focus {
    background: white !important;
    box-shadow: 0 0 0 3px rgba(214, 69, 69, 0.1) !important;
}

/* Status Badge Styles */
.status-badge {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 15px;
    transition: all 0.3s ease;
}

.status-badge.available {
    background: rgba(46, 204, 113, 0.1);
}

.status-badge.limited {
    background: rgba(241, 196, 15, 0.1);
}

.status-badge.sold-out {
    background: rgba(231, 76, 60, 0.1);
}

.status-text {
    text-align: center;
}

.status-text .japanese {
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
    font-family: 'Zen Maru Gothic', sans-serif;
}

/* Card Decorations */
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

.menu-decoration {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.decoration-line {
    height: 1px;
    width: 50px;
    background: linear-gradient(90deg, transparent, var(--primary), transparent);
}

.menu-decoration i {
    color: var(--primary);
    font-size: 0.5rem;
}

/* Buttons */
.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
}

.btn-primary {
    background: var(--primary);
    border: none;
}

.btn-primary:hover {
    background: #c13e3e;
}

/* Alert Styles */
.alert {
    border-radius: 15px;
}

.alert-primary {
    background: rgba(214, 69, 69, 0.1);
    color: var(--primary);
}
</style>

<script>
// Form validation
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})()

// Format currency input
document.getElementById('harga').addEventListener('input', function(e) {
    // Remove non-numeric characters
    let value = this.value.replace(/[^\d]/g, '');
    
    // Ensure minimum value
    if (value < 0) value = 0;
    
    // Update input value
    this.value = value;
});

// Confirm before submitting
document.getElementById('editBarangForm').addEventListener('submit', function(e) {
    if (!confirm('Apakah Anda yakin ingin menyimpan perubahan?')) {
        e.preventDefault();
    }
});
</script>