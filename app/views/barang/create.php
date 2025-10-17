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
                            <span class="japanese-title">新しいメニュー</span>
                            <span class="english-title">Tambah Menu Sushi</span>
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
                            <li class="breadcrumb-item active">Tambah Menu</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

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
                    <form method="post" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <input type="text" 
                                           class="form-control shadow-none border-0 bg-light" 
                                           id="nama_barang" 
                                           name="nama_barang" 
                                           placeholder="Nama Menu Sushi"
                                           required>
                                    <label for="nama_barang">Nama Menu Sushi</label>
                                    <div class="invalid-feedback">
                                        Nama kue harus diisi
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="number" 
                                           class="form-control shadow-none border-0 bg-light" 
                                           id="harga" 
                                           name="harga" 
                                           step="100" 
                                           min="0"
                                           placeholder="Harga"
                                           required>
                                    <label for="harga">Harga Menu (Rp)</label>
                                    <div class="invalid-feedback">
                                        Harga harus diisi dengan angka valid
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="number" 
                                           class="form-control shadow-none border-0 bg-light" 
                                           id="stok" 
                                           name="stok" 
                                           min="0"
                                           placeholder="Stok"
                                           required>
                                    <label for="stok">Stok (Porsi)</label>
                                    <div class="invalid-feedback">
                                        Stok harus diisi dengan angka valid
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="index.php?controller=Barang" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Simpan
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
                        <span class="japanese-text d-block mb-2">ガイド</span>
                        <span class="english-text">Panduan Pengisian</span>
                    </h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bi bi-circle-fill me-2 mt-1 text-primary" style="font-size: 0.5rem;"></i>
                            <span>Nama menu sushi harus diisi dengan jelas dan deskriptif</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bi bi-circle-fill me-2 mt-1 text-primary" style="font-size: 0.5rem;"></i>
                            <span>Harga diisi dalam format angka tanpa separator (Contoh: 25000)</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bi bi-circle-fill me-2 mt-1 text-primary" style="font-size: 0.5rem;"></i>
                            <span>Stok diisi dalam satuan porsi dengan minimal 0 porsi</span>
                        </li>
                    </ul>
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
</script>