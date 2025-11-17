<?php
require_once '../includes/config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    setMessage('error', 'You must be logged in to view your profile');
    redirect('login.php');
}

require_once '../includes/header.php';

// Get current user with error handling
$user = getCurrentUser();

// Check if user data exists
if (!$user) {
    setMessage('error', 'User data not found. Please log in again.');
    redirect('login.php');
}

// Ensure all user fields have default values if they're null
$user = array_merge([
    'first_name' => '',
    'last_name' => '',
    'email' => '',
    'phone' => '',
    'address' => '',
    'city' => '',
    'state' => '',
    'postal_code' => '',
    'country' => '',
    'username' => ''
], $user);

// Process profile update form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = sanitize($_POST['first_name']);
    $lastName = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $state = sanitize($_POST['state']);
    $postalCode = sanitize($_POST['postal_code']);
    $country = sanitize($_POST['country']);
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Validate form data
    $errors = [];
    
    if (empty($firstName)) {
        $errors[] = 'First name is required';
    }
    
    if (empty($lastName)) {
        $errors[] = 'Last name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    // Check if email is already taken by another user
    if ($email !== $user['email']) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user['id']]);
            $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existingUser) {
                $errors[] = 'Email is already taken';
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
    
    // Validate password change if provided
    if (!empty($currentPassword) || !empty($newPassword) || !empty($confirmPassword)) {
        if (empty($currentPassword)) {
            $errors[] = 'Current password is required to change password';
        } elseif (!password_verify($currentPassword, $user['password'])) {
            $errors[] = 'Current password is incorrect';
        } elseif (empty($newPassword)) {
            $errors[] = 'New password is required';
        } elseif (strlen($newPassword) < 6) {
            $errors[] = 'New password must be at least 6 characters';
        } elseif ($newPassword !== $confirmPassword) {
            $errors[] = 'New passwords do not match';
        }
    }
    
    // If no errors, update profile
    if (empty($errors)) {
        try {
            // Update user profile
            $stmt = $pdo->prepare("
                UPDATE users SET 
                first_name = ?, 
                last_name = ?, 
                email = ?, 
                phone = ?, 
                address = ?, 
                city = ?, 
                state = ?, 
                postal_code = ?, 
                country = ?
                WHERE id = ?
            ");
            
            $stmt->execute([$firstName, $lastName, $email, $phone, $address, $city, $state, $postalCode, $country, $user['id']]);
            
            // Update password if provided
            if (!empty($newPassword)) {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashedPassword, $user['id']]);
            }
            
            setMessage('success', 'Your profile has been updated successfully');
            redirect('profile.php');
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

// Refresh user data after potential updates
$user = getCurrentUser();
if ($user) {
    $user = array_merge([
        'first_name' => '',
        'last_name' => '',
        'email' => '',
        'phone' => '',
        'address' => '',
        'city' => '',
        'state' => '',
        'postal_code' => '',
        'country' => '',
        'username' => ''
    ], $user);
}
?>

<style>
body {
    background: #f4f7fa;
}
.container {
    max-width: 1000px;
    margin: 40px auto 0 auto;
    padding: 0 18px;
}
.profile-container {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 24px rgba(44,62,80,0.10);
    overflow: hidden;
}
.profile-header {
    background: linear-gradient(135deg, #4a89dc 0%, #357ab8 100%);
    color: #fff;
    padding: 40px;
    text-align: center;
}
.profile-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    border: 4px solid rgba(255,255,255,0.3);
    margin-bottom: 20px;
}
.profile-info h2 {
    font-size: 1.8rem;
    margin: 0 0 8px 0;
    font-weight: 700;
}
.profile-info p {
    font-size: 1.1rem;
    opacity: 0.9;
    margin: 0;
}
.profile-tabs {
    display: flex;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}
.profile-tab {
    flex: 1;
    padding: 16px 20px;
    background: none;
    border: none;
    color: #64748b;
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    border-bottom: 3px solid transparent;
}
.profile-tab:hover {
    background: #f1f5f9;
    color: #4a89dc;
}
.profile-tab.active {
    background: #fff;
    color: #4a89dc;
    border-bottom-color: #4a89dc;
}
.profile-pane {
    display: none;
    padding: 32px;
}
.profile-pane.active {
    display: block;
}
.profile-pane h3 {
    font-size: 1.4rem;
    color: #2c3e50;
    margin-bottom: 24px;
    font-weight: 700;
}
.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}
.form-group {
    flex: 1;
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #2c3e50;
    font-weight: 500;
    font-size: 1.05rem;
}
.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="password"],
.form-group input[type="tel"] {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #dbe6f3;
    border-radius: 6px;
    font-size: 1rem;
    background: #f8fafc;
    transition: border 0.2s;
    box-sizing: border-box;
}
.form-group input:focus {
    border-color: #4a89dc;
    outline: none;
    background: #fff;
}
.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-size: 1.05rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    text-decoration: none;
    display: inline-block;
}
.btn-primary {
    background: #4a89dc;
    color: #fff;
}
.btn-primary:hover {
    background: #357ab8;
}
.orders-table {
    overflow-x: auto;
    margin-top: 20px;
}
.orders-table table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.orders-table th,
.orders-table td {
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}
.orders-table th {
    background: #f8fafc;
    font-weight: 600;
    color: #2c3e50;
}
.orders-table tr:hover {
    background: #f8fafc;
}
.order-status {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
    text-transform: capitalize;
}
.order-status.pending {
    background: #fef3c7;
    color: #92400e;
}
.order-status.processing {
    background: #dbeafe;
    color: #1e40af;
}
.order-status.shipped {
    background: #d1fae5;
    color: #065f46;
}
.order-status.delivered {
    background: #d1fae5;
    color: #065f46;
}
.order-status.cancelled {
    background: #fee2e2;
    color: #991b1b;
}
.btn-small {
    background: #4a89dc;
    color: #fff;
    border: none;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 0.85rem;
    text-decoration: none;
    display: inline-block;
    transition: background 0.2s;
}
.btn-small:hover {
    background: #357ab8;
}
.user-info-display {
    background: #f8fafc;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
}
.user-info-display h4 {
    color: #4a89dc;
    margin-bottom: 15px;
    font-size: 1.1rem;
}
.user-info-display p {
    margin: 8px 0;
    color: #2c3e50;
}
.user-info-display strong {
    color: #4a89dc;
}
@media (max-width: 768px) {
    .profile-tabs {
        flex-direction: column;
    }
    .form-row {
        flex-direction: column;
        gap: 0;
    }
    .profile-pane {
        padding: 20px;
    }
    .orders-table {
        font-size: 0.9rem;
    }
    .orders-table th,
    .orders-table td {
        padding: 8px 12px;
    }
}
</style>

<div class="container">
    <div class="profile-container">
        <div class="profile-header">
            <img src="https://via.placeholder.com/100" alt="Profile" class="profile-avatar">
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h2>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
                <?php if (!empty($user['username'])): ?>
                    <p>Username: <?php echo htmlspecialchars($user['username']); ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="profile-tabs">
            <button class="profile-tab active" data-tab="profile-info">Profile Information</button>
            <button class="profile-tab" data-tab="change-password">Change Password</button>
            <button class="profile-tab" data-tab="order-history">Order History</button>
        </div>
        
        <div id="profile-info" class="profile-pane active">
            <h3>Profile Information</h3>
            
            <!-- Display current user info -->
            <div class="user-info-display">
                <h4>Current Information</h4>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <?php if (!empty($user['phone'])): ?>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                <?php endif; ?>
                <?php if (!empty($user['address'])): ?>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
                <?php endif; ?>
                <?php if (!empty($user['city'])): ?>
                    <p><strong>City:</strong> <?php echo htmlspecialchars($user['city']); ?></p>
                <?php endif; ?>
            </div>
            
            <form method="post" action="profile.php">
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($user['address']); ?>">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($user['city']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="state">State / Province</label>
                        <input type="text" id="state" name="state" value="<?php echo htmlspecialchars($user['state']); ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="postal_code">ZIP / Postal Code</label>
                        <input type="text" id="postal_code" name="postal_code" value="<?php echo htmlspecialchars($user['postal_code']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="country">Country</label>
                        <input type="text" id="country" name="country" value="<?php echo htmlspecialchars($user['country']); ?>">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>
        </div>
        
        <div id="change-password" class="profile-pane">
            <h3>Change Password</h3>
            
            <form method="post" action="profile.php">
                <div class="form-group">
                    <label for="current_password">Current Password *</label>
                    <input type="password" id="current_password" name="current_password">
                </div>
                
                <div class="form-group">
                    <label for="new_password">New Password *</label>
                    <input type="password" id="new_password" name="new_password">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password">
                </div>
                
                <button type="submit" class="btn btn-primary">Change Password</button>
            </form>
        </div>
        
        <div id="order-history" class="profile-pane">
            <h3>Order History</h3>
            
            <?php
            $orders = getUserOrders($user['id']);
            
            if (empty($orders)) {
                echo '<p>You have not placed any orders yet.</p>';
                echo '<a href="products.php" class="btn btn-primary">Start Shopping</a>';
            } else {
                echo '<div class="orders-table">';
                echo '<table>';
                echo '<thead>';
                echo '<tr>';
                echo '<th>Order #</th>';
                echo '<th>Date</th>';
                echo '<th>Total</th>';
                echo '<th>Status</th>';
                echo '<th>Actions</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                
                foreach ($orders as $order) {
                    echo '<tr>';
                    echo '<td>#' . $order['id'] . '</td>';
                    echo '<td>' . date('M d, Y', strtotime($order['order_date'])) . '</td>';
                    echo '<td>$' . number_format($order['total_amount'], 2) . '</td>';
                    echo '<td><span class="order-status ' . $order['status'] . '">' . ucfirst($order['status']) . '</span></td>';
                    echo '<td><a href="order-detail.php?id=' . $order['id'] . '" class="btn-small">View</a></td>';
                    echo '</tr>';
                }
                
                echo '</tbody>';
                echo '</table>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.profile-tab');
    const panes = document.querySelectorAll('.profile-pane');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active class from all tabs and panes
            tabs.forEach(t => t.classList.remove('active'));
            panes.forEach(p => p.classList.remove('active'));
            
            // Add active class to clicked tab and corresponding pane
            this.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
