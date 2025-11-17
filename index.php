<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
require_once 'includes/functions.php';
?>

<main>
    <!-- Home Section -->
    <section id="home" class="hero section active">
        <div class="container">
            <h2>Special Offers This Week</h2>
            <p>Up to 50% off on selected items</p>
            <a href="pages/products.php" class="btn btn-primary">Shop Now</a>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section id="featured" class="section">
        <div class="container">
            <h2>Featured Products</h2>
            <div class="product-grid">
                <?php
                try {
                    $stmt = $pdo->query("SELECT * FROM products WHERE featured = 1 LIMIT 8");
                    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (empty($products)) {
                        echo '<p>No featured products found.</p>';
                    } else {
                        foreach ($products as $product) {
                            echo '<div class="product-card">';
                            echo '<div class="product-image">';
                            $imageSrc = !empty($product['image']) ? 'assets/images/' . $product['image'] : 'https://via.placeholder.com/400x400/95a5a6/ffffff?text=Product';
                            echo '<img src="' . $imageSrc . '" alt="' . $product['name'] . '">';                            
                            echo '</div>';
                            echo '<div class="product-info">';
                            echo '<h3>' . $product['name'] . '</h3>';
                            echo '<p>$' . number_format($product['price'], ) . '</p>';
                            echo '<button class="add-to-cart" data-id="' . $product['id'] . '">Add to Cart</button>';
                            echo '</div>';
                            echo '</div>';
                        }
                    }
                } catch (PDOException $e) {
                    echo '<p>Error: ' . $e->getMessage() . '</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="section">
        <div class="container">
            <h2>Shop by Category</h2>
            <div class="category-grid">
                <?php
                try {
                    $stmt = $pdo->query("SELECT * FROM categories LIMIT 8");
                    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (empty($categories)) {
                        echo '<p>No categories found.</p>';
                    } else {
                        foreach ($categories as $category) {
                            echo '<div class="category-card">';
                            echo '<img src="assets/images/' . ($category['image'] ?: 'category-placeholder.jpg') . '" alt="' . $category['name'] . '">';
                            echo '<h3>' . $category['name'] . '</h3>';
                            echo '</div>';
                        }
                    }
                } catch (PDOException $e) {
                    echo '<p>Error: ' . $e->getMessage() . '</p>';
                }
                ?>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>
<script src="assets/js/script.js"></script>
</body>
</html>

<style>
body {
    background: #f4f7fa;
    font-family: 'Segoe UI', Arial, sans-serif;
    color: #2c3e50;
}
.hero.section {
    background: linear-gradient(90deg, #4a89dc 0%, #6dc6e7 100%);
    color: #fff;
    padding: 70px 0 60px 0;
    text-align: center;
    border-radius: 0 0 30px 30px;
    margin-bottom: 40px;
}
.hero .container h2 {
    font-size: 2.8rem;
    font-weight: 700;
    margin-bottom: 18px;
}
.hero .container p {
    font-size: 1.3rem;
    margin-bottom: 30px;
}
.btn.btn-primary {
    background: #fff;
    color: #4a89dc;
    padding: 14px 38px;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: bold;
    border: none;
    box-shadow: 0 2px 10px rgba(44,62,80,0.08);
    transition: background 0.2s, color 0.2s;
    text-decoration: none;
    display: inline-block;
}
.btn.btn-primary:hover {
    background: #4a89dc;
    color: #fff;
}
.section {
    margin-bottom: 50px;
}
.section h2 {
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 28px;
    font-weight: 700;
    text-align: center;
}
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 28px;
}
.product-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(44,62,80,0.08);
    padding: 22px 18px 18px 18px;
    text-align: center;
    transition: box-shadow 0.2s, transform 0.2s;
    position: relative;
}
.product-card:hover {
    box-shadow: 0 8px 32px rgba(74,137,220,0.13);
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
.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 24px;
}
.category-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(44,62,80,0.08);
    padding: 18px 10px 14px 10px;
    text-align: center;
    transition: box-shadow 0.2s, transform 0.2s;
    position: relative;
}
.category-card:hover {
    box-shadow: 0 8px 32px rgba(74,137,220,0.13);
    transform: translateY(-4px) scale(1.03);
}
.category-card img {
    width: 100%;
    max-width: 90px;
    height: 90px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
    background: #f4f7fa;
}
.category-card h3 {
    font-size: 1.08rem;
    color: #8e44ad;
    font-weight: 600;
    margin-bottom: 0;
}
@media (max-width: 700px) {
    .hero.section {
        padding: 40px 0 30px 0;
    }
    .section h2 {
        font-size: 1.3rem;
    }
    .product-grid, .category-grid {
        grid-template-columns: 1fr 1fr;
    }
}
@media (max-width: 480px) {
    .product-grid, .category-grid {
        grid-template-columns: 1fr;
    }
}
</style>
