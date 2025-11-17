
<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check if admin is logged in
if (!isAdmin()) {
    redirect('admin-login.php');
    exit;
}

// Get dashboard statistics
$stats = getDashboardStats();

// Assuming you have the admin's name in the session
$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ShopEasy</title>
    <link rel="stylesheet" href="admin-styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>ShopEasy</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="admin-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="admin-products.php"><i class="fas fa-box"></i> Products</a></li>
                <li><a href="admin-orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="admin-customers.php"><i class="fas fa-users"></i> Customers</a></li>
                <li><a href="admin-categories.php"><i class="fas fa-tags"></i> Categories</a></li>
                </ul>
        </aside>

        <div class="main-content">
            <header class="header">
                <div class="header-title">
                    <h1>Dashboard</h1>
                </div>
                <div class="header-user">
                    <span>Welcome, <?php echo htmlspecialchars($admin_name); ?></span>
                    <img src="https://i.pravatar.cc/40" alt="User Avatar" class="user-avatar">
                    <a href="admin-logout.php" class="btn btn-danger btn-small" style="margin-left: 15px;">Logout</a>
                </div>
                
            </header>

            <main class="content">
                <div class="dashboard-stats">
                    <div class="dashboard-stat-card products">
                        <div class="stat-icon"><i class="fas fa-box"></i></div>
                        <div class="stat-value"><?php echo $stats['totalProducts']; ?></div>
                        <div class="stat-label">Total Products</div>
                    </div>
                    <div class="dashboard-stat-card orders">
                        <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                        <div class="stat-value"><?php echo $stats['totalOrders']; ?></div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                    <div class="dashboard-stat-card customers">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-value"><?php echo $stats['totalCustomers']; ?></div>
                        <div class="stat-label">Total Customers</div>
                    </div>
                    <div class="dashboard-stat-card revenue">
                        <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                        <div class="stat-value">$<?php echo isset($stats['totalRevenue']) ? number_format($stats['totalRevenue'], 2) : '0.00'; ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3>Recent Orders</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($stats['recentOrders'])): ?>
                                        <?php foreach ($stats['recentOrders'] as $order): ?>
                                            <tr>
                                                <td>#<?php echo $order['id']; ?></td>
                                                <td><?php echo htmlspecialchars($order['name']); ?></td>
                                                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                                <td>$<?php echo number_format($order['total'], 2); ?></td>
                                                <td>
                                                    <?php
                                                        $status_class = 'info'; // default
                                                        if ($order['status'] === 'pending') $status_class = 'warning';
                                                        if ($order['status'] === 'shipped' || $order['status'] === 'completed') $status_class = 'success';
                                                        if ($order['status'] === 'cancelled') $status_class = 'danger';
                                                    ?>
                                                    <span class="badge badge-<?php echo $status_class; ?>">
                                                        <?php echo ucfirst($order['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5">
                                                <div class="no-data">
                                                    <i class="fas fa-inbox"></i>
                                                    <p>No recent orders found.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <button class="menu-toggle" id="menu-toggle-btn">
        <i class="fas fa-bars"></i>
    </button>
    
    <script>
        // Simple script to toggle the sidebar on mobile
        document.getElementById('menu-toggle-btn').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>
