<?php
require_once '../../models/Product.php';

$productController = new ProductController();
$products = $productController->listProducts();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <?php include '../layout.php'; ?>
    
    <h1>Available Products</h1>
    <div class="product-list">
        <?php if (count($products) > 0): ?>
            <ul>
                <?php foreach ($products as $product): ?>
                    <li>
                        <h2><?php echo htmlspecialchars($product->name); ?></h2>
                        <p><?php echo htmlspecialchars($product->description); ?></p>
                        <p>Price: $<?php echo htmlspecialchars($product->price); ?></p>
                        <a href="../../public/purchase.php?product_id=<?php echo $product->id; ?>">Buy Now</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No products available.</p>
        <?php endif; ?>
    </div>
    
    <?php include '../layout.php'; ?>
</body>
</html>