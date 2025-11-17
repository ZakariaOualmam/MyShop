<?php
require_once '../includes/config.php';

echo "<h2>Adding Images to Products</h2>";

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

try {
    // Update existing products
    $updateStmt = $pdo->prepare("UPDATE products SET image = ? WHERE name = ?");
    
    foreach ($products as $product) {
        $updateStmt->execute([$product['image'], $product['name']]);
        echo "Updated product: {$product['name']} with image: {$product['image']}<br>";
    }
    
    // Add more products with images
    $newProducts = [
        ['name' => 'Wireless Earbuds', 'description' => 'High-quality wireless earbuds with noise cancellation', 'price' => 89.99, 'category_id' => 1, 'image' => 'earbuds.jpg', 'stock_quantity' => 45, 'featured' => 1],
        ['name' => 'Gaming Mouse', 'description' => 'Precision gaming mouse with RGB lighting', 'price' => 59.99, 'category_id' => 1, 'image' => 'gaming-mouse.jpg', 'stock_quantity' => 30, 'featured' => 0],
        ['name' => 'Hoodie', 'description' => 'Comfortable cotton hoodie for casual wear', 'price' => 34.99, 'category_id' => 2, 'image' => 'hoodie.jpg', 'stock_quantity' => 60, 'featured' => 0],
        ['name' => 'Sneakers', 'description' => 'Stylish sneakers for everyday use', 'price' => 79.99, 'category_id' => 2, 'image' => 'sneakers.jpg', 'stock_quantity' => 40, 'featured' => 1],
        ['name' => 'Air Fryer', 'description' => 'Digital air fryer for healthy cooking', 'price' => 129.99, 'category_id' => 3, 'image' => 'air-fryer.jpg', 'stock_quantity' => 25, 'featured' => 1],
        ['name' => 'Perfume', 'description' => 'Elegant perfume with long-lasting fragrance', 'price' => 49.99, 'category_id' => 4, 'image' => 'perfume.jpg', 'stock_quantity' => 35, 'featured' => 0]
    ];
    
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
            echo "Added new product: {$product['name']}<br>";
        } else {
            echo "Product already exists: {$product['name']}<br>";
        }
    }
    
    echo "<h3>Success!</h3>";
    echo "<p>All products now have image references. The images will show placeholder images until real images are uploaded.</p>";
    echo "<p><a href='../index.php'>View Homepage</a> | <a href='../pages/products.php'>View Products</a></p>";
    
} catch (PDOException $e) {
    echo "<h3>Error</h3>";
    echo "<p>Database error: " . $e->getMessage() . "</p>";
}
?>
