<?php $avgProfit = $stats['total_products'] > 0 ? $stats['total_profit'] / $stats['total_products'] : 0; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="dashboard-title"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h4>
</div>

<!-- Stat Cards -->
<div class="row g-4">
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm stat-card accent-primary">
            <div class="card-body">
                <p class="stat-label mb-1">Total Products</p>
                <div class="d-flex justify-content-between align-items-end">
                    <h3 class="stat-value mb-0"><?= $stats['total_products'] ?></h3>
                    <div class="stat-icon bg-primary-subtle">
                        <i class="bi bi-box-seam fs-4 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm stat-card accent-success">
            <div class="card-body">
                <p class="stat-label mb-1">Selling Value</p>
                <div class="d-flex justify-content-between align-items-end">
                    <h3 class="stat-value mb-0">MAD <?= number_format($stats['total_selling'], 2) ?></h3>
                    <div class="stat-icon bg-success-subtle">
                        <i class="bi bi-currency-dollar fs-4 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm stat-card accent-warning">
            <div class="card-body">
                <p class="stat-label mb-1">Wholesale Value</p>
                <div class="d-flex justify-content-between align-items-end">
                    <h3 class="stat-value mb-0">MAD <?= number_format($stats['total_wholesale'], 2) ?></h3>
                    <div class="stat-icon bg-warning-subtle">
                        <i class="bi bi-truck fs-4 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm stat-card accent-info">
            <div class="card-body">
                <p class="stat-label mb-1">Total Profit</p>
                <div class="d-flex justify-content-between align-items-end">
                    <h3 class="stat-value mb-0">MAD <?= number_format($stats['total_profit'], 2) ?></h3>
                    <div class="stat-icon bg-info-subtle">
                        <i class="bi bi-graph-up-arrow fs-4 text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm stat-card accent-secondary">
            <div class="card-body">
                <p class="stat-label mb-1">Avg Profit / Product</p>
                <div class="d-flex justify-content-between align-items-end">
                    <h3 class="stat-value mb-0">MAD <?= number_format($avgProfit, 2) ?></h3>
                    <div class="stat-icon bg-secondary-subtle">
                        <i class="bi bi-calculator fs-4 text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm stat-card accent-success" id="monthlyStatCard">
            <div class="card-body">
                <p class="stat-label mb-1">This Month Sales Profit</p>
                <div class="d-flex justify-content-between align-items-end">
                    <h3 class="stat-value mb-0 text-success">MAD <?= number_format($monthlyProfit, 2) ?></h3>
                    <div class="stat-icon bg-success-subtle">
                        <i class="bi bi-cart-check fs-4 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dynamic Stat Row (loaded via AJAX) -->
<div class="row g-4 mt-2" id="dynamicStats"></div>

<!-- Charts Row -->
<div class="row g-4 mt-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm chart-card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-bar-chart-line me-2"></i>Monthly Profit Trend</h5>
            </div>
            <div class="card-body">
                <canvas id="profitTrendChart" height="280"></canvas>
                <div id="trendLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm chart-card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Top Products</h5>
            </div>
            <div class="card-body">
                <canvas id="topProductsChart" height="280"></canvas>
                <div id="topLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Top Products Table -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm chart-card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-trophy me-2"></i>Best Selling Products</h5>
            </div>
            <div class="card-body p-0" id="topProductsTable">
                <div class="text-center py-4 text-muted">Loading...</div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
