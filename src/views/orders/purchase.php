<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/Product.php';
require_once '../../models/Order.php';
require_once '../../models/Receipt.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /public/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = $_POST['product_id'];
    $userId = $_SESSION['user_id'];
    
    $order = new Order();
    $order->userId = $userId;
    $order->productId = $productId;
    $order->status = 'Pending';
    
    if ($order->createOrder()) {
        $receipt = new Receipt();
        $receipt->orderId = $order->id;
        $receipt->amount = $_POST['amount']; // Assuming amount is passed in the form
        $receipt->generateReceipt();
        
        header('Location: /public/receipt.php?order_id=' . $order->id);
        exit();
    } else {
        echo "Error processing order.";
    }
}

$product = new Product();
$products = $product->listProducts(); // Assuming this method exists to fetch products
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase</title>
</head>
<body>
    <h1>Purchase Products</h1>
    <form action="" method="POST">
        <select name="product_id" required>
            <?php foreach ($products as $product): ?>
                <option value="<?= $product->id; ?>"><?= $product->name; ?> - $<?= $product->price; ?></option>
            <?php endforeach; ?>
        </select>
        <input type="hidden" name="amount" value="0"> <!-- Set the amount based on selected product -->
        <button type="submit">Purchase</button>
    </form>
</body>
</html>