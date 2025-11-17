<?php
require_once '../includes/config.php';

try {
    // Check if admins table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'admins'");
    if ($stmt->rowCount() == 0) {
        echo "The 'admins' table doesn't exist. Let's create it.<br>";
        
        // Create admins table
        $pdo->exec("CREATE TABLE admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        echo "Admins table created successfully!<br>";
    }
    
    // Check if admin user exists
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute(['admin']);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "Admin account found:<br>";
        echo "Username: " . htmlspecialchars($admin['username']) . "<br>";
        echo "Created: " . $admin['created_at'] . "<br>";
        
        // Test password verification
        if (password_verify('admin123', $admin['password'])) {
            echo "Password 'admin123' is valid for this account.<br>";
        } else {
            echo "Password 'admin123' is NOT valid for this account.<br>";
        }
    } else {
        echo "No admin account found. Creating one now...<br>";
        
        // Create admin account
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->execute(['admin', $hashedPassword]);
        
        echo "Admin account created successfully!<br>";
        echo "Username: admin<br>";
        echo "Password: admin123<br>";
    }
    
    echo "<p><a href='admin-login.php'>Go to Login Page</a></p>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
