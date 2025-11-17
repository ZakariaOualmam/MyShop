<?php
require_once '../includes/config.php';

// Check if user is already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

require_once '../includes/header.php';

// Process forgot password form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    
    // Validate email
    if (empty($email)) {
        setMessage('error', 'Email is required');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setMessage('error', 'Invalid email format');
    } else {
        try {
            // Check if email exists in database
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                // Generate reset token
                $token = bin2hex(random_bytes(32));
                $expiry = date('Y-m-d H:i:s', time() + (60 * 60)); // 1 hour expiry
                
                // Store token in database
                $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
                $stmt->execute([$token, $expiry, $user['id']]);
                
                // Send reset email (you'll need to implement email sending)
                $resetLink = "http://localhost/shopeasy/pages/reset-password.php?token=" . $token;
                
                setMessage('success', 'Password reset link has been sent to your email');
                redirect('login.php');
            } else {
                setMessage('error', 'Email not found in our system');
            }
        } catch (PDOException $e) {
            setMessage('error', 'Database error: ' . $e->getMessage());
        }
    }
}
?>

<style>
body {
    background: #f4f7fa;
}
.auth-container {
    max-width: 400px;
    margin: 60px auto 0 auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 24px rgba(44,62,80,0.10);
    padding: 38px 32px 32px 32px;
    text-align: center;
}
.auth-container h1 {
    font-size: 1.7rem;
    color: #4a89dc;
    margin-bottom: 28px;
    font-weight: 700;
}
.form-group {
    margin-bottom: 22px;
    text-align: left;
}
.form-group label {
    display: block;
    margin-bottom: 7px;
    color: #2c3e50;
    font-weight: 500;
}
.form-group input[type="email"] {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #dbe6f3;
    border-radius: 6px;
    font-size: 1rem;
    background: #f8fafc;
    transition: border 0.2s;
}
.form-group input:focus {
    border-color: #4a89dc;
    outline: none;
}
.btn.btn-primary {
    background: #4a89dc;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 12px 0;
    width: 100%;
    font-size: 1.08rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    margin-top: 8px;
}
.btn.btn-primary:hover {
    background: #357ab8;
}
.auth-links {
    margin-top: 22px;
    color: #888;
    font-size: 0.98rem;
}
.auth-links a {
    color: #4a89dc;
    text-decoration: none;
    transition: color 0.2s;
}
.auth-links a:hover {
    color: #357ab8;
    text-decoration: underline;
}
</style>

<div class="container">
    <div class="auth-container">
        <h1>Reset Password</h1>
        
        <form method="post" action="forgot-password.php">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Send Reset Link</button>
        </form>
        
        <div class="auth-links">
            <p>Remember your password? <a href="login.php">Login here</a></p>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
