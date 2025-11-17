<?php
require_once '../includes/config.php';

// Sample product images data
$productImages = [
    // Electronics
    ['name' => 'Smartphone', 'image' => 'smartphone.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/4a89dc/ffffff?text=Smartphone'],
    ['name' => 'Laptop', 'image' => 'laptop.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/4a89dc/ffffff?text=Laptop'],
    ['name' => 'Tablet', 'image' => 'tablet.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/4a89dc/ffffff?text=Tablet'],
    ['name' => 'Headphones', 'image' => 'headphones.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/4a89dc/ffffff?text=Headphones'],
    ['name' => 'Smartwatch', 'image' => 'smartwatch.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/4a89dc/ffffff?text=Smartwatch'],
    ['name' => 'Camera', 'image' => 'camera.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/4a89dc/ffffff?text=Camera'],
    
    // Clothing
    ['name' => 'T-Shirt', 'image' => 'tshirt.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/e74c3c/ffffff?text=T-Shirt'],
    ['name' => 'Jeans', 'image' => 'jeans.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/e74c3c/ffffff?text=Jeans'],
    ['name' => 'Dress', 'image' => 'dress.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/e74c3c/ffffff?text=Dress'],
    ['name' => 'Shoes', 'image' => 'shoes.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/e74c3c/ffffff?text=Shoes'],
    ['name' => 'Jacket', 'image' => 'jacket.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/e74c3c/ffffff?text=Jacket'],
    ['name' => 'Sweater', 'image' => 'sweater.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/e74c3c/ffffff?text=Sweater'],
    
    // Home & Kitchen
    ['name' => 'Coffee Maker', 'image' => 'coffee.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/27ae60/ffffff?text=Coffee+Maker'],
    ['name' => 'Blender', 'image' => 'blender.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/27ae60/ffffff?text=Blender'],
    ['name' => 'Microwave', 'image' => 'microwave.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/27ae60/ffffff?text=Microwave'],
    ['name' => 'Toaster', 'image' => 'toaster.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/27ae60/ffffff?text=Toaster'],
    ['name' => 'Mixer', 'image' => 'mixer.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/27ae60/ffffff?text=Mixer'],
    ['name' => 'Kettle', 'image' => 'kettle.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/27ae60/ffffff?text=Kettle'],
    
    // Beauty
    ['name' => 'Face Cream', 'image' => 'cream.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/f39c12/ffffff?text=Face+Cream'],
    ['name' => 'Shampoo', 'image' => 'shampoo.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/f39c12/ffffff?text=Shampoo'],
    ['name' => 'Perfume', 'image' => 'perfume.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/f39c12/ffffff?text=Perfume'],
    ['name' => 'Makeup Set', 'image' => 'makeup.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/f39c12/ffffff?text=Makeup+Set'],
    ['name' => 'Hair Dryer', 'image' => 'hair-dryer.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/f39c12/ffffff?text=Hair+Dryer'],
    ['name' => 'Mirror', 'image' => 'mirror.jpg', 'placeholder' => 'https://via.placeholder.com/400x400/f39c12/ffffff?text=Mirror']
];

// Additional products with images
$additionalProducts = [
    // Electronics
    ['name' => 'Wireless Earbuds', 'description' => 'High-quality wireless earbuds with noise cancellation', 'price' => 89.99, 'category_id' => 1, 'image' => 'earbuds.jpg', 'stock_quantity' => 45, 'featured' => 1],
    ['name' => 'Gaming Mouse', 'description' => 'Precision gaming mouse with RGB lighting', 'price' => 59.99, 'category_id' => 1, 'image' => 'gaming-mouse.jpg', 'stock_quantity' => 30, 'featured' => 0],
    ['name' => 'USB-C Cable', 'description' => 'Fast charging USB-C cable, 3ft length', 'price' => 12.99, 'category_id' => 1, 'image' => 'usb-cable.jpg', 'stock_quantity' => 200, 'featured' => 0],
    
    // Clothing
    ['name' => 'Hoodie', 'description' => 'Comfortable cotton hoodie for casual wear', 'price' => 34.99, 'category_id' => 2, 'image' => 'hoodie.jpg', 'stock_quantity' => 60, 'featured' => 0],
    ['name' => 'Sneakers', 'description' => 'Stylish sneakers for everyday use', 'price' => 79.99, 'category_id' => 2, 'image' => 'sneakers.jpg', 'stock_quantity' => 40, 'featured' => 1],
    ['name' => 'Sunglasses', 'description' => 'UV protection sunglasses with modern design', 'price' => 29.99, 'category_id' => 2, 'image' => 'sunglasses.jpg', 'stock_quantity' => 80, 'featured' => 0],
    
    // Home & Kitchen
    ['name' => 'Air Fryer', 'description' => 'Digital air fryer for healthy cooking', 'price' => 129.99, 'category_id' => 3, 'image' => 'air-fryer.jpg', 'stock_quantity' => 25, 'featured' => 1],
    ['name' => 'Food Processor', 'description' => 'Multi-functional food processor for kitchen', 'price' => 89.99, 'category_id' => 3, 'image' => 'food-processor.jpg', 'stock_quantity' => 20, 'featured' => 0],
    ['name' => 'Rice Cooker', 'description' => 'Automatic rice cooker with timer', 'price' => 49.99, 'category_id' => 3, 'image' => 'rice-cooker.jpg', 'stock_quantity' => 35, 'featured' => 0],
    
    // Beauty
    ['name' => 'Electric Razor', 'description' => 'Rechargeable electric razor for men', 'price' => 69.99, 'category_id' => 4, 'image' => 'razor.jpg', 'stock_quantity' => 30, 'featured' => 0],
    ['name' => 'Nail Polish Set', 'description' => 'Professional nail polish set with 12 colors', 'price' => 19.99, 'category_id' => 4, 'image' => 'nail-polish.jpg', 'stock_quantity' => 50, 'featured' => 0],
    ['name' => 'Facial Mask', 'description' => 'Hydrating facial mask pack (10 pieces)', 'price' => 14.99, 'category_id' => 4, 'image' => 'facial-mask.jpg', 'stock_quantity' => 100, 'featured' => 0]
];

// Add additional product images
foreach ($additionalProducts as $product) {
    $productImages[] = [
        'name' => $product['name'],
        'image' => $product['image'],
        'placeholder' => 'https://via.placeholder.com/400x400/9b59b6/ffffff?text=' . urlencode($product['name'])
    ];
}

echo "<h2>Adding Product Images</h2>";

// Create images directory if it doesn't exist
$imagesDir = '../assets/images/';
if (!is_dir($imagesDir)) {
    mkdir($imagesDir, 0755, true);
    echo "Created images directory<br>";
}

// Download and save images
foreach ($productImages as $product) {
    $imagePath = $imagesDir . $product['image'];
    
    if (!file_exists($imagePath)) {
        // Download placeholder image
        $imageContent = file_get_contents($product['placeholder']);
        if ($imageContent !== false) {
            file_put_contents($imagePath, $imageContent);
            echo "Created image: {$product['image']}<br>";
        } else {
            echo "Failed to create image: {$product['image']}<br>";
        }
    } else {
        echo "Image already exists: {$product['image']}<br>";
    }
}

// Update existing products with images
echo "<h3>Updating Database</h3>";

try {
    // Update existing products with proper image names
    $updateStmt = $pdo->prepare("UPDATE products SET image = ? WHERE name = ?");
    
    foreach ($productImages as $product) {
        $updateStmt->execute([$product['image'], $product['name']]);
        echo "Updated product: {$product['name']} with image: {$product['image']}<br>";
    }
    
    // Add new products
    $insertStmt = $pdo->prepare("
        INSERT INTO products (name, description, price, category_id, image, stock_quantity, featured) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($additionalProducts as $product) {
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
    echo "<p>All products now have images. <a href='../index.php'>View Homepage</a> | <a href='../pages/products.php'>View Products</a></p>";
    
} catch (PDOException $e) {
    echo "<h3>Error</h3>";
    echo "<p>Database error: " . $e->getMessage() . "</p>";
}
?>
