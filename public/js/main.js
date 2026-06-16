/**
 * Product Management System – Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
    const productContainer = document.getElementById('productContainer');

    // ----------------------------------------------------------
    // Image preview (works on create + edit pages)
    // ----------------------------------------------------------
    var imageInput = document.getElementById('imageInput');
    var imagePreview = document.getElementById('imagePreviewImg') || document.getElementById('imagePreview');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function () {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // ----------------------------------------------------------
    // Auto-dismiss alerts after 5 seconds
    // ----------------------------------------------------------
    var alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // ----------------------------------------------------------
    // Product List Page
    // ----------------------------------------------------------
    if (productContainer) {
    let currentPage = 1;
    let currentSearch = '';
    let deleteId = null;
    let searchTimeout = null;

    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    const clearBtn = document.getElementById('clearBtn');
    const loadingSpinner = document.getElementById('loadingSpinner');

    // ----------------------------------------------------------
    // Load products via AJAX
    // ----------------------------------------------------------
    function loadProducts(page, search) {
        loadingSpinner.style.display = 'block';
        productContainer.innerHTML = '';

        const params = new URLSearchParams({ action: 'ajax_list', page: page });
        if (search) params.set('search', search);

        fetch('index.php?' + params.toString())
            .then(function (r) { return r.json(); })
            .then(function (data) {
                loadingSpinner.style.display = 'none';
                renderProducts(data);
            })
            .catch(function () {
                loadingSpinner.style.display = 'none';
                productContainer.innerHTML =
                    '<div class="alert alert-danger">Failed to load products.</div>';
            });
    }

    // ----------------------------------------------------------
    // Render products, pagination, empty state
    // ----------------------------------------------------------
    function renderProducts(data) {
        if (data.products.length === 0) {
            productContainer.innerHTML =
                '<div class="card border-0 shadow-sm">' +
                    '<div class="card-body text-center py-5">' +
                        '<i class="bi bi-inbox display-4 text-muted opacity-25"></i>' +
                        '<p class="mt-3 text-muted">No products found.</p>' +
                        '<a href="index.php?action=create" class="btn btn-primary btn-sm">' +
                            '<i class="bi bi-plus-circle me-1"></i> Add Your First Product' +
                        '</a>' +
                    '</div>' +
                '</div>';
            return;
        }

        var html = '';

        // Desktop table
        html += '<div class="card border-0 shadow-sm d-none d-md-block">' +
                    '<div class="table-responsive">' +
                        '<table class="table table-hover align-middle mb-0">' +
                            '<thead class="table-light">' +
                                '<tr>' +
                                    '<th style="width:100px;">Image</th>' +
                                    '<th>Product Name</th>' +
                                    '<th>Wholesale Price</th>' +
                                    '<th>Selling Price</th>' +
                                    '<th>Profit</th>' +
                                    '<th>Date Added</th>' +
                                    '<th style="width:140px;">Actions</th>' +
                                '</tr>' +
                            '</thead>' +
                            '<tbody>';

        data.products.forEach(function (p) {
            var imgHtml = p.image
                ? '<img src="public/uploads/' + escapeHtml(p.image) + '" alt="' + escapeHtml(p.name) + '" class="rounded" style="width:80px;height:80px;object-fit:cover;">'
                : '<div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:80px;height:80px;"><i class="bi bi-image fs-3 text-muted"></i></div>';

            html += '<tr>' +
                        '<td>' + imgHtml + '</td>' +
                        '<td class="fw-semibold">' + escapeHtml(p.name) + '</td>' +
                        '<td>MAD ' + formatPrice(p.wholesale_price) + '</td>' +
                        '<td>MAD ' + formatPrice(p.selling_price) + '</td>' +
                        '<td><span class="badge bg-success bg-opacity-10 text-success px-3 py-2">MAD ' + formatPrice(p.profit) + '</span></td>' +
                        '<td class="text-muted small">' + formatDate(p.created_at) + '</td>' +
                        '<td>' +
                            '<div class="btn-group btn-group-sm">' +
                                '<a href="index.php?action=show&id=' + p.id + '" class="btn btn-outline-info" title="View"><i class="bi bi-eye"></i></a>' +
                                '<a href="index.php?action=edit&id=' + p.id + '" class="btn btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>' +
                                '<button type="button" class="btn btn-outline-danger btn-delete" title="Delete" data-id="' + p.id + '" data-name="' + escapeHtml(p.name) + '"><i class="bi bi-trash"></i></button>' +
                            '</div>' +
                        '</td>' +
                    '</tr>';
        });

        html += '</tbody></table></div></div>';

        // Mobile cards
        html += '<div class="d-md-none">';
        data.products.forEach(function (p) {
            var imgHtml = p.image
                ? '<img src="public/uploads/' + escapeHtml(p.image) + '" alt="' + escapeHtml(p.name) + '" class="rounded" style="width:100px;height:100px;object-fit:cover;">'
                : '<div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:100px;height:100px;"><i class="bi bi-image fs-1 text-muted"></i></div>';

            html += '<div class="card border-0 shadow-sm mb-3">' +
                        '<div class="card-body">' +
                            '<div class="d-flex gap-3">' +
                                imgHtml +
                                '<div class="flex-grow-1">' +
                                    '<h6 class="mb-1 fw-semibold">' + escapeHtml(p.name) + '</h6>' +
                                    '<small class="text-muted">Added ' + formatDate(p.created_at) + '</small>' +
                                    '<div class="d-flex flex-wrap gap-2 mt-2">' +
                                        '<span class="small bg-light px-2 py-1 rounded">W: MAD ' + formatPrice(p.wholesale_price) + '</span>' +
                                        '<span class="small bg-light px-2 py-1 rounded">S: MAD ' + formatPrice(p.selling_price) + '</span>' +
                                        '<span class="badge bg-success bg-opacity-10 text-success px-2 py-1">P: MAD ' + formatPrice(p.profit) + '</span>' +
                                    '</div>' +
                                    '<div class="mt-2 d-flex gap-1">' +
                                        '<a href="index.php?action=show&id=' + p.id + '" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>' +
                                        '<a href="index.php?action=edit&id=' + p.id + '" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>' +
                                        '<button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="' + p.id + '" data-name="' + escapeHtml(p.name) + '"><i class="bi bi-trash"></i></button>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>';
        });
        html += '</div>';

        // Pagination
        if (data.pages > 1) {
            html += '<nav class="mt-4"><ul class="pagination justify-content-center">';

            // Prev
            html += '<li class="page-item' + (data.page <= 1 ? ' disabled' : '') + '">' +
                        '<button class="page-link page-nav" data-page="' + (data.page - 1) + '"><i class="bi bi-chevron-left"></i></button>' +
                    '</li>';

            for (var i = 1; i <= data.pages; i++) {
                html += '<li class="page-item' + (i === data.page ? ' active' : '') + '">' +
                            '<button class="page-link page-nav" data-page="' + i + '">' + i + '</button>' +
                        '</li>';
            }

            // Next
            html += '<li class="page-item' + (data.page >= data.pages ? ' disabled' : '') + '">' +
                        '<button class="page-link page-nav" data-page="' + (data.page + 1) + '"><i class="bi bi-chevron-right"></i></button>' +
                    '</li>';

            html += '</ul></nav>';
        }

        productContainer.innerHTML = html;

        // Bind pagination clicks
        document.querySelectorAll('.page-nav').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var page = parseInt(this.getAttribute('data-page'));
                if (page < 1 || page > data.pages) return;
                currentPage = page;
                loadProducts(currentPage, currentSearch);
            });
        });

        // Bind delete buttons
        document.querySelectorAll('.btn-delete').forEach(function (btn) {
            btn.addEventListener('click', function () {
                deleteId = this.getAttribute('data-id');
                var name = this.getAttribute('data-name');
                document.getElementById('deleteProductName').textContent = name;
                var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
                modal.show();
            });
        });
    }

    // ----------------------------------------------------------
    // AJAX delete
    // ----------------------------------------------------------
    document.getElementById('deleteConfirmBtn').addEventListener('click', function () {
        if (!deleteId) return;

        var params = new URLSearchParams();
        params.set('id', deleteId);

        fetch('index.php?action=ajax_delete', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: params.toString()
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            var modal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
            modal.hide();
            deleteId = null;

            // Show flash
            showFlash(data.success ? 'success' : 'danger', data.message);

            // Reload list
            currentPage = 1;
            loadProducts(currentPage, currentSearch);
        })
        .catch(function () {
            var modal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
            modal.hide();
            showFlash('danger', 'Delete failed. Please try again.');
        });
    });

    // ----------------------------------------------------------
    // Search handlers
    // ----------------------------------------------------------
    function doSearch() {
        currentSearch = searchInput.value.trim();
        currentPage = 1;
        clearBtn.style.display = currentSearch ? 'inline-block' : 'none';
        loadProducts(currentPage, currentSearch);
    }

    searchBtn.addEventListener('click', doSearch);

    searchInput.addEventListener('keyup', function (e) {
        if (e.key === 'Enter') {
            doSearch();
            return;
        }
        if (searchTimeout) clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function () {
            currentSearch = searchInput.value.trim();
            currentPage = 1;
            clearBtn.style.display = currentSearch ? 'inline-block' : 'none';
            loadProducts(currentPage, currentSearch);
        }, 400);
    });

    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        currentSearch = '';
        currentPage = 1;
        clearBtn.style.display = 'none';
        loadProducts(currentPage, currentSearch);
    });

    // ----------------------------------------------------------
    // Initial load
    // ----------------------------------------------------------
    loadProducts(1, '');

    } // end product list page

    // Helpers (shared between product list and sales)
    function escapeHtml(str) {
        if (!str) return '';
        var d = document.createElement('div');
        d.appendChild(document.createTextNode(str));
        return d.innerHTML;
    }

    function formatPrice(val) {
        return parseFloat(val).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function formatDate(dateStr) {
        var d = new Date(dateStr.replace(' ', 'T'));
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear();
    }

    function showFlash(type, message) {
        var icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        var html = '<div class="alert alert-' + type + ' alert-dismissible fade show d-flex align-items-center gap-2" role="alert">' +
                        '<i class="bi ' + icon + ' fs-5"></i>' +
                        '<span>' + escapeHtml(message) + '</span>' +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>';

        var container = document.querySelector('.container-fluid');
        if (container) {
            container.insertAdjacentHTML('afterbegin', html);
            setTimeout(function () {
                var alert = container.querySelector('.alert');
                if (alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        }
    }

    // ==========================================================
    // SALES PAGE
    // ==========================================================
    var salesContainer = document.getElementById('salesContainer');
    if (salesContainer) {
        var salesLoading = document.getElementById('salesLoading');
        var monthlyTotal = document.getElementById('monthlyTotal');
        var saleForm = document.getElementById('saleForm');
        var saleProduct = document.getElementById('saleProduct');
        var saleQuantity = document.getElementById('saleQuantity');
        var saleResult = document.getElementById('saleResult');
        var prevMonth = document.getElementById('prevMonth');
        var nextMonth = document.getElementById('nextMonth');
        var currentMonthLabel = document.getElementById('currentMonthLabel');

        var now = new Date();
        var viewYear = now.getFullYear();
        var viewMonth = now.getMonth() + 1; // 1-based

        var monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        function updateMonthLabel() {
            currentMonthLabel.innerHTML = '<i class="bi bi-calendar3 me-1"></i> ' + monthNames[viewMonth - 1] + ' ' + viewYear;
            nextMonth.disabled = (viewYear === now.getFullYear() && viewMonth === now.getMonth() + 1);
        }

        // Load monthly sales
        function loadSales() {
            salesLoading.style.display = 'block';
            salesContainer.innerHTML = '';

            fetch('index.php?action=ajax_sales_list&year=' + viewYear + '&month=' + viewMonth)
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    salesLoading.style.display = 'none';
                    monthlyTotal.textContent = 'MAD ' + formatPrice(data.total);
                    renderSales(data.sales);
                })
                .catch(function () {
                    salesLoading.style.display = 'none';
                    salesContainer.innerHTML = '<div class="alert alert-danger m-3">Failed to load sales.</div>';
                });
        }

        prevMonth.addEventListener('click', function () {
            viewMonth--;
            if (viewMonth < 1) { viewMonth = 12; viewYear--; }
            updateMonthLabel();
            loadSales();
        });

        nextMonth.addEventListener('click', function () {
            if (viewYear === now.getFullYear() && viewMonth === now.getMonth() + 1) return;
            viewMonth++;
            if (viewMonth > 12) { viewMonth = 1; viewYear++; }
            updateMonthLabel();
            loadSales();
        });

        updateMonthLabel();

        function renderSales(sales) {
            if (sales.length === 0) {
                salesContainer.innerHTML =
                    '<div class="text-center py-5 text-muted">' +
                        '<i class="bi bi-inbox display-5 opacity-25"></i>' +
                        '<p class="mt-2">No sales recorded this month yet.</p>' +
                    '</div>';
                return;
            }

            var html = '<div class="table-responsive"><table class="table table-hover align-middle mb-0">' +
                        '<thead class="table-light">' +
                            '<tr>' +
                                '<th style="width:60px;">Image</th>' +
                                '<th>Product</th>' +
                                '<th>Qty</th>' +
                                '<th>Unit Profit</th>' +
                                '<th>Total Profit</th>' +
                                '<th>Date</th>' +
                                '<th style="width:60px;"></th>' +
                            '</tr>' +
                        '</thead><tbody>';

            sales.forEach(function (s) {
                var img = s.image
                    ? '<img src="public/uploads/' + escapeHtml(s.image) + '" alt="' + escapeHtml(s.name) + '" class="rounded" style="width:45px;height:45px;object-fit:cover;">'
                    : '<div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:45px;height:45px;"><i class="bi bi-image text-muted"></i></div>';

                html += '<tr>' +
                            '<td>' + img + '</td>' +
                            '<td class="fw-semibold">' + escapeHtml(s.name) + '</td>' +
                            '<td>' + s.quantity + '</td>' +
                            '<td>MAD ' + formatPrice(s.profit) + '</td>' +
                            '<td class="fw-bold text-success">MAD ' + formatPrice(s.total_profit) + '</td>' +
                            '<td class="small text-muted">' + formatDate(s.sold_at) + '</td>' +
                            '<td>' +
                                '<button class="btn btn-sm btn-outline-danger btn-del-sale" data-id="' + s.id + '">' +
                                    '<i class="bi bi-trash"></i>' +
                                '</button>' +
                            '</td>' +
                        '</tr>';
            });

            html += '</tbody></table></div>';
            salesContainer.innerHTML = html;

            // Bind delete buttons
            document.querySelectorAll('.btn-del-sale').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var id = this.getAttribute('data-id');
                    if (confirm('Delete this sale record?')) {
                        var params = new URLSearchParams();
                        params.set('id', id);
                        fetch('index.php?action=ajax_sales_delete', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: params.toString()
                        })
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            showFlash(data.success ? 'success' : 'danger', data.message);
                            loadSales();
                        });
                    }
                });
            });
        }

        // Record sale form
        saleForm.addEventListener('submit', function (e) {
            e.preventDefault();

            var pid = saleProduct.value;
            var qty = saleQuantity.value;

            if (!pid) {
                saleResult.innerHTML = '<div class="alert alert-danger py-2 mb-0">Please select a product.</div>';
                saleResult.style.display = 'block';
                return;
            }

            var params = new URLSearchParams();
            params.set('product_id', pid);
            params.set('quantity', qty);

            fetch('index.php?action=ajax_sales_create', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: params.toString()
            })
            .then(function (r) {
                return r.json().catch(function () {
                    return { success: false, message: 'Invalid server response.' };
                });
            })
            .then(function (data) {
                if (data.success) {
                    saleResult.innerHTML = '<div class="alert alert-success py-2 mb-0">' +
                        '<i class="bi bi-check-circle me-1"></i> ' + escapeHtml(data.message) +
                        ' (+MAD ' + formatPrice(data.profit) + ' profit)</div>';
                    saleForm.reset();
                    saleQuantity.value = 1;
                    loadSales();
                } else {
                    saleResult.innerHTML = '<div class="alert alert-danger py-2 mb-0">' + escapeHtml(data.message) + '</div>';
                }
                saleResult.style.display = 'block';
                setTimeout(function () { saleResult.style.display = 'none'; }, 5000);
            })
            .catch(function (err) {
                saleResult.innerHTML = '<div class="alert alert-danger py-2 mb-0">Failed to record sale.</div>';
                saleResult.style.display = 'block';
            });
        });

        // Initial load
        loadSales();
    }

    // ==========================================================
    // DASHBOARD CHARTS
    // ==========================================================
    var profitChartCanvas = document.getElementById('profitTrendChart');
    if (profitChartCanvas) {
        var trendLoading = document.getElementById('trendLoading');
        var topLoading = document.getElementById('topLoading');
        var dynamicStats = document.getElementById('dynamicStats');
        var topTable = document.getElementById('topProductsTable');

        fetch('index.php?action=ajax_sales_stats')
            .then(function (r) { return r.json(); })
            .then(function (data) {
                trendLoading.style.display = 'none';
                topLoading.style.display = 'none';

                // Dynamic stat cards
                var itemsSold = data.itemsSold || 0;
                var bestLabel = '—';
                var bestTotal = 0;
                if (data.bestMonth) {
                    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                    bestLabel = months[data.bestMonth.mo - 1] + ' ' + data.bestMonth.yr;
                    bestTotal = parseFloat(data.bestMonth.total);
                }
                dynamicStats.innerHTML =
                    '<div class="col-md-6 col-lg-4 col-xl-3">' +
                        '<div class="card border-0 shadow-sm stat-card accent-danger">' +
                            '<div class="card-body">' +
                                '<p class="stat-label mb-1">Items Sold This Month</p>' +
                                '<div class="d-flex justify-content-between align-items-end">' +
                                    '<h3 class="stat-value mb-0">' + itemsSold + '</h3>' +
                                    '<div class="stat-icon bg-danger-subtle">' +
                                        '<i class="bi bi-bag-check fs-4 text-danger"></i>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                    '<div class="col-md-6 col-lg-4 col-xl-3">' +
                        '<div class="card border-0 shadow-sm stat-card accent-warning">' +
                            '<div class="card-body">' +
                                '<p class="stat-label mb-1">Best Month Ever</p>' +
                                '<div class="d-flex justify-content-between align-items-end">' +
                                    '<div>' +
                                        '<h3 class="stat-value mb-0">' + bestLabel + '</h3>' +
                                        '<span class="text-success fw-bold small">MAD ' + formatPrice(bestTotal) + '</span>' +
                                    '</div>' +
                                    '<div class="stat-icon bg-warning-subtle">' +
                                        '<i class="bi bi-trophy fs-4 text-warning"></i>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>';

                // Profit trend chart
                var trendLabels = [];
                var trendData = [];
                data.trend.forEach(function (t) {
                    trendLabels.push(t.label);
                    trendData.push(t.total);
                });
                new Chart(profitChartCanvas, {
                    type: 'bar',
                    data: {
                        labels: trendLabels,
                        datasets: [{
                            label: 'Profit (MAD)',
                            data: trendData,
                            backgroundColor: 'rgba(59, 130, 246, 0.6)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 1,
                            borderRadius: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { callback: function (v) { return 'MAD ' + v.toFixed(0); } }
                            }
                        }
                    }
                });

                // Top products doughnut
                var topLabels = [];
                var topData = [];
                var topColors = ['#3b82f6','#ef4444','#f59e0b','#10b981','#8b5cf6'];
                (data.topProducts || []).forEach(function (p, i) {
                    topLabels.push(p.name);
                    topData.push(parseFloat(p.total_profit));
                });

                if (topData.length === 0) {
                    document.getElementById('topProductsChart').parentElement.innerHTML =
                        '<div class="text-center py-5 text-muted"><i class="bi bi-inbox display-5 opacity-25"></i><p class="mt-2">No sales data yet.</p></div>';
                } else {
                    new Chart(document.getElementById('topProductsChart'), {
                        type: 'doughnut',
                        data: {
                            labels: topLabels,
                            datasets: [{
                                data: topData,
                                backgroundColor: topColors.slice(0, topData.length),
                                borderWidth: 2,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: { boxWidth: 12, padding: 8, font: { size: 11 } }
                                }
                            }
                        }
                    });
                }

                // Top products table
                if (data.topProducts && data.topProducts.length > 0) {
                    var thtml = '<div class="table-responsive"><table class="table table-hover align-middle mb-0">' +
                        '<thead class="table-light"><tr>' +
                            '<th>#</th><th style="width:50px;">Image</th><th>Product</th><th>Qty Sold</th><th>Unit Profit</th><th>Total Profit</th>' +
                        '</tr></thead><tbody>';
                    data.topProducts.forEach(function (p, i) {
                        var img = p.image
                            ? '<img src="public/uploads/' + escapeHtml(p.image) + '" alt="" class="rounded" style="width:40px;height:40px;object-fit:cover;">'
                            : '<div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:40px;height:40px;"><i class="bi bi-image text-muted"></i></div>';
                        thtml += '<tr>' +
                            '<td class="fw-bold text-muted">' + (i + 1) + '</td>' +
                            '<td>' + img + '</td>' +
                            '<td class="fw-semibold">' + escapeHtml(p.name) + '</td>' +
                            '<td>' + p.total_qty + '</td>' +
                            '<td>MAD ' + formatPrice(p.unit_profit) + '</td>' +
                            '<td class="fw-bold text-success">MAD ' + formatPrice(p.total_profit) + '</td>' +
                        '</tr>';
                    });
                    thtml += '</tbody></table></div>';
                    topTable.innerHTML = thtml;
                } else {
                    topTable.innerHTML = '<div class="text-center py-4 text-muted">No sales data yet.</div>';
                }
            })
            .catch(function () {
                trendLoading.style.display = 'none';
                topLoading.style.display = 'none';
                dynamicStats.innerHTML = '';
                if (profitChartCanvas.parentElement) {
                    profitChartCanvas.parentElement.innerHTML = '<div class="text-center py-5 text-muted">Could not load charts.</div>';
                }
            });
    }
});
