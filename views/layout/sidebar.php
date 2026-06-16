<!-- Sidebar -->
<div class="sidebar d-flex flex-column flex-shrink-0 p-3 text-white" id="sidebar-wrapper">
    <a href="index.php?action=dashboard" class="d-flex align-items-center mb-3 text-white text-decoration-none gap-2">
        <i class="bi bi-box-seam fs-4"></i>
        <span class="fs-5 fw-semibold">Product Manager</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php?action=dashboard" class="nav-link text-white <?= ($_GET['action'] ?? '') === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="index.php?action=index" class="nav-link text-white <?= ($_GET['action'] ?? '') === 'index' ? 'active' : '' ?>">
                <i class="bi bi-list-ul me-2"></i> All Products
            </a>
        </li>
        <li>
            <a href="index.php?action=create" class="nav-link text-white <?= ($_GET['action'] ?? '') === 'create' ? 'active' : '' ?>">
                <i class="bi bi-plus-circle me-2"></i> Add Product
            </a>
        </li>
        <li>
            <a href="index.php?action=sales" class="nav-link text-white <?= ($_GET['action'] ?? '') === 'sales' ? 'active' : '' ?>">
                <i class="bi bi-cart-check me-2"></i> Sales
            </a>
        </li>
    </ul>
    <hr>
    <div class="text-white-50 small d-flex align-items-center justify-content-between">
        <span><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['username'] ?? '') ?></span>
        <a href="index.php?action=logout" class="text-white-50 text-decoration-none small" onclick="return confirm('Logout?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>
