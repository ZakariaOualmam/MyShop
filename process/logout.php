<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Clear remember me cookie if exists
if (isset($_COOKIE['remember_token'])) {
    // Get user ID from token
    $token = $_COOKIE['remember_token'];
    
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE remember_token = ?");
        $stmt->execute([$token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // Clear token from database
            $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL, token_expiry = NULL WHERE id = ?");
            $stmt->execute([$user['id']]);
        }
        
        // Clear cookie
        setcookie('remember_token', '', time() - 3600, '/');
    } catch (PDOException $e) {
        // Ignore database errors during logout
    }
}

// Destroy session
session_destroy();

// Redirect to home page
setMessage('success', 'You have been logged out successfully');
header('Location: ../pages/login.php');
exit;

?>
