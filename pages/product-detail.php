<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

// Get product ID from URL
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get product details
$product = getProductById($productId);

if (!$product) {
    setMessage('error', 'Product not found');
    redirect('products.php');
}
?>

<div class="container">
    <div class="product-detail-container">
        <div class="product-image-container">
            <img src="../assets/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="main-image">
            <div class="thumbnail-images">
                <img src="../assets/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="thumbnail active">
                <!-- Additional thumbnails would go here -->
            </div>
        </div>
        
        <div class="product-info-container">
            <h1><?php echo $product['name']; ?></h1>
            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
            <div class="product-description">
                <?php echo nl2br($product['description']); ?>
            </div>
            
            <div class="product-meta">
                <div><span>Availability:</span> <?php echo $product['stock_quantity'] > 0 ? 'In Stock' : 'Out of Stock'; ?></div>
                <div><span>Category:</span> <?php echo getCategoryName($product['category_id']); ?></div>
            </div>
            
            <?php if ($product['stock_quantity'] > 0): ?>
            <div class="quantity-selector">
                <button type="button" class="decrease-quantity">-</button>
                <input type="number" class="quantity-input" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>">
                <button type="button" class="increase-quantity">+</button>
            </div>
            
            <div class="product-actions">
                <button class="add-to-cart-btn btn btn-primary" data-id="<?php echo $product['id']; ?>">Add to Cart</button>
                <button class="buy-now-btn btn">Buy Now</button>
            </div>
            <?php else: ?>
            <div class="out-of-stock">
                <p>This product is currently out of stock.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="product-tabs">
        <div class="tab-buttons">
            <button class="tab-button active" data-tab="description">Description</button>
            <button class="tab-button" data-tab="specifications">Specifications</button>
            <button class="tab-button" data-tab="reviews">Reviews</button>
        </div>
        
        <div class="tab-content">
            <div id="description" class="tab-pane active">
                <h3>Product Description</h3>
                <p><?php echo nl2br($product['description']); ?></p>
            </div>
            
            <div id="specifications" class="tab-pane">
                <h3>Specifications</h3>
                <table class="specifications-table">
                    <tr>
                        <td>Product Name</td>
                        <td><?php echo $product['name']; ?></td>
                    </tr>
                    <tr>
                        <td>Category</td>
                        <td><?php echo getCategoryName($product['category_id']); ?></td>
                    </tr>
                    <tr>
                        <td>Price</td>
                        <td>$<?php echo number_format($product['price'], 2); ?></td>
                    </tr>
                    <tr>
                        <td>Stock</td>
                        <td><?php echo $product['stock_quantity']; ?></td>
                    </tr>
                </table>
            </div>
            
            <div id="reviews" class="tab-pane">
                <h3>Customer Reviews</h3>
                <p>There are no reviews yet.</p>
                <div class="add-review">
                    <h4>Be the first to review "<?php echo $product['name']; ?>"</h4>
                    <p>You must be <a href="login.php">logged in</a> to post a review.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="related-products">
        <h2>Related Products</h2>
        <div class="product-grid">
            <?php
            $relatedProducts = getProductsByCategory($product['category_id'], 4);
            
            if (empty($relatedProducts)) {
                echo '<p>No related products found.</p>';
            } else {
                foreach ($relatedProducts as $relatedProduct) {
                    // Skip the current product
                    if ($relatedProduct['id'] == $product['id']) {
                        continue;
                    }
                    
                    echo '<div class="product-card">';
                    echo '<div class="product-image">';
                    echo '<a href="product-detail.php?id=' . $relatedProduct['id'] . '">';
                    echo '<img src="../assets/images/' . $relatedProduct['image'] . '" alt="' . $relatedProduct['name'] . '">';
                    echo '</a>';
                    echo '</div>';
                    echo '<div class="product-info">';
                    echo '<h3><a href="product-detail.php?id=' . $relatedProduct['id'] . '">' . $relatedProduct['name'] . '</a></h3>';
                    echo '<p>$' . number_format($relatedProduct['price'], 2) . '</p>';
                    echo '<button class="add-to-cart" data-id="' . $relatedProduct['id'] . '">Add to Cart</button>';
                    echo '</div>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addToCartBtn = document.querySelector('.add-to-cart-btn');
    const quantityInput = document.querySelector('.quantity-input');
    
    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const quantity = parseInt(quantityInput ? quantityInput.value : 1);
            
            // Validate inputs
            if (!productId || isNaN(productId)) {
                showToast('Invalid product', 'error');
                return;
            }
            
            if (isNaN(quantity) || quantity < 1) {
                showToast('Invalid quantity', 'error');
                return;
            }
            
            // Show loading state
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
            
            // Send AJAX request
            fetch(`${getBasePath()}process/add-to-cart.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId + '&quantity=' + quantity
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Update cart count if element exists
                    const cartCount = document.querySelector('.cart-count');
                    if (cartCount) {
                        cartCount.textContent = data.cart_count || '0';
                    }
                    
                    // Show success message
                    showToast('Product added to cart successfully!', 'success');
                    
                    // Visual feedback
                    this.textContent = 'Added!';
                    this.classList.add('btn-success');
                    
                    setTimeout(() => {
                        this.textContent = 'Add to Cart';
                        this.classList.remove('btn-success');
                    }, 1000);
                } else {
                    showToast(data.message || 'Failed to add product to cart', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred. Please try again.', 'error');
            })
            .finally(() => {
                // Reset button state
                this.disabled = false;
                if (this.textContent.includes('Adding...')) {
                    this.textContent = 'Add to Cart';
                }
            });
        });
    }
    
    // Rest of your existing code...
});

</script>

<?php require_once '../includes/footer.php'; ?>

<?php
// Helper function to get category name
function getCategoryName($categoryId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
        $stmt->execute([$categoryId]);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        return 'Unknown';
    }
}
?>
