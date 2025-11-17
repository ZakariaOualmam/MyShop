<?php
require_once '../includes/config.php';

// Check if user is already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

require_once '../includes/header.php';

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) ? true : false;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            
            // Set remember me cookie if checked
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $expiry = time() + (30 * 24 * 60 * 60); // 30 days
                
                // Store token in database
                $stmt = $pdo->prepare("UPDATE users SET remember_token = ?, token_expiry = ? WHERE id = ?");
                $stmt->execute([$token, date('Y-m-d H:i:s', $expiry), $user['id']]);
                
                // Set cookie
                setcookie('remember_token', $token, $expiry, '/');
            }
            
            setMessage('success', 'You have been logged in successfully');
            redirect('index.php');
        } else {
            setMessage('error', 'Invalid username or password');
        }
    } catch (PDOException $e) {
        setMessage('error', 'Database error: ' . $e->getMessage());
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
.form-group input[type="text"],
.form-group input[type="password"] {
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
.remember-me {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 18px;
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
@media (max-width: 500px) {
    .auth-container {
        padding: 22px 8px 18px 8px;
    }
}
</style>

<div class="container">
    <div class="auth-container">
        <h1>Login to Your Account</h1>
        
        <form method="post" action="login.php">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-group remember-me">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember me</label>
            </div>
            
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        
        <div class="auth-links">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
            <p><a href="forgot-password.php">Forgot your password?</a></p>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
