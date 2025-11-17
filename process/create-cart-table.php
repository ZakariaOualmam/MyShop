<?php
require_once '../includes/config.php';

try {
    // Create cart_items table
    $sql = "CREATE TABLE IF NOT EXISTS cart_items (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        product_id INT(11) NOT NULL,
        quantity INT(11) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_user_product (user_id, product_id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )";
    
    $pdo->exec($sql);
    
    echo "cart_items table created successfully!";
    
    // Check if cart table exists and if so, migrate data to cart_items
    $stmt = $pdo->query("SHOW TABLES LIKE 'cart'");
    if ($stmt->rowCount() > 0) {
        echo "Found existing cart table. Migrating data...<br>";
        
        // Get all cart items
        $stmt = $pdo->query("SELECT * FROM cart");
        $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Insert into cart_items table
        foreach ($cartItems as $item) {
            $stmt = $pdo->prepare("
                INSERT INTO cart_items (user_id, product_id, quantity)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE quantity = ?
            ");
            $stmt->execute([
                $item['user_id'], 
                $item['product_id'], 
                $item['quantity'],
                $item['quantity']
            ]);
        }
        
        echo "Data migration completed!<br>";
        
        // Optionally, you can drop the old cart table
        // $pdo->exec("DROP TABLE cart");
        // echo "Old cart table dropped!<br>";
    }
} catch (PDOException $e) {
    die("Error creating table: " . $e->getMessage());
}

echo "<p><a href='../index.php'>Return to homepage</a></p>";
?>
