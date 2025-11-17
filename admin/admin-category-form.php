<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

require_once '../includes/config.php';

// Get category ID from URL
$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = null;

// If editing existing category
if ($categoryId) {
    try {
        // Correct SQL with table name
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$categoryId]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$category) {
            setMessage('error', 'Category not found');
            header('Location: admin-categories.php');
            exit;
        }
    } catch (PDOException $e) {
        setMessage('error', 'Database error: ' . $e->getMessage());
        header('Location: admin-categories.php');
        exit;
    }
}


// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    
    // Handle image upload
    $image = $category ? $category['image'] : '';
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileInfo = pathinfo($_FILES['image']['name']);
        $extension = strtolower($fileInfo['extension']);
        
        // Check if file is an image
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
            // Generate unique filename
            $filename = uniqid() . '.' . $extension;
            $destination = '../assets/images/' . $filename;
            
            // Upload file
            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $image = $filename;
            }
        }
    }
    
    // Validate form data
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Category name is required';
    }
    
    // If no errors, save category
    if (empty($errors)) {
        try {
            if ($categoryId) {
                // Update existing category
                $stmt = $pdo->prepare("
                    UPDATE categories SET 
                    name = ?, 
                    description = ?, 
                    image = ?
                    WHERE id = ?
                ");
                
                $stmt->execute([$name, $description, $image, $categoryId]);
                
                setMessage('success', 'Category has been updated successfully');
            } else {
                // Insert new category
                $stmt = $pdo->prepare("
                    INSERT INTO categories (name, description, image)
                    VALUES (?, ?, ?)
                ");
                
                $stmt->execute([$name, $description, $image]);
                
                setMessage('success', 'Category has been added successfully');
            }
            
            header('Location: admin-categories.php');
            exit;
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $categoryId ? 'Edit Category' : 'Add New Category'; ?> - ShopEasy Admin</title>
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
                <li><a href="admin-categories.php" class="active"><i class="fas fa-tags"></i> Categories</a></li>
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
                    <h1><?php echo $categoryId ? 'Edit Category' : 'Add New Category'; ?></h1>
                </div>
                <div class="header-user">
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <img src="https://via.placeholder.com/40" alt="Admin" class="user-avatar">
                </div>
            </div>
            
            <!-- Content -->
            <div class="content">
                <?php echo getMessage(); ?>
                
                <div class="form-container">
                    <form method="post" action="admin-category-form.php<?php echo $categoryId ? '?id=' . $categoryId : ''; ?>" 
                          enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="name">Category Name *</label>
                            <input type="text" id="name" name="name" required 
                                   value="<?php echo $category ? $category['name'] : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="5"><?php echo $category ? $category['description'] : ''; ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Category Image</label>
                            <div class="image-upload">
                                <?php if ($category && $category['image']): ?>
                                <div class="current-image">
                                    <img src="../assets/images/<?php echo $category['image']; ?>" alt="Current Image">
                                </div>
                                <?php endif; ?>
                                <input type="file" id="image" name="image" accept="image/*">
                                <p class="help-text">Accepted formats: JPG, PNG, GIF. Max size: 2MB.</p>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <?php echo $categoryId ? 'Update Category' : 'Add Category'; ?>
                            </button>
                            <a href="admin-categories.php" class="btn btn-secondary">Cancel</a>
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
</body>
</html>
