<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

require_once '../includes/config.php';

// Handle product actions
$action = isset($_GET['action']) ? $_GET['action'] : '';
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'delete' && $productId) {
    try {
        // Delete product
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        
        setMessage('success', 'Product has been deleted successfully');
        header('Location: admin-products.php');
        exit;
    } catch (PDOException $e) {
        setMessage('error', 'Database error: ' . $e->getMessage());
    }
}

// Get all products
try {
    $stmt = $pdo->query("
        SELECT p.*, c.name as category_name 
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.id DESC
    ");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    setMessage('error', 'Database error: ' . $e->getMessage());
    $products = [];
}

// Get all categories for the form
$categories = getAllCategories();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - ShopEasy Admin</title>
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
                <li><a href="admin-products.php" class="active"><i class="fas fa-box"></i> Products</a></li>
                <li><a href="admin-orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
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
                    <h1>Manage Products</h1>
                </div>
                <div class="header-user">
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <img src="https://via.placeholder.com/40" alt="Admin" class="user-avatar">
                </div>
            </div>
            
            <!-- Content -->
            <div class="content">
                <div class="content-header">
                    <h2>Products</h2>
                    <a href="admin-product-form.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                </div>
                
                <?php echo getMessage(); ?>
                
                <div class="table-container">
                    <?php if (empty($products)): ?>
                        <div class="no-data">
                            <i class="fas fa-box-open"></i>
                            <p>No products found</p>
                            <a href="admin-product-form.php" class="btn btn-primary">Add New Product</a>
                        </div>
                    <?php else: ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Featured</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo $product['id']; ?></td>
                                    <td>
                                        <img src="../assets/images/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" 
                                             alt="<?php echo $product['name']; ?>" class="product-thumbnail">
                                    </td>
                                    <td><?php echo $product['name']; ?></td>
                                    <td><?php echo $product['category_name'] ?: 'Uncategorized'; ?></td>
                                    <td>$<?php echo number_format($product['price'], 2); ?></td>
                                    <td><?php echo $product['stock_quantity']; ?></td>
                                    <td>
                                        <?php if ($product['featured']): ?>
                                            <span class="status-badge active">Yes</span>
                                        <?php else: ?>
                                            <span class="status-badge">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a href="admin-product-form.php?id=<?php echo $product['id']; ?>" class="btn-small">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="admin-products.php?action=delete&id=<?php echo $product['id']; ?>" 
                                           class="btn-small delete" 
                                           onclick="return confirm('Are you sure you want to delete this product?')">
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
