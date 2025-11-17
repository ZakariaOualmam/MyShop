<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

require_once '../includes/config.php';

// Get customer ID from URL
$customerId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get customer details
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'customer'");
    $stmt->execute([$customerId]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$customer) {
        setMessage('error', 'Customer not found');
        header('Location: admin-customers.php');
        exit;
    }
} catch (PDOException $e) {
    setMessage('error', 'Database error: ' . $e->getMessage());
    header('Location: admin-customers.php');
    exit;
}

// Get customer orders
try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
    $stmt->execute([$customerId]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    setMessage('error', 'Database error: ' . $e->getMessage());
    $orders = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details - ShopEasy Admin</title>
    <link rel="stylesheet" href="admin-styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>ShopEasy Admin</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="admin-dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="admin-products.php"><i class="fas fa-box"></i> Products</a></li>
                <li><a href="admin-orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="admin-customers.php" class="active"><i class="fas fa-users"></i> Customers</a></li>
                <li><a href="admin-categories.php"><i class="fas fa-tags"></i> Categories</a></li>
                <li><a href="admin-reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
                <li><a href="admin-settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="admin-dashboard.php?logout=true"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="header-title">
                    <h1>Customer Details</h1>
                </div>
                <div class="header-user">
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <img src="https://via.placeholder.com/40" alt="Admin" class="user-avatar">
                </div>
            </div>
            
            <!-- Content -->
            <div class="content">
                <?php echo getMessage(); ?>
                
                <div class="customer-details-container">
                    <div class="customer-info-card">
                        <h2>Customer Information</h2>
                        <div class="info-grid">
                            <div class="info-item">
                                <span>Customer ID:</span>
                                <span><?php echo $customer['id']; ?></span>
                            </div>
                            <div class="info-item">
                                <span>Full Name:</span>
                                <span><?php echo $customer['first_name'] . ' ' . $customer['last_name']; ?></span>
                            </div>
                            <div class="info-item">
                                <span>Email:</span>
                                <span><?php echo $customer['email']; ?></span>
                            </div>
                            <div class="info-item">
                                <span>Phone:</span>
                                <span><?php echo $customer['phone'] ?: 'N/A'; ?></span>
                            </div>
                            <div class="info-item">
                                <span>Address:</span>
                                <span><?php echo $customer['address'] ?: 'N/A'; ?></span>
                            </div>
                            <div class="info-item">
                                <span>City:</span>
                                <span><?php echo $customer['city'] ?: 'N/A'; ?></span>
                            </div>
                            <div class="info-item">
                                <span>State:</span>
                                <span><?php echo $customer['state'] ?: 'N/A'; ?></span>
                            </div>
                            <div class="info-item">
                                <span>Postal Code:</span>
                                <span><?php echo $customer['postal_code'] ?: 'N/A'; ?></span>
                            </div>
                            <div class="info-item">
                                <span>Country:</span>
                                <span><?php echo $customer['country'] ?: 'N/A'; ?></span>
                            </div>
                            <div class="info-item">
                                <span>Registered:</span>
                                <span><?php echo date('M d, Y', strtotime($customer['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="customer-orders-card">
                        <h2>Order History</h2>
                        <?php if (empty($orders)): ?>
                            <div class="no-data">
                                <p>No orders found for this customer</p>
                            </div>
                        <?php else: ?>
                            <div class="orders-table">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td>#<?php echo $order['id']; ?></td>
                                            <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                            <td>
                                                <span class="status-badge <?php echo $order['status']; ?>">
                                                    <?php echo ucfirst($order['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="admin-order-details.php?id=<?php echo $order['id']; ?>" class="btn-small">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="back-button">
                    <a href="admin-customers.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Customers
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <button class="menu-toggle">
        <i class="fas fa-bars"></i>
    </button>
    
    <script src="admin-scripts.js"></script>
</body>
</html>
