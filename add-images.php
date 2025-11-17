<?php
require_once 'includes/config.php';

// Update existing products with placeholder images
$products = [
    ['name' => 'Smartphone', 'image' => 'smartphone.jpg'],
    ['name' => 'Laptop', 'image' => 'laptop.jpg'],
    ['name' => 'T-Shirt', 'image' => 'tshirt.jpg'],
    ['name' => 'Jeans', 'image' => 'jeans.jpg'],
    ['name' => 'Coffee Maker', 'image' => 'coffee.jpg'],
    ['name' => 'Blender', 'image' => 'blender.jpg'],
    ['name' => 'Face Cream', 'image' => 'cream.jpg'],
    ['name' => 'Shampoo', 'image' => 'shampoo.jpg']
];

// Add more products with images
$newProducts = [
    ['name' => 'Wireless Earbuds', 'description' => 'High-quality wireless earbuds with noise cancellation', 'price' => 89.99, 'category_id' => 1, 'image' => 'earbuds.jpg', 'stock_quantity' => 45, 'featured' => 1],
    ['name' => 'Gaming Mouse', 'description' => 'Precision gaming mouse with RGB lighting', 'price' => 59.99, 'category_id' => 1, 'image' => 'gaming-mouse.jpg', 'stock_quantity' => 30, 'featured' => 0],
    ['name' => 'Hoodie', 'description' => 'Comfortable cotton hoodie for casual wear', 'price' => 34.99, 'category_id' => 2, 'image' => 'hoodie.jpg', 'stock_quantity' => 60, 'featured' => 0],
    ['name' => 'Sneakers', 'description' => 'Stylish sneakers for everyday use', 'price' => 79.99, 'category_id' => 2, 'image' => 'sneakers.jpg', 'stock_quantity' => 40, 'featured' => 1],
    ['name' => 'Air Fryer', 'description' => 'Digital air fryer for healthy cooking', 'price' => 129.99, 'category_id' => 3, 'image' => 'air-fryer.jpg', 'stock_quantity' => 25, 'featured' => 1],
    ['name' => 'Perfume', 'description' => 'Elegant perfume with long-lasting fragrance', 'price' => 49.99, 'category_id' => 4, 'image' => 'perfume.jpg', 'stock_quantity' => 35, 'featured' => 0]
];

if (isset($_POST['add_images'])) {
    try {
        // Update existing products
        $updateStmt = $pdo->prepare("UPDATE products SET image = ? WHERE name = ?");
        
        foreach ($products as $product) {
            $updateStmt->execute([$product['image'], $product['name']]);
        }
        
        // Add new products
        $insertStmt = $pdo->prepare("
            INSERT INTO products (name, description, price, category_id, image, stock_quantity, featured) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        foreach ($newProducts as $product) {
            // Check if product already exists
            $checkStmt = $pdo->prepare("SELECT id FROM products WHERE name = ?");
            $checkStmt->execute([$product['name']]);
            
            if ($checkStmt->rowCount() == 0) {
                $insertStmt->execute([
                    $product['name'],
                    $product['description'],
                    $product['price'],
                    $product['category_id'],
                    $product['image'],
                    $product['stock_quantity'],
                    $product['featured']
                ]);
            }
        }
        
        $success = "Images added successfully!";
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product Images - ShopEasy</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f4f7fa;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 18px rgba(44,62,80,0.08);
        }
        h1 {
            color: #4a89dc;
            text-align: center;
            margin-bottom: 30px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .btn {
            background: #4a89dc;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
        }
        .btn:hover {
            background: #357ab8;
        }
        .product-list {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .product-list h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .product-list ul {
            list-style: none;
            padding: 0;
        }
        .product-list li {
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
        .product-list li:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Product Images</h1>
        
        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="product-list">
            <h3>Products that will be updated:</h3>
            <ul>
                <?php foreach ($products as $product): ?>
                    <li><?php echo $product['name']; ?> → <?php echo $product['image']; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <div class="product-list">
            <h3>New products that will be added:</h3>
            <ul>
                <?php foreach ($newProducts as $product): ?>
                    <li><?php echo $product['name']; ?> → <?php echo $product['image']; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <form method="post">
            <button type="submit" name="add_images" class="btn">Add Images to Products</button>
        </form>
        
        <div style="margin-top: 30px; text-align: center;">
            <a href="index.php" class="btn">View Homepage</a>
            <a href="pages/products.php" class="btn">View Products</a>
        </div>
    </div>
</body>
</html>
