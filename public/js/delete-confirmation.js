function confirmDelete(id) {
    const confirmDialog = document.createElement('div');
    confirmDialog.className = 'delete-confirmation';
    confirmDialog.innerHTML = `
        <div class="confirmation-content">
            <div class="confirmation-icon">
                <i class="bi bi-exclamation-circle"></i>
            </div>
            <h4>確認 Konfirmasi</h4>
            <p class="mb-2">メニューを削除してもよろしいですか？</p>
            <p>Apakah Anda yakin ingin menghapus menu ini?</p>
            <div class="confirmation-buttons">
                <button class="btn btn-outline-secondary" onclick="cancelDelete()">
                    <i class="bi bi-x"></i> キャンセル Cancel
                </button>
                <button class="btn btn-danger" onclick="proceedDelete(${id})">
                    <i class="bi bi-trash"></i> 削除 Hapus
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(confirmDialog);
    setTimeout(() => confirmDialog.classList.add('show'), 10);
}

function cancelDelete() {
    const confirmDialog = document.querySelector('.delete-confirmation');
    if (confirmDialog) {
        confirmDialog.classList.remove('show');
        setTimeout(() => confirmDialog.remove(), 300);
    }
}

function proceedDelete(id) {
    window.location.href = 'index.php?controller=Barang&action=delete&id=' + id;
}

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips if Bootstrap is loaded
    if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function(tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});
