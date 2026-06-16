<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="bi bi-cart-check me-2"></i>Monthly Sales</h4>
    <div class="d-flex align-items-center gap-2">
        <button id="prevMonth" class="btn btn-outline-secondary btn-sm"><i class="bi bi-chevron-left"></i></button>
        <span id="currentMonthLabel" class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 fs-6">
            <i class="bi bi-calendar3 me-1"></i> <?= date('F Y') ?>
        </span>
        <button id="nextMonth" class="btn btn-outline-secondary btn-sm"><i class="bi bi-chevron-right"></i></button>
    </div>
</div>

<!-- Record Sale Form -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-3"><i class="bi bi-plus-circle me-1"></i> Record a Sale</h5>
        <form id="saleForm" class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Product <span class="text-danger">*</span></label>
                <select id="saleProduct" class="form-select form-select-lg" required>
                    <option value="">-- Select Product --</option>
                    <?php foreach ($allProducts as $p): ?>
                        <option value="<?= $p['id'] ?>" data-profit="<?= $p['profit'] ?>">
                            <?= htmlspecialchars($p['name']) ?> — MAD <?= number_format($p['profit'], 2) ?> profit/unit
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                <input type="number" id="saleQuantity" class="form-control form-control-lg" value="1" min="1" required>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-success btn-lg w-100">
                    <i class="bi bi-check-lg me-1"></i> Record Sale
                </button>
            </div>
        </form>
        <div id="saleResult" class="mt-3" style="display:none;"></div>
    </div>
</div>

<!-- Monthly Sales List -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-semibold mb-0"><i class="bi bi-list-ul me-1"></i> This Month's Sales</h5>
        <span id="monthlyTotal" class="badge bg-success fs-6 px-3 py-2">MAD 0.00</span>
    </div>
    <div class="card-body p-0">
        <!-- Loading -->
        <div id="salesLoading" class="text-center py-4" style="display:none;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
        <!-- Sales container -->
        <div id="salesContainer"></div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
