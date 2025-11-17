<?php
require_once '../includes/config.php';

// Add role column to users table if it doesn't exist
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer' AFTER password");
        echo "Added role column to users table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding role column: " . $e->getMessage() . "<br>";
}

// Add address columns to users table if they don't exist
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'address'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN address VARCHAR(255) NULL AFTER phone");
        echo "Added address column to users table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding address column: " . $e->getMessage() . "<br>";
}

try {
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'city'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN city VARCHAR(100) NULL AFTER address");
        echo "Added city column to users table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding city column: " . $e->getMessage() . "<br>";
}

try {
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'state'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN state VARCHAR(100) NULL AFTER city");
        echo "Added state column to users table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding state column: " . $e->getMessage() . "<br>";
}

try {
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'postal_code'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN postal_code VARCHAR(20) NULL AFTER state");
        echo "Added postal_code column to users table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding postal_code column: " . $e->getMessage() . "<br>";
}

try {
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'country'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN country VARCHAR(100) NULL AFTER postal_code");
        echo "Added country column to users table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding country column: " . $e->getMessage() . "<br>";
}

// Add payment_status column to orders table if it doesn't exist
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM orders LIKE 'payment_status'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN payment_status ENUM('pending', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'pending' AFTER payment_method");
        echo "Added payment_status column to orders table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding payment_status column: " . $e->getMessage() . "<br>";
}


// Add shipping_cost and tax columns to orders table if they don't exist
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM orders LIKE 'shipping_cost'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN shipping_cost DECIMAL(10, 2) NOT NULL DEFAULT 0.00 AFTER payment_status");
        echo "Added shipping_cost column to orders table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding shipping_cost column: " . $e->getMessage() . "<br>";
}

try {
    $stmt = $pdo->query("SHOW COLUMNS FROM orders LIKE 'tax'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN tax DECIMAL(10, 2) NOT NULL DEFAULT 0.00 AFTER shipping_cost");
        echo "Added tax column to orders table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding tax column: " . $e->getMessage() . "<br>";
}

// Add featured column to products table if it doesn't exist
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'featured'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE products ADD COLUMN featured BOOLEAN NOT NULL DEFAULT 0 AFTER stock_quantity");
        echo "Added featured column to products table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding featured column: " . $e->getMessage() . "<br>";
}

// Add image column to categories table if it doesn't exist
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM categories LIKE 'image'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE categories ADD COLUMN image VARCHAR(255) AFTER description");
        echo "Added image column to categories table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding image column: " . $e->getMessage() . "<br>";
}

// Add remember_token and token_expiry columns to users table if they don't exist
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'remember_token'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN remember_token VARCHAR(255) NULL, ADD COLUMN token_expiry TIMESTAMP NULL AFTER remember_token");
        echo "Added remember_token and token_expiry columns to users table<br>";
    }
} catch (PDOException $e) {
    echo "Error adding remember_token columns: " . $e->getMessage() . "<br>";
}

// Create settings table if it doesn't exist
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    echo "Settings table created/verified<br>";
} catch (PDOException $e) {
    echo "Error creating settings table: " . $e->getMessage() . "<br>";
}

// Insert default settings if they don't exist
$defaultSettings = [
    'site_name' => 'ShopEasy',
    'site_description' => 'Your one-stop shop for everything you need',
    'contact_email' => 'contact@shopeasy.com',
    'contact_phone' => '+1 (555) 123-4567',
    'shipping_cost' => '5.99',
    'tax_rate' => '0.08'
];

foreach ($defaultSettings as $key => $value) {
    try {
        $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
        $stmt->execute([$key, $value]);
    } catch (PDOException $e) {
        echo "Error inserting setting $key: " . $e->getMessage() . "<br>";
    }
}

echo "<p>Database update completed successfully!</p>";
echo "<p><a href='../index.php'>Go to Homepage</a> | <a href='../admin/admin-dashboard.php'>Go to Dashboard</a></p>";
?>
