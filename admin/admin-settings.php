<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

require_once '../includes/config.php';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siteName = sanitize($_POST['site_name']);
    $siteEmail = sanitize($_POST['site_email']);
    $currency = sanitize($_POST['currency']);
    $taxRate = (float)$_POST['tax_rate'];
    $shippingCost = (float)$_POST['shipping_cost'];
    $freeShippingThreshold = (float)$_POST['free_shipping_threshold'];
    $itemsPerPage = (int)$_POST['items_per_page'];
    
    // Validate form data
    $errors = [];
    
    if (empty($siteName)) {
        $errors[] = 'Site name is required';
    }
    
    if (empty($siteEmail) || !filter_var($siteEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid site email is required';
    }
    
    if ($taxRate < 0) {
        $errors[] = 'Tax rate cannot be negative';
    }
    
    if ($shippingCost < 0) {
        $errors[] = 'Shipping cost cannot be negative';
    }
    
    if ($freeShippingThreshold < 0) {
        $errors[] = 'Free shipping threshold cannot be negative';
    }
    
    if ($itemsPerPage < 1) {
        $errors[] = 'Items per page must be at least 1';
    }
    
    // If no errors, save settings
    if (empty($errors)) {
        try {
            // Update or insert settings
            $settings = [
                'site_name' => $siteName,
                'site_email' => $siteEmail,
                'currency' => $currency,
                'tax_rate' => $taxRate,
                'shipping_cost' => $shippingCost,
                'free_shipping_threshold' => $freeShippingThreshold,
                'items_per_page' => $itemsPerPage
            ];
            
            foreach ($settings as $key => $value) {
                $stmt = $pdo->prepare("
                    INSERT INTO settings (setting_key, setting_value)
                    VALUES (?, ?)
                    ON DUPLICATE KEY UPDATE setting_value = ?
                ");
                $stmt->execute([$key, $value, $value]);
            }
            
            setMessage('success', 'Settings have been updated successfully');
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

// Get current settings
$currentSettings = [];
try {
    $stmt = $pdo->query("SELECT * FROM settings");
    $settings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($settings as $setting) {
        $currentSettings[$setting['setting_key']] = $setting['setting_value'];
    }
} catch (PDOException $e) {
    setMessage('error', 'Database error: ' . $e->getMessage());
}

// Set default values if not set in database
$defaultSettings = array(
    'site_name' => 'ShopEasy',
    'site_email' => 'info@shopeasy.com',
    'currency' => 'USD',
    'tax_rate' => 8.0,
    'shipping_cost' => 5.99,
    'free_shipping_threshold' => 50.00,
    'items_per_page' => 12
);

foreach ($defaultSettings as $key => $value) {
    if (!isset($currentSettings[$key])) {
        $currentSettings[$key] = $value;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - ShopEasy Admin</title>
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
                <li><a href="admin-customers.php"><i class="fas fa-users"></i> Customers</a></li>
                <li><a href="admin-categories.php"><i class="fas fa-tags"></i> Categories</a></li>
                <li><a href="admin-reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
                <li><a href="admin-settings.php" class="active"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="admin-dashboard.php?logout=true"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="header-title">
                    <h1>Settings</h1>
                </div>
                <div class="header-user">
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <img src="https://via.placeholder.com/40" alt="Admin" class="user-avatar">
                </div>
            </div>
            
            <!-- Content -->
            <div class="content">
                <?php echo getMessage(); ?>
                
                <div class="settings-container">
                    <div class="settings-tabs">
                        <button class="tab-button active" data-tab="general">General</button>
                        <button class="tab-button" data-tab="payment">Payment</button>
                        <button class="tab-button" data-tab="shipping">Shipping</button>
                        <button class="tab-button" data-tab="display">Display</button>
                    </div>
                    
                    <form method="post" action="admin-settings.php">
                        <!-- General Settings -->
                        <div id="general" class="tab-pane active">
                            <h2>General Settings</h2>
                            
                            <div class="form-group">
                                <label for="site_name">Site Name</label>
                                <input type="text" id="site_name" name="site_name" 
                                       value="<?php echo $currentSettings['site_name']; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="site_email">Site Email</label>
                                <input type="email" id="site_email" name="site_email" 
                                       value="<?php echo $currentSettings['site_email']; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="currency">Currency</label>
                                <select id="currency" name="currency" class="form-control">
                                    <option value="USD" <?php echo $currentSettings['currency'] === 'USD' ? 'selected' : ''; ?>>US Dollar (USD)</option>
                                    <option value="EUR" <?php echo $currentSettings['currency'] === 'EUR' ? 'selected' : ''; ?>>Euro (EUR)</option>
                                    <option value="GBP" <?php echo $currentSettings['currency'] === 'GBP' ? 'selected' : ''; ?>>British Pound (GBP)</option>
                                    <option value="CAD" <?php echo $currentSettings['currency'] === 'CAD' ? 'selected' : ''; ?>>Canadian Dollar (CAD)</option>
                                    <option value="AUD" <?php echo $currentSettings['currency'] === 'AUD' ? 'selected' : ''; ?>>Australian Dollar (AUD)</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Payment Settings -->
                        <div id="payment" class="tab-pane">
                            <h2>Payment Settings</h2>
                            
                            <div class="form-group">
                                <label for="tax_rate">Tax Rate (%)</label>
                                <input type="number" id="tax_rate" name="tax_rate" step="0.01" min="0" 
                                       value="<?php echo $currentSettings['tax_rate']; ?>" required>
                            </div>
                            
                            <div class="payment-methods">
                                <h3>Payment Methods</h3>
                                
                                <div class="payment-method">
                                    <div class="payment-method-header">
                                        <div class="checkbox-group">
                                            <input type="checkbox" id="credit_card" name="payment_methods[]" value="credit_card" checked>
                                            <label for="credit_card">Credit Card</label>
                                        </div>
                                    </div>
                                    <div class="payment-method-details">
                                        <p>Accept credit card payments through Stripe</p>
                                    </div>
                                </div>
                                
                                <div class="payment-method">
                                    <div class="payment-method-header">
                                        <div class="checkbox-group">
                                            <input type="checkbox" id="paypal" name="payment_methods[]" value="paypal" checked>
                                            <label for="paypal">PayPal</label>
                                        </div>
                                    </div>
                                    <div class="payment-method-details">
                                        <p>Accept PayPal payments</p>
                                    </div>
                                </div>
                                
                                <div class="payment-method">
                                    <div class="payment-method-header">
                                        <div class="checkbox-group">
                                            <input type="checkbox" id="bank_transfer" name="payment_methods[]" value="bank_transfer">
                                            <label for="bank_transfer">Bank Transfer</label>
                                        </div>
                                    </div>
                                    <div class="payment-method-details">
                                        <p>Accept direct bank transfers</p>
                                    </div>
                                </div>
                                
                                <div class="payment-method">
                                    <div class="payment-method-header">
                                        <div class="checkbox-group">
                                            <input type="checkbox" id="cash_on_delivery" name="payment_methods[]" value="cash_on_delivery">
                                            <label for="cash_on_delivery">Cash on Delivery</label>
                                        </div>
                                    </div>
                                    <div class="payment-method-details">
                                        <p>Accept cash on delivery payments</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Shipping Settings -->
                        <div id="shipping" class="tab-pane">
                            <h2>Shipping Settings</h2>
                            
                            <div class="form-group">
                                <label for="shipping_cost">Default Shipping Cost ($)</label>
                                <input type="number" id="shipping_cost" name="shipping_cost" step="0.01" min="0" 
                                       value="<?php echo $currentSettings['shipping_cost']; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="free_shipping_threshold">Free Shipping Threshold ($)</label>
                                <input type="number" id="free_shipping_threshold" name="free_shipping_threshold" step="0.01" min="0" 
                                       value="<?php echo $currentSettings['free_shipping_threshold']; ?>" required>
                                <p class="help-text">Enter 0 to disable free shipping</p>
                            </div>
                            
                            <div class="shipping-zones">
                                <h3>Shipping Zones</h3>
                                
                                <div class="shipping-zone">
                                    <div class="zone-header">
                                        <h4>Domestic</h4>
                                        <div class="checkbox-group">
                                            <input type="checkbox" id="domestic_enabled" name="domestic_enabled" checked>
                                            <label for="domestic_enabled">Enabled</label>
                                        </div>
                                    </div>
                                    <div class="zone-details">
                                        <div class="form-group">
                                            <label for="domestic_rate">Rate ($)</label>
                                            <input type="number" id="domestic_rate" name="domestic_rate" step="0.01" min="0" value="5.99">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="shipping-zone">
                                    <div class="zone-header">
                                        <h4>International</h4>
                                        <div class="checkbox-group">
                                            <input type="checkbox" id="international_enabled" name="international_enabled">
                                            <label for="international_enabled">Enabled</label>
                                        </div>
                                    </div>
                                    <div class="zone-details">
                                        <div class="form-group">
                                            <label for="international_rate">Rate ($)</label>
                                            <input type="number" id="international_rate" name="international_rate" step="0.01" min="0" value="15.99">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Display Settings -->
                        <div id="display" class="tab-pane">
                            <h2>Display Settings</h2>
                            
                            <div class="form-group">
                                <label for="items_per_page">Items Per Page</label>
                                <input type="number" id="items_per_page" name="items_per_page" min="1" 
                                       value="<?php echo $currentSettings['items_per_page']; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="homepage_layout">Homepage Layout</label>
                                <select id="homepage_layout" name="homepage_layout" class="form-control">
                                    <option value="grid">Grid</option>
                                    <option value="list">List</option>
                                    <option value="masonry">Masonry</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="product_image_size">Product Image Size</label>
                                <select id="product_image_size" name="product_image_size" class="form-control">
                                    <option value="square">Square (1:1)</option>
                                    <option value="portrait">Portrait (2:3)</option>
                                    <option value="landscape">Landscape (4:3)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <button class="menu-toggle">
        <i class="fas fa-bars"></i>
    </button>
    
    <script src="admin-scripts.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabPanes = document.querySelectorAll('.tab-pane');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const tabId = this.getAttribute('data-tab');
                
                // Remove active class from all buttons and panes
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabPanes.forEach(pane => pane.classList.remove('active'));
                
                // Add active class to clicked button and corresponding pane
                this.classList.add('active');
                document.getElementById(tabId).classList.add('active');
            });
        });
    });
    </script>
</body>
</html>
