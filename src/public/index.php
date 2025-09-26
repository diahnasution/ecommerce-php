<?php
require_once '../config/database.php';
require_once '../controllers/AuthController.php';
require_once '../controllers/ProductController.php';
require_once '../controllers/OrderController.php';
require_once '../controllers/ReceiptController.php';

session_start();

$authController = new AuthController();
$productController = new ProductController();
$orderController = new OrderController();
$receiptController = new ReceiptController();

$requestUri = $_SERVER['REQUEST_URI'];

switch ($requestUri) {
    case '/login':
        $authController->login();
        break;
    case '/logout':
        $authController->logout();
        break;
    case '/products':
        $productController->listProducts();
        break;
    case '/purchase':
        $orderController->createOrder();
        break;
    case '/receipt':
        $receiptController->generateReceipt();
        break;
    default:
        // Load the main page or a 404 page
        echo "Welcome to the E-commerce Website!";
        break;
}
?>