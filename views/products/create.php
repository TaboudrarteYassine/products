<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php $old = $_SESSION['old'] ?? []; unset($_SESSION['old']); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="bi bi-plus-circle me-2"></i>Add Product</h4>
    <a href="index.php?action=index" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data" class="row g-4" novalidate>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter product name"
                       value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Product Image</label>
                <input type="file" name="image" class="form-control form-control-lg" id="imageInput" accept="image/*">
                <small class="text-muted">Allowed: JPG, PNG, GIF, WEBP (max 2MB)</small>
                <div class="mt-2" id="imagePreview">
                    <img id="imagePreviewImg" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='250' height='250' viewBox='0 0 250 250'%3E%3Crect fill='%23f8f9fa' width='250' height='250'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23adb5bd' font-size='18' font-family='sans-serif'%3ENo Image%3C/text%3E%3C/svg%3E"
                         alt="Preview" class="rounded border" style="width:250px;height:250px;object-fit:cover;">
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Wholesale Price (Prix de Gros) <span class="text-danger">*</span></label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text">MAD</span>
                    <input type="number" step="0.01" min="0" name="wholesale_price" class="form-control" placeholder="0.00"
                           value="<?= htmlspecialchars($old['wholesale_price'] ?? '') ?>" required>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Selling Price (Prix de Vente) <span class="text-danger">*</span></label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text">MAD</span>
                    <input type="number" step="0.01" min="0" name="selling_price" class="form-control" placeholder="0.00"
                           value="<?= htmlspecialchars($old['selling_price'] ?? '') ?>" required>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Profit (Rabah) <span class="text-danger">*</span></label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text">MAD</span>
                    <input type="number" step="0.01" min="0" name="profit" class="form-control" placeholder="0.00"
                           value="<?= htmlspecialchars($old['profit'] ?? '') ?>" required>
                </div>
            </div>

            <div class="col-12">
                <hr class="my-2">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-save me-1"></i> Save Product
                    </button>
                    <a href="index.php?action=index" class="btn btn-outline-secondary btn-lg px-4">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
