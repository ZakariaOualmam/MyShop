<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

// Get category ID from URL
$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get category details
$category = null;
$products = [];

if ($categoryId) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$categoryId]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($category) {
            // Get products in this category
            $stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY name");
            $stmt->execute([$categoryId]);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        setMessage('error', 'Database error: ' . $e->getMessage());
    }
}

// Get all categories for sidebar
$allCategories = getAllCategories();
?>

<div class="container">
    <h1><?php echo $category ? $category['name'] : 'All Categories'; ?></h1>
    
    <div class="categories-container">
        <div class="categories-sidebar">
            <h3>Categories</h3>
            <ul>
                <li><a href="categories.php" <?php echo !$categoryId ? 'class="active"' : ''; ?>>All Categories</a></li>
                <?php foreach ($allCategories as $cat): ?>
                    <li>
                        <a href="categories.php?id=<?php echo $cat['id']; ?>" <?php echo $categoryId == $cat['id'] ? 'class="active"' : ''; ?>>
                            <?php echo $cat['name']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <div class="categories-content">
            <?php if ($category): ?>
                <div class="category-header">
                    <?php if ($category['image']): ?>
                        <img src="../assets/images/<?php echo $category['image']; ?>" alt="<?php echo $category['name']; ?>">
                    <?php endif; ?>
                    <div>
                        <h2><?php echo $category['name']; ?></h2>
                        <?php if ($category['description']): ?>
                            <p><?php echo $category['description']; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="category-products">
                    <h3>Products in this Category</h3>
                    <?php if (empty($products)): ?>
                        <p>No products found in this category.</p>
                    <?php else: ?>
                        <div class="product-grid">
                            <?php foreach ($products as $product): ?>
                                <div class="product-card">
                                    <div class="product-image">
                                        <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                                            <img src="../assets/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                                        </a>
                                    </div>
                                    <div class="product-info">
                                        <h3><a href="product-detail.php?id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a></h3>
                                        <p>$<?php echo number_format($product['price'], 2); ?></p>
                                        <button class="add-to-cart" data-id="<?php echo $product['id']; ?>">Add to Cart</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="all-categories">
                    <h2>Browse Categories</h2>
                    <?php if (empty($allCategories)): ?>
                        <p>No categories found.</p>
                    <?php else: ?>
                        <div class="category-grid">
                            <?php foreach ($allCategories as $cat): ?>
                                <div class="category-card">
                                    <a href="categories.php?id=<?php echo $cat['id']; ?>">
                                        <?php if ($cat['image']): ?>
                                            <img src="../assets/images/<?php echo $cat['image']; ?>" alt="<?php echo $cat['name']; ?>">
                                        <?php else: ?>
                                            <img src="../assets/images/category-placeholder.jpg" alt="<?php echo $cat['name']; ?>">
                                        <?php endif; ?>
                                        <h3><?php echo $cat['name']; ?></h3>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.categories-container {
    display: grid;
    grid-template-columns: 250px 1fr;
    gap: 30px;
    margin-top: 30px;
}

.categories-sidebar ul {
    list-style: none;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    padding: 20px;
}

.categories-sidebar li {
    margin-bottom: 10px;
}

.categories-sidebar a {
    display: block;
    padding: 8px 10px;
    border-radius: 4px;
    transition: background-color 0.3s;
}

.categories-sidebar a:hover, .categories-sidebar a.active {
    background-color: #f0f7ff;
    color: #4a89dc;
}

.categories-content {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    padding: 20px;
}

.category-header {
    display: flex;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.category-header img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 20px;
}

.category-header h2 {
    margin-bottom: 10px;
    color: #2c3e50;
}

.category-products h3 {
    margin-bottom: 20px;
    color: #2c3e50;
}

.all-categories h2 {
    margin-bottom: 20px;
    color: #2c3e50;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
}

.category-card {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s;
}

.category-card:hover {
    transform: translateY(-5px);
}

.category-card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

.category-card h3 {
    padding: 15px;
    text-align: center;
    margin: 0;
    color: #2c3e50;
}

@media (max-width: 768px) {
    .categories-container {
        grid-template-columns: 1fr;
    }
    
    .category-header {
        flex-direction: column;
        text-align: center;
    }
    
    .category-header img {
        margin-right: 0;
        margin-bottom: 15px;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
