<?php
// Start output buffering
ob_start();

// User functions
function getUserById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return null;
    }
}
function isAdmin() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}
function getUserByEmail($email) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return null;
    }
}

function registerUser($name, $email, $password, $address = '', $phone = '') {
    global $pdo;
    try {
        // Check if email already exists
        if (getUserByEmail($email)) {
            return false;
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, address, phone)
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$name, $email, $hashedPassword, $address, $phone]);
    } catch (PDOException $e) {
        return false;
    }
}

// Login user
function loginUser($email, $password) {
    global $pdo;
    try {
        $user = getUserByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            
            // Transfer guest cart to user cart
            if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $productId => $quantity) {
                    addToCart($productId, $quantity);
                }
                unset($_SESSION['cart']);
            }
            
            return true;
        }
        
        return false;
    } catch (PDOException $e) {
        return false;
    }
}

// Logout user
function logoutUser() {
    // Unset all session variables
    $_SESSION = array();
    
    // Destroy the session
    session_destroy();
}

// Update user profile
function updateUserProfile($userId, $name, $email, $address = '', $phone = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            UPDATE users 
            SET name = ?, email = ?, address = ?, phone = ?
            WHERE id = ?
        ");
        return $stmt->execute([$name, $email, $address, $phone, $userId]);
    } catch (PDOException $e) {
        return false;
    }
}

// Change user password
function changeUserPassword($userId, $currentPassword, $newPassword) {
    global $pdo;
    try {
        // Verify current password
        $user = getUserById($userId);
        if (!$user || !password_verify($currentPassword, $user['password'])) {
            return false;
        }
        
        // Hash new password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update password
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$hashedPassword, $userId]);
    } catch (PDOException $e) {
        return false;
    }
}

// Get admin by ID
function getAdminById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return null;
    }
}

// Get admin by username
function getAdminByUsername($username) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return null;
    }
}

// Login admin
function loginAdmin($username, $password) {
    global $pdo;
    try {
        $admin = getAdminByUsername($username);
        
        if ($admin && password_verify($password, $admin['password'])) {
            // Set session variables
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            
            return true;
        }
        
        return false;
    } catch (PDOException $e) {
        return false;
    }
}

// Logout admin
function logoutAdmin() {
    // Unset all session variables
    $_SESSION = array();
    
    // Destroy the session
    session_destroy();
}

// Create admin (for super admin)
function createAdmin($username, $password) {
    global $pdo;
    try {
        // Check if username already exists
        if (getAdminByUsername($username)) {
            return false;
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert admin
        $stmt = $pdo->prepare("
            INSERT INTO admins (username, password)
            VALUES (?, ?)
        ");
        return $stmt->execute([$username, $hashedPassword]);
    } catch (PDOException $e) {
        return false;
    }
}

// Update admin password
function updateAdminPassword($adminId, $currentPassword, $newPassword) {
    global $pdo;
    try {
        // Verify current password
        $admin = getAdminById($adminId);
        if (!$admin || !password_verify($currentPassword, $admin['password'])) {
            return false;
        }
        
        // Hash new password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update password
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
        return $stmt->execute([$hashedPassword, $adminId]);
    } catch (PDOException $e) {
        return false;
    }
}

// Get dashboard statistics (for admin)
function getDashboardStats() {
    global $pdo;
    
    try {
        $stats = [
            'totalProducts' => 0,
            'totalOrders' => 0,
            'totalCustomers' => 0,
            'totalRevenue' => 0,
            'recentOrders' => []
        ];
        
        // Get total products
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM products");
            $stats['totalProducts'] = $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error getting product count: " . $e->getMessage());
        }
        
        // Get total orders
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
            $stats['totalOrders'] = $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error getting order count: " . $e->getMessage());
        }
        
        // Get total customers
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM users");
            $stats['totalCustomers'] = $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error getting customer count: " . $e->getMessage());
        }
        
        // Get total revenue
        try {
            $stmt = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status IN ('completed', 'delivered')");
            $result = $stmt->fetchColumn();
            $stats['totalRevenue'] = $result ?: 0;
        } catch (PDOException $e) {
            error_log("Error getting total revenue: " . $e->getMessage());
        }
        
// Get recent orders
try {
    $stmt = $pdo->query("
        SELECT o.*, u.name as customer_name 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        ORDER BY o.order_date DESC 
        LIMIT 5
    ");
    $recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Ensure consistent field names
    foreach ($recentOrders as &$order) {
        // Make sure we have consistent field names
        if (!isset($order['created_at']) && isset($order['order_date'])) {
            $order['created_at'] = $order['order_date'];
        }
        if (!isset($order['total']) && isset($order['total_amount'])) {
            $order['total'] = $order['total_amount'];
        }
    }
    $stats['recentOrders'] = $recentOrders;
} catch (PDOException $e) {
    error_log("Error getting recent orders: " . $e->getMessage());
}

        
        return $stats;
    } catch (PDOException $e) {
        error_log("Dashboard stats error: " . $e->getMessage());
        return [
            'totalProducts' => 0,
            'totalOrders' => 0,
            'totalCustomers' => 0,
            'totalRevenue' => 0,
            'recentOrders' => []
        ];
    }
}




// Add product to cart
function addToCart($productId, $quantity = 1) {
    if (isLoggedIn()) {
        // For logged-in users, add to database
        global $pdo;
        $userId = $_SESSION['user_id'];
        
        // Check if product already in cart
        $stmt = $pdo->prepare("
            SELECT quantity FROM cart_items
            WHERE user_id = ? AND product_id = ?
        ");
        $stmt->execute([$userId, $productId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            // Update quantity
            $newQuantity = $result['quantity'] + $quantity;
            $stmt = $pdo->prepare("
                UPDATE cart_items 
                SET quantity = ?, updated_at = CURRENT_TIMESTAMP
                WHERE user_id = ? AND product_id = ?
            ");
            return $stmt->execute([$newQuantity, $userId, $productId]);
        } else {
            // Add new item
            $stmt = $pdo->prepare("
                INSERT INTO cart_items (user_id, product_id, quantity, created_at)
                VALUES (?, ?, ?, CURRENT_TIMESTAMP)
            ");
            return $stmt->execute([$userId, $productId, $quantity]);
        }
    } else {
        // For guest users, add to session
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
        
        return true;
    }
}

// Update cart
function updateCart($productId, $quantity) {
    if (isLoggedIn()) {
        // For logged-in users, update in database
        global $pdo;
        $userId = $_SESSION['user_id'];
        
        if ($quantity > 0) {
            $stmt = $pdo->prepare("
                UPDATE cart_items 
                SET quantity = ?, updated_at = CURRENT_TIMESTAMP
                WHERE user_id = ? AND product_id = ?
            ");
            return $stmt->execute([$quantity, $userId, $productId]);
        } else {
            // Remove item if quantity is 0
            $stmt = $pdo->prepare("
                DELETE FROM cart_items
                WHERE user_id = ? AND product_id = ?
            ");
            return $stmt->execute([$userId, $productId]);
        }
    } else {
        // For guest users, update in session
        if ($quantity > 0) {
            $_SESSION['cart'][$productId] = $quantity;
        } else {
            unset($_SESSION['cart'][$productId]);
        }
        return true;
    }
}

// Remove from cart
function removeFromCart($productId) {
    if (isLoggedIn()) {
        // For logged-in users, remove from database
        global $pdo;
        $userId = $_SESSION['user_id'];
        
        $stmt = $pdo->prepare("
            DELETE FROM cart_items
            WHERE user_id = ? AND product_id = ?
        ");
        return $stmt->execute([$userId, $productId]);
    } else {
        // For guest users, remove from session
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            return true;
        }
        return false;
    }
}

// Get cart subtotal
function getCartSubtotal() {
    if (isLoggedIn()) {
        // For logged-in users, calculate from database
        global $pdo;
        $userId = $_SESSION['user_id'];
        
        $stmt = $pdo->prepare("
            SELECT SUM(p.price * ci.quantity) as subtotal
            FROM cart_items ci
            JOIN products p ON ci.product_id = p.id
            WHERE ci.user_id = ?
        ");
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['subtotal'] ?: 0;
    } else {
        // For guest users, calculate from session
        $subtotal = 0;
        
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $productId => $quantity) {
                $product = getProductById($productId);
                if ($product) {
                    $subtotal += $product['price'] * $quantity;
                }
            }
        }
        
        return $subtotal;
    }
}

function getCartCount() {
    if (isLoggedIn()) {
        // For logged-in users, count from database
        global $pdo;
        $userId = $_SESSION['user_id'];
        
        $stmt = $pdo->prepare("
            SELECT SUM(quantity) as count
            FROM cart_items
            WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['count'] ?: 0;
    } else {
        // For guest users, count from session
        $count = 0;
        
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $quantity) {
                $count += $quantity;
            }
        }
        
        return $count;
    }
}

// Get cart items
function getCartItems() {
    if (!isLoggedIn()) {
        // For guest users, return items from session
        $cartItems = [];
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $productId => $quantity) {
                $product = getProductById($productId);
                if ($product) {
                    $cartItems[] = [
                        'product_id' => $productId,
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'image' => $product['image'],
                        'quantity' => $quantity
                    ];
                }
            }
        }
        return $cartItems;
    }
    
    // For logged-in users, get items from database
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT ci.*, p.name, p.price, p.image 
            FROM cart_items ci
            JOIN products p ON ci.product_id = p.id
            WHERE ci.user_id = ?
        ");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

// Get cart tax
function getCartTax() {
    $subtotal = getCartSubtotal();
    return $subtotal * 0.08; // 8% tax
}

// Get cart total
function getCartTotal() {
    $subtotal = getCartSubtotal();
    $shipping = 5.99; // Fixed shipping cost
    $tax = getCartTax();
    return $subtotal + $shipping + $tax;
}

// Update cart item
function updateCartItem($productId, $quantity) {
    if (isLoggedIn()) {
        // For logged-in users, update in database
        global $pdo;
        $userId = $_SESSION['user_id'];
        
        if ($quantity > 0) {
            $stmt = $pdo->prepare("
                UPDATE cart_items 
                SET quantity = ?, updated_at = CURRENT_TIMESTAMP
                WHERE user_id = ? AND product_id = ?
            ");
            return $stmt->execute([$quantity, $userId, $productId]);
        } else {
            // Remove item if quantity is 0
            $stmt = $pdo->prepare("
                DELETE FROM cart_items
                WHERE user_id = ? AND product_id = ?
            ");
            return $stmt->execute([$userId, $productId]);
        }
    } else {
        // For guest users, update in session
        if ($quantity > 0) {
            $_SESSION['cart'][$productId] = $quantity;
        } else {
            unset($_SESSION['cart'][$productId]);
        }
        return true;
    }
}

// Product functions
function getProductById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return null;
    }
}

function getAllProducts() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM products ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function getFeaturedProducts($limit = 8) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE featured = 1 LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function getProductsByCategory($categoryId, $limit = null) {
    global $pdo;
    try {
        $sql = "SELECT * FROM products WHERE category_id = ?";
        if ($limit) {
            $sql .= " LIMIT ?";
        }
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(1, $categoryId, PDO::PARAM_INT);
        if ($limit) {
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function searchProducts($query) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM products 
            WHERE name LIKE ? OR description LIKE ?
            ORDER BY name
        ");
        $searchTerm = "%$query%";
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

// Category functions
function getCategoryById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return null;
    }
}

function getAllCategories() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

// Order functions
function createOrder($orderData) {
    global $pdo;
    try {
        // Start transaction
        $pdo->beginTransaction();
        
        // Extract data from the array
        $userId = $orderData['user_id'];
        $shippingAddress = $orderData['shipping_address'];
        $paymentMethod = $orderData['payment_method'];
        $notes = $orderData['notes'] ?? '';
        $totalAmount = $orderData['total_amount'];
        $shippingCost = $orderData['shipping_cost'] ?? 5.99;
        $tax = $orderData['tax'] ?? 0;
        $customerName = $orderData['customer_name'];
        $customerEmail = $orderData['customer_email'];
        $customerPhone = $orderData['customer_phone'] ?? '';
        $shippingCity = $orderData['shipping_city'];
        $shippingState = $orderData['shipping_state'] ?? '';
        $shippingPostalCode = $orderData['shipping_postal_code'];
        $shippingCountry = $orderData['shipping_country'];
        $items = $orderData['items'];
        
        // Create order
        $stmt = $pdo->prepare("
            INSERT INTO orders (
                user_id, order_date, status, total_amount, shipping_address, 
                payment_method, notes, customer_name, customer_email, customer_phone,
                shipping_city, shipping_state, shipping_postal_code, shipping_country,
                shipping_cost, tax
            ) VALUES (
                ?, NOW(), 'pending', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");
        $stmt->execute([
            $userId, $totalAmount, $shippingAddress, $paymentMethod, $notes,
            $customerName, $customerEmail, $customerPhone,
            $shippingCity, $shippingState, $shippingPostalCode, $shippingCountry,
            $shippingCost, $tax
        ]);
        $orderId = $pdo->lastInsertId();
        
        // Add order items
        foreach ($items as $item) {
            $stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
            
            // Update product stock
            $stmt = $pdo->prepare("
                UPDATE products 
                SET stock_quantity = stock_quantity - ? 
                WHERE id = ?
            ");
            $stmt->execute([$item['quantity'], $item['product_id']]);
        }
        
        // Commit transaction
        $pdo->commit();
        
        return $orderId;
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        return false;
    }
}



function getOrderById($orderId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return false;
    }
}


function getOrderItems($orderId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT oi.*, p.name, p.image 
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function getUserOrders($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM orders 
            WHERE user_id = ? 
            ORDER BY order_date DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function updateOrderStatus($orderId, $status) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            UPDATE orders 
            SET status = ? 
            WHERE id = ?
        ");
        return $stmt->execute([$status, $orderId]);
    } catch (PDOException $e) {
        return false;
    }
}

// Message functions
function setMessage($type, $message) {
    $_SESSION['message'] = [
        'type' => $type,
        'text' => $message
    ];
}

function getMessage() {
    if (!isset($_SESSION['message'])) {
        return '';
    }
    
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
    
    return '<div class="notification ' . $message['type'] . '">' . $message['text'] . '</div>';
}

function redirect($url) {
    // Clear any output buffers
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    // Start a new output buffer
    ob_start();
    
    // Redirect
    header('Location: ' . $url);
    exit;
}


// Sanitize input
function sanitize($input) {
    global $pdo;
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Format price
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

// Get product image URL
function getProductImageUrl($product) {
    if (!empty($product['image'])) {
        return '../assets/images/' . $product['image'];
    } else {
        return 'https://via.placeholder.com/400x400/95a5a6/ffffff?text=Product';
    }
}

// Get product placeholder image
function getProductPlaceholder($product) {
    // If product has an image, use it
    
    // Otherwise, use a placeholder based on category
    $placeholders = [
        1 => 'https://via.placeholder.com/400x400/4a89dc/ffffff?text=Electronics',
        2 => 'https://via.placeholder.com/400x400/e74c3c/ffffff?text=Clothing',
        3 => 'https://via.placeholder.com/400x400/27ae60/ffffff?text=Home+Kitchen',
        4 => 'https://via.placeholder.com/400x400/f39c12/ffffff?text=Beauty'
    ];
    
    $categoryId = $product['category_id'] ?? 0;
    return $placeholders[$categoryId] ?? 'https://via.placeholder.com/400x400/95a5a6/ffffff?text=Product';
}

// At the very end of your script, send the buffered content
ob_end_flush();
?>