<?php
session_start();
require_once '../config/database.php';
require_once '../controllers/OrderController.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $orderController = new OrderController();
    $userId = $_SESSION['user_id']; // Assuming user ID is stored in session
    $productId = $_POST['product_id']; // Product ID from the form
    $amount = $_POST['amount']; // Amount from the form

    // Create the order
    $orderId = $orderController->createOrder($userId, $productId, $amount);

    if ($orderId) {
        // Redirect to receipt page
        header("Location: receipt.php?order_id=" . $orderId);
        exit();
    } else {
        echo "Error processing the order.";
    }
} else {
    echo "Invalid request method.";
}
?>