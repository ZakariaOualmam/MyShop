<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

require_once '../includes/config.php';

// Get report type
$reportType = isset($_GET['type']) ? $_GET['type'] : 'sales';

// Get date range
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01'); // First day of current month
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d'); // Today

// Initialize report data
$reportData = [];

// Generate report based on type
try {
    switch ($reportType) {
        case 'sales':
            // Get sales data
            $stmt = $pdo->prepare("
                SELECT DATE(order_date) as date, SUM(total_amount) as total, COUNT(*) as orders
                FROM orders
                WHERE order_date BETWEEN ? AND ? AND status IN ('completed', 'delivered')
                GROUP BY DATE(order_date)
                ORDER BY date
            ");
            $stmt->execute([$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total sales
            $stmt = $pdo->prepare("
                SELECT SUM(total_amount) as total_sales, COUNT(*) as total_orders
                FROM orders
                WHERE order_date BETWEEN ? AND ? AND status IN ('completed', 'delivered')
            ");
            $stmt->execute([$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $summary = $stmt->fetch(PDO::FETCH_ASSOC);
            break;
            
        case 'products':
            // Get top selling products
            $stmt = $pdo->prepare("
                SELECT p.id, p.name, SUM(oi.quantity) as total_sold, SUM(oi.quantity * oi.price) as revenue
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                JOIN orders o ON oi.order_id = o.id
                WHERE o.order_date BETWEEN ? AND ? AND o.status IN ('completed', 'delivered')
                GROUP BY p.id, p.name
                ORDER BY total_sold DESC
                LIMIT 10
            ");
            $stmt->execute([$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        case 'categories':
            // Get sales by category
            $stmt = $pdo->prepare("
                SELECT c.id, c.name, SUM(oi.quantity) as total_sold, SUM(oi.quantity * oi.price) as revenue
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                JOIN categories c ON p.category_id = c.id
                JOIN orders o ON oi.order_id = o.id
                WHERE o.order_date BETWEEN ? AND ? AND o.status IN ('completed', 'delivered')
                GROUP BY c.id, c.name
                ORDER BY revenue DESC
            ");
            $stmt->execute([$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        case 'customers':
            // Get new customers
            $stmt = $pdo->prepare("
                SELECT DATE(created_at) as date, COUNT(*) as new_customers
                FROM users
                WHERE created_at BETWEEN ? AND ? AND role = 'customer'
                GROUP BY DATE(created_at)
                ORDER BY date
            ");
            $stmt->execute([$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total new customers
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total_new_customers
                FROM users
                WHERE created_at BETWEEN ? AND ? AND role = 'customer'
            ");
            $stmt->execute([$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $summary = $stmt->fetch(PDO::FETCH_ASSOC);
            break;
    }
} catch (PDOException $e) {
    setMessage('error', 'Database error: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - ShopEasy Admin</title>
    <link rel="stylesheet" href="admin-styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <li><a href="admin-customers.php"><i class="fas fa-users"></i> Customers</a></li>
                <li><a href="admin-categories.php"><i class="fas fa-tags"></i> Categories</a></li>
                <li><a href="admin-reports.php" class="active"><i class="fas fa-chart-bar"></i> Reports</a></li>
                <li><a href="admin-settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="admin-dashboard.php?logout=true"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="header-title">
                    <h1>Reports</h1>
                </div>
                <div class="header-user">
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <img src="https://via.placeholder.com/40" alt="Admin" class="user-avatar">
                </div>
            </div>
            
            <!-- Content -->
            <div class="content">
                <?php echo getMessage(); ?>
                
                <div class="report-controls">
                    <div class="report-tabs">
                        <a href="admin-reports.php?type=sales&start_date=<?php echo $startDate; ?>&end_date=<?php echo $endDate; ?>" 
                           class="tab <?php echo $reportType === 'sales' ? 'active' : ''; ?>">
                            <i class="fas fa-chart-line"></i> Sales Report
                        </a>
                        <a href="admin-reports.php?type=products&start_date=<?php echo $startDate; ?>&end_date=<?php echo $endDate; ?>" 
                           class="tab <?php echo $reportType === 'products' ? 'active' : ''; ?>">
                            <i class="fas fa-box"></i> Products Report
                        </a>
                        <a href="admin-reports.php?type=categories&start_date=<?php echo $startDate; ?>&end_date=<?php echo $endDate; ?>" 
                           class="tab <?php echo $reportType === 'categories' ? 'active' : ''; ?>">
                            <i class="fas fa-tags"></i> Categories Report
                        </a>
                        <a href="admin-reports.php?type=customers&start_date=<?php echo $startDate; ?>&end_date=<?php echo $endDate; ?>" 
                           class="tab <?php echo $reportType === 'customers' ? 'active' : ''; ?>">
                            <i class="fas fa-users"></i> Customers Report
                        </a>
                    </div>
                    
                    <form method="get" action="admin-reports.php" class="date-filter">
                        <input type="hidden" name="type" value="<?php echo $reportType; ?>">
                        <div class="form-group">
                            <label for="start_date">From:</label>
                            <input type="date" id="start_date" name="start_date" value="<?php echo $startDate; ?>">
                        </div>
                        <div class="form-group">
                            <label for="end_date">To:</label>
                            <input type="date" id="end_date" name="end_date" value="<?php echo $endDate; ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Apply</button>
                    </form>
                </div>
                
                <div class="report-container">
                    <?php if ($reportType === 'sales'): ?>
                        <div class="report-header">
                            <h2>Sales Report</h2>
                            <?php if (isset($summary)): ?>
                            <div class="report-summary">
                                <div class="summary-card">
                                    <div class="summary-value">$<?php echo number_format($summary['total_sales'], 2); ?></div>
                                    <div class="summary-label">Total Sales</div>
                                </div>
                                <div class="summary-card">
                                    <div class="summary-value"><?php echo $summary['total_orders']; ?></div>
                                    <div class="summary-label">Total Orders</div>
                                </div>
                                <div class="summary-card">
                                    <div class="summary-value">$<?php echo $summary['total_orders'] > 0 ? number_format($summary['total_sales'] / $summary['total_orders'], 2) : '0.00'; ?></div>
                                    <div class="summary-label">Average Order Value</div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="chart-container">
                            <canvas id="salesChart"></canvas>
                        </div>
                        
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Orders</th>
                                        <th>Sales</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reportData as $data): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($data['date'])); ?></td>
                                        <td><?php echo $data['orders']; ?></td>
                                        <td>$<?php echo number_format($data['total'], 2); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                    <?php elseif ($reportType === 'products'): ?>
                        <div class="report-header">
                            <h2>Top Selling Products</h2>
                        </div>
                        
                        <div class="chart-container">
                            <canvas id="productsChart"></canvas>
                        </div>
                        
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Units Sold</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reportData as $data): ?>
                                    <tr>
                                        <td><?php echo $data['name']; ?></td>
                                        <td><?php echo $data['total_sold']; ?></td>
                                        <td>$<?php echo number_format($data['revenue'], 2); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                    <?php elseif ($reportType === 'categories'): ?>
                        <div class="report-header">
                            <h2>Sales by Category</h2>
                        </div>
                        
                        <div class="chart-container">
                            <canvas id="categoriesChart"></canvas>
                        </div>
                        
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Units Sold</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reportData as $data): ?>
                                    <tr>
                                        <td><?php echo $data['name']; ?></td>
                                        <td><?php echo $data['total_sold']; ?></td>
                                        <td>$<?php echo number_format($data['revenue'], 2); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                    <?php elseif ($reportType === 'customers'): ?>
                        <div class="report-header">
                            <h2>New Customers</h2>
                            <?php if (isset($summary)): ?>
                            <div class="report-summary">
                                <div class="summary-card">
                                    <div class="summary-value"><?php echo $summary['total_new_customers']; ?></div>
                                    <div class="summary-label">New Customers</div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="chart-container">
                            <canvas id="customersChart"></canvas>
                        </div>
                        
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>New Customers</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reportData as $data): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($data['date'])); ?></td>
                                        <td><?php echo $data['new_customers']; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <button class="menu-toggle">
        <i class="fas fa-bars"></i>
    </button>
    
    <script src="admin-scripts.js"></script>
    
    <?php if ($reportType === 'sales' && !empty($reportData)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            
            const labels = <?php echo json_encode(array_column($reportData, 'date')); ?>;
            const salesData = <?php echo json_encode(array_column($reportData, 'total')); ?>;
            const ordersData = <?php echo json_encode(array_column($reportData, 'orders')); ?>;
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Sales ($)',
                        data: salesData,
                        backgroundColor: 'rgba(74, 137, 220, 0.2)',
                        borderColor: 'rgba(74, 137, 220, 1)',
                        borderWidth: 2,
                        yAxisID: 'y-sales'
                    }, {
                        label: 'Orders',
                        data: ordersData,
                        backgroundColor: 'rgba(92, 184, 92, 0.2)',
                        borderColor: 'rgba(92, 184, 92, 1)',
                        borderWidth: 2,
                        yAxisID: 'y-orders'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            position: 'left',
                            id: 'y-sales',
                            title: {
                                display: true,
                                text: 'Sales ($)'
                            }
                        },
                        'y-orders': {
                            beginAtZero: true,
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Orders'
                            },
                            grid: {
                                drawOnChartArea: false
                            }
                        }
                    }
                }
            });
        });
    </script>
    <?php endif; ?>
    
    <?php if ($reportType === 'products' && !empty($reportData)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('productsChart').getContext('2d');
            
            const labels = <?php echo json_encode(array_column($reportData, 'name')); ?>;
            const unitsSold = <?php echo json_encode(array_column($reportData, 'total_sold')); ?>;
            
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Units Sold',
                        data: unitsSold,
                        backgroundColor: 'rgba(74, 137, 220, 0.6)',
                        borderColor: 'rgba(74, 137, 220, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Units Sold'
                            }
                        }
                    }
                }
            });
        });
    </script>
    <?php endif; ?>
    
    <?php if ($reportType === 'categories' && !empty($reportData)): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('categoriesChart').getContext('2d');
        
        const labels = <?php echo json_encode(array_column($reportData, 'name')); ?>;
        const revenue = <?php echo json_encode(array_column($reportData, 'revenue')); ?>;
        
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: revenue,
                    backgroundColor: [
                        'rgba(74, 137, 220, 0.6)',
                        'rgba(92, 184, 92, 0.6)',
                        'rgba(255, 206, 84, 0.6)',
                        'rgba(237, 85, 101, 0.6)',
                        'rgba(154, 85, 255, 0.6)',
                        'rgba(255, 159, 64, 0.6)'
                    ],
                    borderColor: [
                        'rgba(74, 137, 220, 1)',
                        'rgba(92, 184, 92, 1)',
                        'rgba(255, 206, 84, 1)',
                        'rgba(237, 85, 101, 1)',
                        'rgba(154, 85, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return '$' + Number(context.raw).toFixed(2);
                            }
                        }
                    }
                }
            }
        });
    });
</script>
<?php endif; ?>

    
    <?php if ($reportType === 'customers' && !empty($reportData)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('customersChart').getContext('2d');
            
            const labels = <?php echo json_encode(array_column($reportData, 'date')); ?>;
            const newCustomers = <?php echo json_encode(array_column($reportData, 'new_customers')); ?>;
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'New Customers',
                        data: newCustomers,
                        backgroundColor: 'rgba(92, 184, 92, 0.2)',
                        borderColor: 'rgba(92, 184, 92, 1)',
                        borderWidth: 2,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'New Customers'
                            }
                        }
                    }
                }
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>
