<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

// Include database connection
require_once 'db_connection.php';

// Get order ID from URL
$order_id = $_GET['id'] ?? 0;

// Get order details
$order = null;
$orderItems = [];

try {
    // Get order information
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        header('Location: admin-orders.php');
        exit;
    }
    
    // Get order items
    $stmt = $pdo->prepare("
        SELECT oi.*, p.name as product_name, p.image 
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$order_id]);
    $orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $status = $_POST['status'] ?? '';
    
    try {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $order_id]);
        
        // Refresh order data
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $success = "Order status updated successfully";
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - ShopEasy Admin</title>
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
                <li><a href="admin-orders.php" class="active"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="admin-customers.php"><i class="fas fa-users"></i> Customers</a></li>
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
                    <h1>Order Details</h1>
                </div>
                <div class="header-user">
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <img src="https://via.placeholder.com/40" alt="Admin" class="user-avatar">
                </div>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="notification error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
                <div class="notification success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <!-- Order Information -->
            <div class="order-details-container">
                <div class="order-header">
                    <h2>Order #<?php echo $order['id']; ?></h2>
                    <span class="status <?php echo $order['status']; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>
                
                <div class="order-info-grid">
                    <div class="order-info-card">
                        <h3>Order Information</h3>
                        <div class="info-row">
                            <span>Order Date:</span>
                            <span><?php echo date('M d, Y h:i A', strtotime($order['order_date'])); ?></span>
                        </div>
                        <div class="info-row">
                            <span>Payment Method:</span>
                            <span><?php echo ucfirst($order['payment_method']); ?></span>
                        </div>
                        <div class="info-row">
                            <span>Payment Status:</span>
                            <span><?php echo ucfirst($order['payment_status']); ?></span>
                        </div>
                    </div>
                    
                    <div class="order-info-card">
                        <h3>Customer Information</h3>
                        <div class="info-row">
                            <span>Name:</span>
                            <span><?php echo $order['customer_name']; ?></span>
                        </div>
                        <div class="info-row">
                            <span>Email:</span>
                            <span><?php echo $order['customer_email']; ?></span>
                        </div>
                        <div class="info-row">
                            <span>Phone:</span>
                            <span><?php echo $order['customer_phone']; ?></span>
                        </div>
                    </div>
                    
                    <div class="order-info-card">
                        <h3>Shipping Address</h3>
                        <div class="info-row">
                            <span>Address:</span>
                            <span><?php echo $order['shipping_address']; ?></span>
                        </div>
                        <div class="info-row">
                            <span>City:</span>
                            <span><?php echo $order['shipping_city']; ?></span>
                        </div>
                        <div class="info-row">
                            <span>Postal Code:</span>
                            <span><?php echo $order['shipping_postal_code']; ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Order Items -->
                <div class="order-items">
                    <h3>Order Items</h3>
                    <div class="order-items-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                    <tr>
                                        <td class="product-info">
                                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['product_name']; ?>">
                                            <span><?php echo $item['product_name']; ?></span>
                                        </td>
                                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="order-summary">
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>$<?php echo number_format($order['subtotal'], 2); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping:</span>
                            <span>$<?php echo number_format($order['shipping_cost'], 2); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Tax:</span>
                            <span>$<?php echo number_format($order['tax'], 2); ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Update Status Form -->
                <div class="update-status-form">
                    <h3>Update Order Status</h3>
                    <form method="post" action="admin-order-details.php?id=<?php echo $order_id; ?>">
                        <div class="form-group">
                            <select name="status" id="status">
                                <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" name="update_status" class="btn">Update Status</button>
                    </form>
                </div>
                
                <div class="back-to-orders">
                    <a href="admin-orders.php" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Orders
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
