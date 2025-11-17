<?php
require_once '../includes/config.php';

// Create settings table if it doesn't exist
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) NOT NULL UNIQUE,
            setting_value TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    
    setMessage('success', 'Settings table created successfully');
} catch (PDOException $e) {
    setMessage('error', 'Database error: ' . $e->getMessage());
}

header('Location: ../admin/admin-settings.php');
exit;
?>
