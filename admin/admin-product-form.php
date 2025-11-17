<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isAdmin()) {
    redirect('../index.php');
    exit;
}

$message = '';
$messageType = '';

// Get product ID from URL if editing
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

// If editing existing product
if ($productId) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            setMessage('error', 'Product not found');
            header('Location: admin-products.php');
            exit;
        }
    } catch (PDOException $e) {
        setMessage('error', 'Database error: ' . $e->getMessage());
        header('Location: admin-products.php');
        exit;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate and sanitize input
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $price = (float)$_POST['price'];
        $categoryId = (int)$_POST['category_id'];
        $stockQuantity = (int)$_POST['stock_quantity'];
        $featured = isset($_POST['featured']) ? 1 : 0;
        $image = $product ? $product['image'] : '';

        // Validate required fields
        if (empty($name) || $price <= 0 || $stockQuantity < 0) {
            throw new Exception("Please fill in all required fields with valid values.");
        }

        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $maxSize = 5 * 1024 * 1024; // 5MB

            if (!in_array($_FILES['image']['type'], $allowedTypes)) {
                throw new Exception("Only JPG, PNG, and GIF images are allowed.");
            }

            if ($_FILES['image']['size'] > $maxSize) {
                throw new Exception("Image size must be less than 5MB.");
            }

            $uploadDir = '../assets/images/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $extension;
            $uploadPath = $uploadDir . $filename;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                throw new Exception("Failed to upload image.");
            }

            // Delete old image if exists
            if ($product && !empty($product['image']) && file_exists('../' . $product['image'])) {
                unlink('../' . $product['image']);
            }

            $image = 'assets/images/' . $filename;
        }

        // Update or insert product
        if ($productId) {
            // Update existing product
            $stmt = $pdo->prepare("
                UPDATE products SET 
                name = ?, description = ?, price = ?, category_id = ?, 
                image = ?, stock_quantity = ?, featured = ?
                WHERE id = ?
            ");
            $stmt->execute([$name, $description, $price, $categoryId, $image, $stockQuantity, $featured, $productId]);
            
            $message = "Product updated successfully!";
        } else {
            // Insert new product
            $stmt = $pdo->prepare("
                INSERT INTO products (name, description, price, category_id, image, stock_quantity, featured)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$name, $description, $price, $categoryId, $image, $stockQuantity, $featured]);
            
            $message = "Product added successfully!";
        }
        
        $messageType = "success";

    } catch (Exception $e) {
        $message = $e->getMessage();
        $messageType = "error";
    }
}

// Get categories for dropdown
$categories = getAllCategories();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $productId ? 'Edit Product' : 'Add New Product'; ?> - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="admin-styles.css">
    <style>
        .image-upload {
            margin-bottom: 20px;
        }
        .current-image {
            margin-bottom: 15px;
        }
        .current-image img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .image-preview {
            margin-top: 15px;
        }
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .help-text {
            color: #6c757d;
            font-size: 0.875rem;
            margin-top: 5px;
        }
    </style>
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
                <li><a href="admin-logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="header-title">
                    <h1><?php echo $productId ? 'Edit Product' : 'Add New Product'; ?></h1>
                </div>
                <div class="header-user">
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <img src="https://via.placeholder.com/40" alt="Admin" class="user-avatar">
                </div>
            </div>
            
            <!-- Content -->
            <div class="content">
                <div class="content-header">
                    <h2><?php echo $productId ? 'Edit Product' : 'Add New Product'; ?></h2>
                    <a href="admin-products.php" class="btn btn-secondary">Back to Products</a>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="form-container">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Product Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required
                                       value="<?php echo $product ? $product['name'] : ''; ?>">
                                <div class="invalid-feedback">
                                    Please provide a product name.
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="category_id">Category *</label>
                                <select class="form-control" id="category_id" name="category_id" required>
                                    <option value="">Select a category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" 
                                                <?php echo ($product && $product['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">
                                    Please select a category.
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?php echo $product ? $product['description'] : ''; ?></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="price">Price ($) *</label>
                                <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required
                                       value="<?php echo $product ? $product['price'] : ''; ?>">
                                <div class="invalid-feedback">
                                    Please provide a valid price.
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="stock_quantity">Stock Quantity *</label>
                                <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" min="0" required
                                       value="<?php echo $product ? $product['stock_quantity'] : ''; ?>">
                                <div class="invalid-feedback">
                                    Please provide a valid stock quantity.
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Product Image</label>
                            <div class="image-upload">
                                <?php if ($product && !empty($product['image'])): ?>
                                <div class="current-image">
                                    <img src="../<?php echo $product['image']; ?>" alt="Current Image">
                                </div>
                                <?php endif; ?>
                                <input type="file" id="image" name="image" accept="image/*">
                                <p class="help-text">Accepted formats: JPG, PNG, GIF. Max size: 5MB.</p>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" id="featured" name="featured" 
                                       <?php echo ($product && $product['featured']) ? 'checked' : ''; ?>>
                                <label for="featured">Featured Product</label>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <?php echo $productId ? 'Update Product' : 'Add Product'; ?>
                            </button>
                            <a href="admin-products.php" class="btn btn-secondary">Cancel</a>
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
        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            
            forms.forEach(form => {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    
                    form.classList.add('was-validated');
                });
            });
            
            // Image preview
            const imageInput = document.getElementById('image');
            if (imageInput) {
                imageInput.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        
                        reader.addEventListener('load', function() {
                            // Create or update preview
                            let preview = document.querySelector('.image-preview');
                            if (!preview) {
                                preview = document.createElement('div');
                                preview.className = 'image-preview';
                                imageInput.parentNode.appendChild(preview);
                            }
                            
                            preview.innerHTML = `<img src="${reader.result}" alt="Preview" class="preview-image">`;
                        });
                        
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
</body>
</html>
