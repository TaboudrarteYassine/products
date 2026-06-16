<?php
session_start();

spl_autoload_register(function (string $class) {
    $map = [
        'Database'          => __DIR__ . '/config/database.php',
        'Product'           => __DIR__ . '/models/Product.php',
        'Sale'              => __DIR__ . '/models/Sale.php',
        'User'              => __DIR__ . '/models/User.php',
        'ProductController' => __DIR__ . '/controllers/ProductController.php',
        'SaleController'    => __DIR__ . '/controllers/SaleController.php',
        'AuthController'    => __DIR__ . '/controllers/AuthController.php',
    ];
    if (isset($map[$class])) {
        require $map[$class];
    }
});

$publicRoutes = ['login', 'logout'];

$action = $_GET['action'] ?? 'login';

if (!in_array($action, $publicRoutes, true) && empty($_SESSION['user_id'])) {
    header('Location: index.php?action=login');
    exit;
}

$controller  = new ProductController();
$saleCtrl    = new SaleController();
$authCtrl    = new AuthController();

switch ($action) {
    case 'login':
        $authCtrl->login();
        break;
    case 'logout':
        $authCtrl->logout();
        break;
    case 'dashboard':
        $controller->dashboard();
        break;
    case 'index':
        $controller->index();
        break;
    case 'create':
        $controller->create();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'delete':
        $controller->delete();
        break;
    case 'ajax_list':
        $controller->ajaxList();
        break;
    case 'ajax_delete':
        $controller->ajaxDelete();
        break;
    case 'show':
        $controller->show();
        break;
    case 'sales':
        $saleCtrl->index();
        break;
    case 'ajax_sales_list':
        $saleCtrl->ajaxList();
        break;
    case 'ajax_sales_create':
        $saleCtrl->ajaxCreate();
        break;
    case 'ajax_sales_delete':
        $saleCtrl->ajaxDelete();
        break;
    case 'ajax_sales_stats':
        $saleCtrl->ajaxStats();
        break;
    default:
        header('Location: index.php?action=dashboard');
        break;
}
