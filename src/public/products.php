<?php
require_once '../config/database.php';
require_once '../controllers/ProductController.php';

$productController = new ProductController();
$products = $productController->listProducts();

include '../views/layout.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
</head>
<body>
    <h1>Product Listing</h1>
    <div class="product-list">
        <?php if (!empty($products)): ?>
            <ul>
                <?php foreach ($products as $product): ?>
                    <li>
                        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                        <p><?php echo htmlspecialchars($product['description']); ?></p>
                        <p>Price: $<?php echo htmlspecialchars($product['price']); ?></p>
                        <a href="purchase.php?product_id=<?php echo $product['id']; ?>">Buy Now</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No products available.</p>
        <?php endif; ?>
    </div>
</body>
</html>