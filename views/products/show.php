<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="bi bi-eye me-2"></i>Product Details</h4>
    <div class="d-flex gap-2">
        <a href="index.php?action=edit&id=<?= $product['id'] ?>" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="index.php?action=index" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="row g-0">
        <div class="col-md-5 d-flex align-items-center justify-content-center bg-light p-4">
            <?php if ($product['image']): ?>
                <img src="public/uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>"
                     class="img-fluid rounded" style="max-height:450px;object-fit:contain;">
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-image display-1 text-muted opacity-25"></i>
                    <p class="mt-2 text-muted">No image available</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-7">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-3"><?= htmlspecialchars($product['name']) ?></h3>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light">
                            <small class="text-muted d-block mb-1">Wholesale Price</small>
                            <span class="fs-5 fw-semibold">MAD <?= number_format($product['wholesale_price'], 2) ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light">
                            <small class="text-muted d-block mb-1">Selling Price</small>
                            <span class="fs-5 fw-semibold">MAD <?= number_format($product['selling_price'], 2) ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-success bg-opacity-10">
                            <small class="text-muted d-block mb-1">Profit (Rabah)</small>
                            <span class="fs-5 fw-bold text-success">MAD <?= number_format($product['profit'], 2) ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light">
                            <small class="text-muted d-block mb-1">Date Added</small>
                            <span class="fs-6 fw-semibold"><?= date('F d, Y', strtotime($product['created_at'])) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
