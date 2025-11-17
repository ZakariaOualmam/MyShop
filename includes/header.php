<?php
ob_start();
require_once 'config.php';
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Determine the base path for links
$isInSubdirectory = strpos($_SERVER['PHP_SELF'], '/pages/') !== false || strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$basePath = $isInSubdirectory ? '../' : './';

// Check if user is logged in
if (!function_exists('isLoggedIn')) {
    function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }
}

// Check if admin is logged in
if (!function_exists('isAdmin')) {
    function isAdmin()
    {
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }
}

// Get cart count if function exists
if (!function_exists('getCartCount')) {
    function getCartCount()
    {
        if (isLoggedIn()) {
            global $pdo;
            $userId = $_SESSION['user_id'];

            try {
                $stmt = $pdo->prepare("
                    SELECT SUM(quantity) as total
                    FROM cart_items
                    WHERE user_id = ?
                ");
                $stmt->execute([$userId]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);

                return $result['total'] ?? 0;
            } catch (PDOException $e) {
                return 0;
            }
        } else {
            // For guest users, get count from session
            if (!isset($_SESSION['cart'])) {
                return 0;
            }

            return array_sum($_SESSION['cart']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo defined('SITE_NAME') ? SITE_NAME : 'ShopEasy'; ?></title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <header>
        <div class="container">
            <div class="logo">
                <h1><a
                        href="<?php echo $basePath; ?>index.php"><?php echo defined('SITE_NAME') ? SITE_NAME : 'ShopEasy'; ?></a>
                </h1>
            </div>
            <nav>
                <ul>
                    <li><a href="<?php echo $basePath; ?>index.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a>
                    </li>
                    <li><a href="<?php echo $basePath; ?>pages/products.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">Products</a>
                    </li>
                    <li><a href="<?php echo $basePath; ?>pages/categories.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">Categories</a>
                    </li>
                    <li><a href="<?php echo $basePath; ?>pages/contact.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a>
                    </li>
                </ul>
            </nav>
            <div class="user-actions">
                <div class="search-form">
                    <form action="<?php echo $basePath; ?>pages/products.php" method="get">
                        <input type="text" name="search" placeholder="Search products...">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="cart-icon">
                    <a href="<?php echo $basePath; ?>pages/cart.php">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo getCartCount(); ?></span>
                    </a>
                </div>

                <?php if (isLoggedIn()): ?>
                <div class="user-menu">
                    <a href="<?php echo $basePath; ?>pages/profile.php" class="user-avatar">
                        <img src="https://via.placeholder.com/40" alt="User">
                    </a>
                    <div class="user-dropdown">
                        <a href="<?php echo $basePath; ?>pages/profile.php">My Profile</a>
                        <a href="<?php echo $basePath; ?>pages/orders.php">My Orders</a>
                        <a href="<?php echo $basePath; ?>process/logout.php">Logout</a>
                    </div>


                </div>
                <?php else: ?>
                <div class="auth-links">
                    <a href="<?php echo $basePath; ?>pages/login.php">Login</a>
                    <a href="<?php echo $basePath; ?>pages/register.php">Register</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="toast-container">
        <?php
        // Display messages if they exist
        if (function_exists('getMessage')) {
            $messageOutput = getMessage();
            if ($messageOutput) {
                echo $messageOutput;
            }
        }
        ?>
    </div>
    <style>
    /* --- Original Header Styles --- */
    header {
        background: #fff;
        box-shadow: 0 2px 12px rgba(44, 62, 80, 0.07);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    header .container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 18px;
        height: 70px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .logo h1 {
        font-size: 1.7rem;
        color: #4a89dc;
        margin: 0;
        font-weight: 700;
    }

    .logo a {
        color: #4a89dc;
        text-decoration: none;
    }

    nav ul {
        display: flex;
        gap: 22px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    nav ul li a {
        color: #2c3e50;
        font-size: 1.08rem;
        font-weight: 500;
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 5px;
        transition: background 0.2s, color 0.2s;
    }

    nav ul li a.active,
    nav ul li a:hover {
        background: #f0f7ff;
        color: #4a89dc;
    }

    .user-actions {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .search-form input[type="text"] {
        padding: 7px 12px;
        border: 1px solid #dbe6f3;
        border-radius: 5px 0 0 5px;
        font-size: 1rem;
        background: #f8fafc;
        outline: none;
        transition: border 0.2s;
        width: 180px;
    }

    .search-form button {
        padding: 7px 12px;
        border: 1px solid #4a89dc;
        background: #4a89dc;
        color: #fff;
        border-radius: 0 5px 5px 0;
        font-size: 1rem;
        cursor: pointer;
        transition: background 0.2s;
        border-left: none;
    }

    .search-form button:hover {
        background: #357ab8;
    }

    .cart-icon {
        position: relative;
    }

    .cart-icon a {
        color: #4a89dc;
        font-size: 1.3rem;
        position: relative;
        text-decoration: none;
    }

    .cart-count {
        position: absolute;
        top: -8px;
        right: -10px;
        background: #e74c3c;
        color: #fff;
        font-size: 0.75rem;
        font-weight: bold;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 18px;
        line-height: 1;
        box-shadow: 0 2px 4px rgba(231, 76, 60, 0.3);
    }

    .user-menu {
        position: relative;
    }

    .user-avatar img {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 2px solid #4a89dc;
    }

    .user-dropdown {
        display: none;
        position: absolute;
        right: 0;
        top: 48px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(44, 62, 80, 0.10);
        border-radius: 8px;
        min-width: 150px;
        z-index: 10;
        overflow: hidden;
    }

    .user-menu:hover .user-dropdown {
        display: block;
    }

    .user-dropdown a {
        display: block;
        padding: 10px 18px;
        color: #2c3e50;
        text-decoration: none;
        transition: background 2.2s;
    }

    .user-dropdown a:hover {
        background: #f0f7ff;
        color: #4a89dc;
    }

    .auth-links a {
        color: #4a89dc;
        font-weight: 500;
        margin-left: 10px;
        text-decoration: none;
        transition: color 0.2s;
    }

    .auth-links a:hover {
        color: #357ab8;
        text-decoration: underline;
    }

    @media (max-width: 900px) {
        header .container {
            flex-wrap: wrap;
            height: auto;
            gap: 10px;
            padding: 10px 8px;
        }

        nav {
            order: 3;
            width: 100%;
        }

        nav ul {
            justify-content: center;
        }

        .user-actions {
            order: 2;
        }

        .logo {
            order: 1;
        }
    }

    /* --- START: Toast Notification Styles --- */
    .toast-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1050;
    }

    .toast {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        min-width: 300px;
        margin-top: 10px;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.4s ease-in-out;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .toast-header {
        display: flex;
        align-items: center;
        padding: 8px 12px;
        border-bottom: 1px solid #e9ecef;
        font-weight: bold;
    }

    .toast-header .me-auto {
        margin-right: auto;
    }

    .toast-header i {
        margin-right: 8px;
        font-size: 1.1rem;
    }

    .toast.success .toast-header {
        color: #155724;
        background-color: #d4edda;
    }

    .toast.error .toast-header {
        color: #721c24;
        background-color: #f8d7da;
    }

    .toast-body {
        padding: 12px;
        font-size: 0.95rem;
    }

    .btn-close {
        background: transparent;
        border: none;
        font-size: 1.2rem;
        cursor: pointer;
        opacity: 0.6;
        padding: 0 4px;
    }

    .btn-close:before {
        content: '×';
    }

    .btn-close:hover {
        opacity: 1;
    }

    .user-dropdown {
        display: none;
        position: absolute;
        right: 0;
        top: 48px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(44, 62, 80, 0.10);
        border-radius: 8px;
        min-width: 150px;
        z-index: 10;
        overflow: hidden;
        opacity: 0;
        transform: translateY(10px);
        transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s ease;
        visibility: hidden;
        /* Add a delay before hiding the dropdown */
        transition-delay: 0s, 0s, 0.5s;
    }

    .user-menu:hover .user-dropdown {
        display: block;
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
        /* No delay when showing the dropdown */
        transition-delay: 0s, 0s, 0s;
    }

    /* Keep dropdown visible when hovering over the dropdown itself */
    .user-dropdown:hover {
        display: block;
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
        /* No delay when hovering over dropdown */
        transition-delay: 0s, 0s, 0s;
    }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const toasts = document.querySelectorAll('.toast-container .toast');

        toasts.forEach((toast, index) => {
            // Show the toast with a slight delay for a nice staggered effect
            setTimeout(() => {
                toast.classList.add('show');
            }, 200 * index);

            // Auto-hide after 5 seconds
            const autoHideTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 5000);

            // Hide when the close button is clicked
            const closeButton = toast.querySelector('.btn-close');
            if (closeButton) {
                closeButton.addEventListener('click', () => {
                    clearTimeout(autoHideTimeout); // Stop the auto-hide timer
                    toast.classList.remove('show');
                });
            }
        });
    });
    </script>
</body>

</html>