<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

// Get all categories
$categories = getAllCategories();
?>

<div class="container">
    <h1>Product Categories</h1>
    
    <div class="categories-container">
        <?php if (empty($categories)): ?>
            <div class="empty-categories">
                <p>No categories found.</p>
            </div>
        <?php else: ?>
            <div class="categories-grid">
                <?php foreach ($categories as $category): ?>
                    <div class="category-card">
                        <a href="products.php?category=<?php echo $category['id']; ?>">
                            <div class="category-image">
                                <img src="../assets/images/<?php echo $category['image'] ?: 'category-placeholder.jpg'; ?>" 
                                     alt="<?php echo $category['name']; ?>">
                            </div>
                            <div class="category-info">
                                <h3><?php echo $category['name']; ?></h3>
                                <?php if ($category['description']): ?>
                                    <p><?php echo $category['description']; ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
body {
    background: #f4f7fa;
}
.container {
    max-width: 1200px;
    margin: 40px auto 0 auto;
    padding: 0 18px;
}
.container h1 {
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 30px;
    font-weight: 700;
    text-align: center;
}
.categories-container {
    margin-top: 20px;
}
.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}
.category-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(44,62,80,0.08);
    overflow: hidden;
    transition: box-shadow 0.2s, transform 0.2s;
    position: relative;
}
.category-card:hover {
    box-shadow: 0 8px 32px rgba(74,137,220,0.13);
    transform: translateY(-4px) scale(1.02);
}
.category-card a {
    text-decoration: none;
    color: inherit;
    display: block;
}
.category-image {
    width: 100%;
    height: 200px;
    overflow: hidden;
    background: #f4f7fa;
}
.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}
.category-card:hover .category-image img {
    transform: scale(1.05);
}
.category-info {
    padding: 20px;
    text-align: center;
}
.category-info h3 {
    font-size: 1.3rem;
    color: #4a89dc;
    margin-bottom: 8px;
    font-weight: 600;
}
.category-info p {
    color: #888;
    font-size: 0.98rem;
    margin: 0;
    line-height: 1.4;
}
.empty-categories {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(44,62,80,0.07);
    padding: 40px;
    text-align: center;
    color: #888;
    font-size: 1.1rem;
}
@media (max-width: 900px) {
    .categories-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
}
@media (max-width: 600px) {
    .categories-grid {
        grid-template-columns: 1fr;
    }
    .container h1 {
        font-size: 1.5rem;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
