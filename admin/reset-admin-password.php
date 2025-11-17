<?php
require_once '../includes/config.php';

try {
    // Check if admin user exists
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute(['admin']);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        // Reset password
        $newPassword = 'admin123';
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $admin['id']]);
        
        echo "Admin password has been reset successfully!<br>";
        echo "Username: admin<br>";
        echo "New Password: admin123<br>";
    } else {
        // Create admin account
        $newPassword = 'admin123';
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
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
