<?php
require_once '../includes/config.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

// Get cart items
$cartItems = getCartItems();
?>

<div class="container">
    <h1>Shopping Cart</h1>
    
    <div class="cart-container">
        <div class="cart-items">
            <?php if (empty($cartItems)): ?>
                <div class="empty-cart-message">
                    <p>Your cart is empty</p>
                    <a href="products.php" class="btn btn-primary">Continue Shopping</a>
                </div>
            <?php else: ?>
                <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item" data-id="<?php echo $item['product_id']; ?>">
                        <img src="<?php echo getProductImageUrl($item); ?>" alt="<?php echo $item['name']; ?>" class="cart-item-image">
                        <div class="cart-item-details">
                            <div class="cart-item-title"><?php echo $item['name']; ?></div>
                            <div class="cart-item-price"><?php echo formatPrice($item['price']); ?></div>
                            <div class="cart-item-quantity">
                                <button class="decrease-quantity" data-id="<?php echo $item['product_id']; ?>">-</button>
                                <span class="quantity-value"><?php echo $item['quantity']; ?></span>
                                <button class="increase-quantity" data-id="<?php echo $item['product_id']; ?>">+</button>
                            </div>
                        </div>
                        <div class="cart-item-remove" data-id="<?php echo $item['product_id']; ?>">✕</div>
                        <div class="cart-item-total"><?php echo formatPrice($item['price'] * $item['quantity']); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($cartItems)): ?>
        <div class="cart-summary">
            <h2>Order Summary</h2>
            <div class="summary-row">
                <span>Subtotal:</span>
                <span id="subtotal"><?php echo formatPrice(getCartSubtotal()); ?></span>
            </div>
            <div class="summary-row">
                <span>Shipping:</span>
                <span id="shipping"><?php echo formatPrice(5.99); ?></span>
            </div>
            <div class="summary-row">
                <span>Tax:</span>
                <span id="tax"><?php echo formatPrice(getCartTax()); ?></span>
            </div>
            <div class="summary-row total">
                <span>Total:</span>
                <span id="total"><?php echo formatPrice(getCartTotal()); ?></span>
            </div>
            <a href="checkout.php" class="btn btn-primary checkout-btn">Proceed to Checkout</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for quantity buttons
    const decreaseButtons = document.querySelectorAll('.decrease-quantity');
    const increaseButtons = document.querySelectorAll('.increase-quantity');
    const removeButtons = document.querySelectorAll('.cart-item-remove');
    
    // Decrease quantity
    decreaseButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const quantityElement = this.nextElementSibling;
            const currentQuantity = parseInt(quantityElement.textContent);
            const cartItem = this.closest('.cart-item');
            
            if (currentQuantity > 1) {
                updateCartItemQuantity(productId, currentQuantity - 1, quantityElement, cartItem);
            } else {
                removeCartItem(productId, cartItem);
            }
        });
    });
    
    // Increase quantity
    increaseButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const quantityElement = this.previousElementSibling;
            const currentQuantity = parseInt(quantityElement.textContent);
            const cartItem = this.closest('.cart-item');
            
            updateCartItemQuantity(productId, currentQuantity + 1, quantityElement, cartItem);
        });
    });
    
    // Remove item
    removeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const cartItem = this.closest('.cart-item');
            
            if (confirm('Are you sure you want to remove this item from your cart?')) {
                removeCartItem(productId, cartItem);
            }
        });
    });
});

function updateCartItemQuantity(productId, quantity, quantityElement, cartItem) {
    fetch('../process/update-cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            quantityElement.textContent = quantity;
            // Update product total price in the same row
            if (cartItem) {
                const price = parseFloat(cartItem.querySelector('.cart-item-price').textContent.replace('$',''));
                cartItem.querySelector('.cart-item-total').textContent = '$' + (price * quantity).toFixed(2);
            }
            // Update cart count in header
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }
            // Update cart total
            updateCartTotal();
        } else {
            showToast('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred. Please try again.', 'error');
    });
}

function removeCartItem(productId, cartItem) {
    fetch('../process/update-cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity=0'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove item from DOM
            cartItem.remove();
            
            // Update cart count in header
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }
            
            // Update cart total
            updateCartTotal();
            
            // Check if cart is empty
            const cartItems = document.querySelectorAll('.cart-item');
            if (cartItems.length === 0) {
                location.reload(); // Reload to show empty cart message
            }
        } else {
            showToast('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred. Please try again.', 'error');
    });
}

function updateCartTotal() {
    fetch('../process/get-cart-total.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('subtotal').textContent = '$' + data.subtotal;
            document.getElementById('tax').textContent = '$' + data.tax;
            document.getElementById('total').textContent = '$' + data.total;
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function showToast(message, type = 'info') {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.textContent = message;
    
    // Add to DOM
    document.body.appendChild(toast);
    
    // Show toast
    setTimeout(() => {
        toast.classList.add('show');
    }, 10);
    
    // Remove after 3 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            toast.remove();
        }, 300);
    }, 3000);
}
</script>

<?php require_once '../includes/footer.php'; ?>

<style>
body {
    background: #f4f7fa;
}
.container {
    max-width: 1100px;
    margin: 40px auto 0 auto;
    padding: 0 18px;
}
.cart-container {
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
    margin-top: 30px;
}
.cart-items {
    flex: 2;
    min-width: 320px;
}
.cart-item {
    display: flex;
    align-items: center;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(44,62,80,0.07);
    margin-bottom: 22px;
    padding: 18px 20px;
    position: relative;
    transition: box-shadow 0.2s;
}
.cart-item:hover {
    box-shadow: 0 6px 24px rgba(74,137,220,0.13);
}
.cart-item-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 22px;
    background: #f4f7fa;
}
.cart-item-details {
    flex: 1;
}
.cart-item-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #4a89dc;
    margin-bottom: 6px;
}
.cart-item-price {
    color: #27ae60;
    font-size: 1.05rem;
    margin-bottom: 10px;
}
.cart-item-quantity {
    display: flex;
    align-items: center;
    gap: 8px;
}
.cart-item-quantity button {
    background: #4a89dc;
    color: #fff;
    border: none;
    border-radius: 4px;
    width: 28px;
    height: 28px;
    font-size: 1.1rem;
    cursor: pointer;
    transition: background 0.2s;
}
.cart-item-quantity button:hover {
    background: #357ab8;
}
.cart-item-remove {
    color: #e74c3c;
    font-size: 1.3rem;
    cursor: pointer;
    margin-left: 18px;
    transition: color 0.2s;
}
.cart-item-remove:hover {
    color: #c0392b;
}
.cart-item-total {
    font-weight: bold;
    color: #2c3e50;
    margin-left: 24px;
    font-size: 1.1rem;
}
.cart-summary {
    flex: 1;
    min-width: 280px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(44,62,80,0.07);
    padding: 28px 24px;
    height: fit-content;
}
.cart-summary h2 {
    font-size: 1.3rem;
    color: #2c3e50;
    margin-bottom: 22px;
    font-weight: 700;
}
.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 1.08rem;
}
.summary-row.total {
    font-size: 1.15rem;
    font-weight: bold;
    color: #4a89dc;
    margin-top: 18px;
}
.checkout-btn {
    display: block;
    width: 100%;
    margin-top: 28px;
    background: #4a89dc;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 13px 0;
    font-size: 1.08rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    text-align: center;
    text-decoration: none;
}
.checkout-btn:hover {
    background: #357ab8;
}
.empty-cart-message {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(44,62,80,0.07);
    padding: 40px 0;
    text-align: center;
    color: #888;
    font-size: 1.15rem;
    margin-top: 40px;
}
.empty-cart-message .btn-primary {
    margin-top: 18px;
    background: #4a89dc;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 12px 32px;
    font-size: 1.05rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.2s;
}
.empty-cart-message .btn-primary:hover {
    background: #357ab8;
}
.toast {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #333;
    color: #fff;
    padding: 12px 20px;
    border-radius: 4px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.3s, transform 0.3s;
    z-index: 1000;
}
.toast.show {
    opacity: 1;
    transform: translateY(0);
}
.toast-success {
    background: #27ae60;
}
.toast-error {
    background: #e74c3c;
}
.toast-info {
    background: #3498db;
}
@media (max-width: 900px) {
    .cart-container {
        flex-direction: column;
    }
    .cart-summary {
        margin-top: 30px;
    }
}
</style>
