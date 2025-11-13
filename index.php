<?php
// index.php
$controller = $_GET['controller'] ?? 'product';
$action = $_GET['action'] ?? 'index';

// map controller
switch ($controller) {
    case 'product':
        require_once __DIR__ . '/app/controllers/ProductController.php';
        $ctrl = new ProductController();
        break;
    default:
        header('HTTP/1.0 404 Not Found');
        exit('Controller not found');
}

if (!method_exists($ctrl, $action)) {
    header('HTTP/1.0 404 Not Found');
    exit('Action not found');
}

$ctrl->{$action}();
