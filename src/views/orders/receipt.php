<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit();
}

// Include necessary files
require_once '../../models/Order.php';
require_once '../../models/Receipt.php';

// Get the order ID from the session or request
$orderId = $_SESSION['order_id'] ?? null;

if ($orderId) {
    $order = new Order();
    $orderDetails = $order->getOrderById($orderId);

    $receipt = new Receipt();
    $receiptDetails = $receipt->generateReceipt($orderId);
} else {
    echo "No order found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Payment Receipt</h1>
        <p>Thank you for your purchase!</p>
        <h2>Order Details</h2>
        <p>Order ID: <?php echo htmlspecialchars($orderDetails['id']); ?></p>
        <p>Product Name: <?php echo htmlspecialchars($orderDetails['product_name']); ?></p>
        <p>Amount: $<?php echo htmlspecialchars($receiptDetails['amount']); ?></p>
        <p>Status: <?php echo htmlspecialchars($orderDetails['status']); ?></p>
        <p>Date: <?php echo htmlspecialchars($receiptDetails['date']); ?></p>
        <a href="/products.php">Continue Shopping</a>
    </div>
</body>
</html>