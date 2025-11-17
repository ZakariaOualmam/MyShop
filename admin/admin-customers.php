<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Handle customer actions
$action = isset($_GET['action']) ? $_GET['action'] : '';
$customerId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'delete' && $customerId) {
    try {
        // Check if customer has orders
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
        $stmt->execute([$customerId]);
        $orderCount = $stmt->fetchColumn();
        
        if ($orderCount > 0) {
            setMessage('error', 'Cannot delete customer because they have orders associated with their account');
        } else {
            // Delete customer
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$customerId]);
            
            setMessage('success', 'Customer has been deleted successfully');
        }
        
        header('Location: admin-customers.php');
        exit;
    } catch (PDOException $e) {
        setMessage('error', 'Database error: ' . $e->getMessage());
    }
}

// Get search query
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query


$query = "SELECT * FROM users WHERE role = 'customer'";
$params = [];

if ($search) {
    $query .= " AND (username LIKE ? OR email LIKE ? OR first_name LIKE ? OR last_name LIKE ?)";
    $searchTerm = "%$search%";
    $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
}

$query .= " ORDER BY id DESC";

// Get customers
try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    setMessage('error', 'Database error: ' . $e->getMessage());
    $customers = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - ShopEasy Admin</title>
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
                    <h1>Manage Customers</h1>
                </div>
                <div class="header-user">
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <img src="https://via.placeholder.com/40" alt="Admin" class="user-avatar">
                </div>
            </div>
            
            <!-- Content -->
            <div class="content">
                <div class="content-header">
                    <h2>Customers</h2>
                    <div class="header-actions">
                        <form method="get" action="admin-customers.php" class="search-form">
                            <input type="text" name="search" placeholder="Search customers..." value="<?php echo $search; ?>">
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                </div>
                
                <?php echo getMessage(); ?>
                
                <div class="table-container">
                    <?php if (empty($customers)): ?>
                        <div class="no-data">
                            <i class="fas fa-users"></i>
                            <p>No customers found</p>
                        </div>
                    <?php else: ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Registered</th>
                                    <th>Orders</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($customers as $customer): ?>
                                <?php
                                // Get order count for this customer
                                $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
                                $stmt->execute([$customer['id']]);
                                $orderCount = $stmt->fetchColumn();
                                ?>
                                <tr>
                                    <td><?php echo $customer['id']; ?></td>
                                    <td><?php echo $customer['first_name'] . ' ' . $customer['last_name']; ?></td>
                                    <td><?php echo $customer['email']; ?></td>
                                    <td><?php echo $customer['phone'] ?: 'N/A'; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($customer['created_at'])); ?></td>
                                    <td><?php echo $orderCount; ?></td>
                                    <td class="actions">
                                        <a href="admin-customer-details.php?id=<?php echo $customer['id']; ?>" class="btn-small">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="admin-customers.php?action=delete&id=<?php echo $customer['id']; ?>" 
                                           class="btn-small delete" 
                                           onclick="return confirm('Are you sure you want to delete this customer?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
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
