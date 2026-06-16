<?php

class SaleController
{
    private Sale $sale;
    private Product $product;

    public function __construct()
    {
        $this->sale    = new Sale();
        $this->product = new Product();
    }

    // ----------------------------------------------------------
    // Show monthly sales page
    // ----------------------------------------------------------
    public function index(): void
    {
        $year  = (int) ($_GET['year']  ?? date('Y'));
        $month = (int) ($_GET['month'] ?? date('m'));
        $allProducts = $this->product->getAll(1, 9999, '')['products'];
        require_once __DIR__ . '/../views/sales/index.php';
    }

    // ----------------------------------------------------------
    // AJAX – list this month's sales as JSON
    // ----------------------------------------------------------
    public function ajaxList(): void
    {
        $year  = (int) ($_GET['year']  ?? date('Y'));
        $month = (int) ($_GET['month'] ?? date('m'));

        try {
            $sales = $this->sale->getAllByMonth($year, $month);
            $total = $this->sale->getMonthlyTotal($year, $month);
        } catch (PDOException $e) {
            $sales = [];
            $total = 0;
        }

        header('Content-Type: application/json');
        echo json_encode([
            'sales' => $sales,
            'total' => $total,
            'year'  => $year,
            'month' => $month,
        ]);
        exit;
    }

    // ----------------------------------------------------------
    // AJAX – record a new sale
    // ----------------------------------------------------------
    public function ajaxCreate(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity  = max(1, (int) ($_POST['quantity'] ?? 1));

        // Verify product exists
        $product = $this->product->getById($productId);
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found.']);
            exit;
        }

        try {
            $this->sale->create($productId, $quantity);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
            exit;
        }

        echo json_encode([
            'success' => true,
            'message' => 'Sale recorded successfully!',
            'profit'  => (float) $product['profit'] * $quantity,
        ]);
        exit;
    }

    // ----------------------------------------------------------
    // AJAX – delete a sale record
    // ----------------------------------------------------------
    public function ajaxDelete(): void
    {
        $id   = (int) ($_POST['id'] ?? 0);
        $sale = $this->sale->getById($id);

        if (!$sale) {
            echo json_encode(['success' => false, 'message' => 'Sale record not found.']);
            exit;
        }

        $this->sale->delete($id);
        echo json_encode(['success' => true, 'message' => 'Sale record deleted.']);
        exit;
    }

    // ----------------------------------------------------------
    // AJAX – dashboard statistics & chart data
    // ----------------------------------------------------------
    public function ajaxStats(): void
    {
        try {
            $trend        = $this->sale->getMonthlyProfitTrend(12);
            $topProducts  = $this->sale->getTopProducts(5);
            $itemsSold    = $this->sale->getTotalItemsSoldThisMonth();
            $bestMonth    = $this->sale->getBestMonth();
        } catch (PDOException $e) {
            $trend       = [];
            $topProducts = [];
            $itemsSold   = 0;
            $bestMonth   = null;
        }

        header('Content-Type: application/json');
        echo json_encode([
            'trend'       => $trend,
            'topProducts' => $topProducts,
            'itemsSold'   => $itemsSold,
            'bestMonth'   => $bestMonth,
        ]);
        exit;
    }
}
