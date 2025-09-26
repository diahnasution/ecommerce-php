<?php
session_start();
require_once '../config/database.php';
require_once '../models/Receipt.php';
require_once '../models/Order.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$orderId = $_GET['order_id'] ?? null;

if ($orderId) {
    $order = new Order($db);
    $orderDetails = $order->getOrderById($orderId);

    if ($orderDetails) {
        $receipt = new Receipt($db);
        $receiptDetails = $receipt->generateReceipt($orderId);

        if ($receiptDetails) {
            echo "<h1>Payment Receipt</h1>";
            echo "<p>Order ID: " . htmlspecialchars($receiptDetails['order_id']) . "</p>";
            echo "<p>Amount: $" . htmlspecialchars($receiptDetails['amount']) . "</p>";
            echo "<p>Status: " . htmlspecialchars($orderDetails['status']) . "</p>";
            echo "<p>Thank you for your purchase!</p>";
        } else {
            echo "<p>Error generating receipt.</p>";
        }
    } else {
        echo "<p>Order not found.</p>";
    }
} else {
    echo "<p>No order ID provided.</p>";
}
?>