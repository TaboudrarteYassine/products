<?php

class ProductController
{
    private Product $product;

    public function __construct()
    {
        $this->product = new Product();
    }

    // ----------------------------------------------------------
    // Dashboard – show stats
    // ----------------------------------------------------------
    public function dashboard(): void
    {
        $stats = $this->product->getStats();

        // Monthly sales profit (gracefully handle missing sales table)
        $monthlyProfit = 0;
        try {
            require_once __DIR__ . '/../models/Sale.php';
            $saleModel    = new Sale();
            $monthlyProfit = $saleModel->getMonthlyTotal((int) date('Y'), (int) date('m'));
        } catch (PDOException $e) {
            // Table doesn't exist yet – that's fine
        }

        require_once __DIR__ . '/../views/products/dashboard.php';
    }

    // ----------------------------------------------------------
    // List products with search & pagination
    // ----------------------------------------------------------
    public function index(): void
    {
        $page     = max(1, (int) ($_GET['page'] ?? 1));
        $search   = trim($_GET['search'] ?? '');
        $perPage  = 8;

        $result = $this->product->getAll($page, $perPage, $search);
        $products = $result['products'];
        $total    = $result['total'];
        $pages    = $result['pages'];

        require_once __DIR__ . '/../views/products/index.php';
    }

    // ----------------------------------------------------------
    // Show create form & handle submission
    // ----------------------------------------------------------
    public function create(): void
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name            = trim($_POST['name'] ?? '');
            $wholesale_price = trim($_POST['wholesale_price'] ?? '');
            $selling_price   = trim($_POST['selling_price'] ?? '');
            $profit          = trim($_POST['profit'] ?? '');
            $image           = '';

            // Validation
            if ($name === '') {
                $errors[] = 'Product name is required.';
            }
            if ($wholesale_price === '' || !is_numeric($wholesale_price)) {
                $errors[] = 'A valid wholesale price is required.';
            }
            if ($selling_price === '' || !is_numeric($selling_price)) {
                $errors[] = 'A valid selling price is required.';
            }
            if ($profit === '' || !is_numeric($profit)) {
                $errors[] = 'A valid profit value is required.';
            }

            // Image upload
            if (empty($errors) && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $image = $this->uploadImage($_FILES['image']);
                if ($image === false) {
                    $errors[] = 'Invalid image file. Only JPG, PNG, GIF & WEBP allowed (max 2MB).';
                }
            }

            if (empty($errors)) {
                $this->product->create([
                    'image'           => $image,
                    'name'            => $name,
                    'wholesale_price' => $wholesale_price,
                    'selling_price'   => $selling_price,
                    'profit'          => $profit,
                ]);
                $_SESSION['success'] = 'Product added successfully!';
                header('Location: index.php?action=index');
                exit;
            }

            $_SESSION['errors'] = $errors;
            // Preserve old input
            $_SESSION['old'] = $_POST;
            header('Location: index.php?action=create');
            exit;
        }

        require_once __DIR__ . '/../views/products/create.php';
    }

    // ----------------------------------------------------------
    // Show edit form & handle update
    // ----------------------------------------------------------
    public function edit(): void
    {
        $id      = (int) ($_GET['id'] ?? 0);
        $product = $this->product->getById($id);

        if (!$product) {
            $_SESSION['errors'] = ['Product not found.'];
            header('Location: index.php?action=index');
            exit;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name            = trim($_POST['name'] ?? '');
            $wholesale_price = trim($_POST['wholesale_price'] ?? '');
            $selling_price   = trim($_POST['selling_price'] ?? '');
            $profit          = trim($_POST['profit'] ?? '');
            $image           = $product['image'];

            // Validation
            if ($name === '') {
                $errors[] = 'Product name is required.';
            }
            if ($wholesale_price === '' || !is_numeric($wholesale_price)) {
                $errors[] = 'A valid wholesale price is required.';
            }
            if ($selling_price === '' || !is_numeric($selling_price)) {
                $errors[] = 'A valid selling price is required.';
            }
            if ($profit === '' || !is_numeric($profit)) {
                $errors[] = 'A valid profit value is required.';
            }

            // Image upload (new image replaces old)
            if (empty($errors) && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploaded = $this->uploadImage($_FILES['image']);
                if ($uploaded === false) {
                    $errors[] = 'Invalid image file. Only JPG, PNG, GIF & WEBP allowed (max 2MB).';
                } else {
                    // Delete old image
                    if ($product['image'] && file_exists(__DIR__ . '/../public/uploads/' . $product['image'])) {
                        unlink(__DIR__ . '/../public/uploads/' . $product['image']);
                    }
                    $image = $uploaded;
                }
            }

            if (empty($errors)) {
                $this->product->update($id, [
                    'image'           => $image,
                    'name'            => $name,
                    'wholesale_price' => $wholesale_price,
                    'selling_price'   => $selling_price,
                    'profit'          => $profit,
                ]);
                $_SESSION['success'] = 'Product updated successfully!';
                header('Location: index.php?action=index');
                exit;
            }

            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            header("Location: index.php?action=edit&id=$id");
            exit;
        }

        require_once __DIR__ . '/../views/products/edit.php';
    }

    // ----------------------------------------------------------
    // Delete a product
    // ----------------------------------------------------------
    public function delete(): void
    {
        $id      = (int) ($_GET['id'] ?? 0);
        $product = $this->product->getById($id);

        if ($product) {
            if ($product['image'] && file_exists(__DIR__ . '/../public/uploads/' . $product['image'])) {
                unlink(__DIR__ . '/../public/uploads/' . $product['image']);
            }
            $this->product->delete($id);
            $_SESSION['success'] = 'Product deleted successfully!';
        } else {
            $_SESSION['errors'] = ['Product not found.'];
        }

        header('Location: index.php?action=index');
        exit;
    }

    // ----------------------------------------------------------
    // AJAX – list products as JSON
    // ----------------------------------------------------------
    public function ajaxList(): void
    {
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $search  = trim($_GET['search'] ?? '');
        $perPage = 8;

        $result = $this->product->getAll($page, $perPage, $search);

        header('Content-Type: application/json');
        echo json_encode([
            'products' => $result['products'],
            'total'    => $result['total'],
            'pages'    => $result['pages'],
            'page'     => $result['page'],
            'search'   => $search,
        ]);
        exit;
    }

    // ----------------------------------------------------------
    // AJAX – delete a product
    // ----------------------------------------------------------
    public function ajaxDelete(): void
    {
        $id      = (int) ($_POST['id'] ?? 0);
        $product = $this->product->getById($id);

        if ($product) {
            if ($product['image'] && file_exists(__DIR__ . '/../public/uploads/' . $product['image'])) {
                unlink(__DIR__ . '/../public/uploads/' . $product['image']);
            }
            $this->product->delete($id);
            echo json_encode(['success' => true, 'message' => 'Product deleted successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found.']);
        }
        exit;
    }

    // ----------------------------------------------------------
    // Show product details
    // ----------------------------------------------------------
    public function show(): void
    {
        $id      = (int) ($_GET['id'] ?? 0);
        $product = $this->product->getById($id);

        if (!$product) {
            $_SESSION['errors'] = ['Product not found.'];
            header('Location: index.php?action=index');
            exit;
        }

        require_once __DIR__ . '/../views/products/show.php';
    }

    // ----------------------------------------------------------
    // Helper: upload image file
    // ----------------------------------------------------------
    private function uploadImage(array $file): string|false
    {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize      = 2 * 1024 * 1024; // 2 MB

        if (!in_array($file['type'], $allowedTypes) || $file['size'] > $maxSize) {
            return false;
        }

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('prod_', true) . '.' . $ext;
        $dest     = __DIR__ . '/../public/uploads/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return $filename;
        }

        return false;
    }
}
