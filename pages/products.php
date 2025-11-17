<?php
require_once '../includes/config.php';
require_once '../includes/header.php';


// Get search query if exists
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Get category ID if exists
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;


// Get products
if ($search) {
    $products = searchProducts($search);
    $pageTitle = "Search Results for '$search'";
} elseif ($categoryId) {
    $products = getProductsByCategory($categoryId);
    // Use a prepared statement to prevent SQL injection
    $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
    $stmt->execute([$categoryId]);
    $category = $stmt->fetchColumn();
    $pageTitle = $category ? $category : "Products";
} else {
    // Change from getFeaturedProducts(12) to getAllProducts() to show all products
    $products = getAllProducts();
    $pageTitle = "All Products";
}

?>

<style>
    body {
        background: #f4f7fa;
    }

    .container {
        max-width: 1200px;
        margin: 40px auto 0 auto;
        padding: 0 18px;
    }

    .products-filter {
        display: flex;
        gap: 36px;
        margin-top: 30px;
    }

    .filter-categories {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 12px rgba(44, 62, 80, 0.07);
        padding: 24px 18px;
        min-width: 210px;
        max-width: 240px;
        height: fit-content;
    }

    .filter-categories h3 {
        color: #4a89dc;
        font-size: 1.1rem;
        margin-bottom: 16px;
        font-weight: 700;
    }

    .filter-categories ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .filter-categories li {
        margin-bottom: 10px;
    }

    .filter-categories a {
        color: #2c3e50;
        text-decoration: none;
        font-size: 1.05rem;
        padding: 7px 12px;
        border-radius: 5px;
        display: block;
        transition: background 0.2s, color 0.2s;
    }

    .filter-categories a.active,
    .filter-categories a:hover {
        background: #f0f7ff;
        color: #4a89dc;
    }

    .products-container {
        flex: 1;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 28px;
    }

    .product-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(44, 62, 80, 0.08);
        padding: 22px 18px 18px 18px;
        text-align: center;
        transition: box-shadow 0.2s, transform 0.2s;
        position: relative;
    }

    .product-card:hover {
        box-shadow: 0 8px 32px rgba(74, 137, 220, 0.13);
        transform: translateY(-4px) scale(1.03);
    }

    .product-image img {
        width: 100%;
        max-width: 140px;
        height: 140px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 16px;
        background: #f4f7fa;
    }

    .product-info h3 {
        font-size: 1.15rem;
        margin-bottom: 8px;
        color: #4a89dc;
        font-weight: 600;
    }

    .product-info p {
        color: #27ae60;
        font-size: 1.08rem;
        margin-bottom: 12px;
    }

    .product-info .add-to-cart {
        background: #4a89dc;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 8px 18px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
    }

    .product-info .add-to-cart:hover {
        background: #357ab8;
    }

    @media (max-width: 900px) {
        .products-filter {
            flex-direction: column;
            gap: 0;
        }

        .filter-categories {
            max-width: 100%;
            margin-bottom: 24px;
        }
    }

    @media (max-width: 700px) {
        .product-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 480px) {
        .product-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container">
    <h1><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></h1>

    <div class="products-filter">
        <div class="filter-categories">
            <h3>Categories</h3>
            <ul>
                <li><a href="products.php" <?php echo !$categoryId ? 'class="active"' : ''; ?>>All Products</a></li>
                <?php
                $categories = getAllCategories();
                foreach ($categories as $category) {
                    $isActive = ($categoryId == $category['id']) ? 'class="active"' : '';
                    $categoryName = htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8');
                    echo '<li><a href="products.php?category=' . $category['id'] . '" ' . $isActive . '>' . $categoryName . '</a></li>';
                }
                ?>
            </ul>
        </div>

        <div class="products-container">
            <?php if (empty($products)): ?>
                <p>No products found.</p>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                                    <img src="../assets/images/<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>">
                                </a>
                            </div>
                            <div class="product-info">
                                <h3><a href="product-detail.php?id=<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
                                <p>$<?php echo number_format($product['price'], 2); ?></p>
                                <button class="add-to-cart" data-id="<?php echo $product['id']; ?>">Add to Cart</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize add to cart buttons
    setupAddToCartButtons();
});
</script>

<?php require_once '../includes/footer.php'; ?>
<script src="../assets/js/script.js"></script>