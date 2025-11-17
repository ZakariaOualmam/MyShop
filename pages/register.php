<?php
require_once '../includes/config.php';

// Check if user is already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

require_once '../includes/header.php';

// Process registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $firstName = sanitize($_POST['first_name']);
    $lastName = sanitize($_POST['last_name']);
    $phone = sanitize($_POST['phone']);
    
    // Validate form data
    $errors = [];
    
    if (empty($username)) {
        $errors[] = 'Username is required';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }
    
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match';
    }
    
    if (empty($firstName)) {
        $errors[] = 'First name is required';
    }
    
    if (empty($lastName)) {
        $errors[] = 'Last name is required';
    }
    
    // Check if username or email already exists
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existingUser) {
            if ($existingUser['username'] === $username) {
                $errors[] = 'Username is already taken';
            }
            
            if ($existingUser['email'] === $email) {
                $errors[] = 'Email is already registered';
            }
        }
    } catch (PDOException $e) {
        $errors[] = 'Database error: ' . $e->getMessage();
    }
    
    // If no errors, create user
    if (empty($errors)) {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password, first_name, last_name, phone)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([$username, $email, $hashedPassword, $firstName, $lastName, $phone]);
            
            setMessage('success', 'Your account has been created successfully. You can now login.');
            redirect('login.php');
        } catch (PDOException $e) {
            setMessage('error', 'Database error: ' . $e->getMessage());
        }
    } else {
        $errorString = '';
        foreach ($errors as $error) {
            $errorString .= $error . '<br>';
        }
        setMessage('error', $errorString);
    }
}
?>

<style>
body {
    background: #f4f7fa;
}
.auth-container {
    max-width: 480px;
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
.form-group input[type="password"],
.form-group input[type="email"],
.form-group input[type="tel"] {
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
.form-row {
    display: flex;
    gap: 18px;
}
.form-row .form-group {
    flex: 1;
    margin-bottom: 0;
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
@media (max-width: 700px) {
    .form-row {
        flex-direction: column;
        gap: 0;
    }
    .auth-container {
        padding: 22px 8px 18px 8px;
    }
}
</style>

<div class="container">
    <div class="auth-container">
        <h1>Create an Account</h1>
        
        <form method="post" action="register.php">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Register</button>
        </form>
        
        <div class="auth-links">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
