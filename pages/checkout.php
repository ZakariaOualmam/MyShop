<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check if cart is empty
$cartItems = getCartItems();
if (empty($cartItems)) {
    setMessage('error', 'Your cart is empty');
    redirect('cart.php');
}

// Check if user is logged in
if (!isLoggedIn()) {
    setMessage('error', 'You must be logged in to checkout');
    redirect('login.php');
}

require_once '../includes/header.php';

// Calculate totals
$subtotal = 0;
$shipping = 5.99; // Fixed shipping cost
$taxRate = 0.08; // 8% tax

foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$tax = $subtotal * $taxRate;
$total = $subtotal + $tax + $shipping;

// Process checkout form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // Get form data
    $customerName = sanitize($_POST['customer_name']);
    $customerEmail = sanitize($_POST['customer_email']);
    $customerPhone = sanitize($_POST['customer_phone']);
    $shippingAddress = sanitize($_POST['shipping_address']);
    $shippingCity = sanitize($_POST['shipping_city']);
    $shippingState = sanitize($_POST['shipping_state']);
    $shippingPostalCode = sanitize($_POST['shipping_postal_code']);
    $shippingCountry = sanitize($_POST['shipping_country']);
    $paymentMethod = sanitize($_POST['payment_method']);
    $notes = sanitize($_POST['notes']);
    
    // Create order with proper structure
    $orderData = [
        'user_id' => $_SESSION['user_id'],
        'total_amount' => $total,
        'payment_method' => $paymentMethod,
        'payment_status' => 'pending',
        'status' => 'pending',
        'customer_name' => $customerName,
        'customer_email' => $customerEmail,
        'customer_phone' => $customerPhone,
        'shipping_address' => $shippingAddress,
        'shipping_city' => $shippingCity,
        'shipping_state' => $shippingState,
        'shipping_postal_code' => $shippingPostalCode,
        'shipping_country' => $shippingCountry,
        'notes' => $notes,
        'shipping_cost' => $shipping,
        'tax' => $tax,
        'items' => $cartItems
    ];
    
    $orderId = createOrder($orderData);
    
// Clear cart
function clearCart() {
    if (isLoggedIn()) {
        // For logged-in users, clear from database
        global $pdo;
        $userId = $_SESSION['user_id'];
        
        $stmt = $pdo->prepare("
            DELETE FROM cart_items
            WHERE user_id = ?
        ");
        return $stmt->execute([$userId]);
    } else {
        // For guest users, clear from session
        if (isset($_SESSION['cart'])) {
            unset($_SESSION['cart']);
        }
        return true;
    }
}

}

// Get user information for pre-filling form
$user = getCurrentUser();

// Ensure user data exists
if (!$user) {
    // Set default empty values
    $user = [
        'first_name' => '',
        'last_name' => '',
        'email' => '',
        'phone' => '',
        'address' => '',
        'city' => '',
        'state' => '',
        'postal_code' => '',
        'country' => ''
    ];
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
.container h1 {
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 30px;
    font-weight: 700;
    text-align: center;
}
.checkout-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 40px;
    margin-top: 30px;
}
.checkout-steps {
    display: flex;
    justify-content: center;
    margin-bottom: 40px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(44,62,80,0.07);
    padding: 20px;
}
.step {
    display: flex;
    align-items: center;
    margin: 0 20px;
    opacity: 0.5;
    transition: opacity 0.3s;
}
.step.active, .step.completed {
    opacity: 1;
}
.step-number {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #4a89dc;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 10px;
}
.step.completed .step-number {
    background: #27ae60;
}
.checkout-section {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(44,62,80,0.08);
    padding: 32px;
    margin-bottom: 20px;
}
.checkout-section.hidden {
    display: none;
}
.checkout-section h2 {
    font-size: 1.4rem;
    color: #4a89dc;
    margin-bottom: 24px;
    font-weight: 700;
}
.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}
.form-group {
    flex: 1;
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #2c3e50;
    font-weight: 500;
    font-size: 1.05rem;
}
.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="tel"],
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #dbe6f3;
    border-radius: 6px;
    font-size: 1rem;
    background: #f8fafc;
    transition: border 0.2s;
    box-sizing: border-box;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #4a89dc;
    outline: none;
    background: #fff;
}
.form-group input.error,
.form-group select.error,
.form-group textarea.error {
    border-color: #e74c3c;
    background: #fff5f5;
}
.form-group .error-message {
    color: #e74c3c;
    font-size: 0.9rem;
    margin-top: 5px;
    display: none;
}
.form-group input.error + .error-message,
.form-group select.error + .error-message,
.form-group textarea.error + .error-message {
    display: block;
}
.payment-methods {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}
.payment-method {
    display: flex;
    align-items: center;
    padding: 16px;
    border: 2px solid #f0f0f0;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
}
.payment-method:hover {
    border-color: #4a89dc;
    background: #f0f7ff;
}
.payment-method.selected {
    border-color: #4a89dc;
    background: #f0f7ff;
}
.payment-method i {
    font-size: 1.5rem;
    color: #4a89dc;
    margin-right: 12px;
}
.payment-form {
    background: #f8fafc;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 24px;
}
.payment-form.hidden {
    display: none;
}
.checkout-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    gap: 16px;
}
.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-size: 1.05rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    text-decoration: none;
    display: inline-block;
}
.btn-back {
    background: #95a5a6;
    color: #fff;
}
.btn-back:hover {
    background: #7f8c8d;
}
.btn-continue, .btn-place-order {
    background: #4a89dc;
    color: #fff;
}
.btn-continue:hover, .btn-place-order:hover {
    background: #357ab8;
}
.order-summary {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(44,62,80,0.08);
    padding: 28px;
    height: fit-content;
    position: sticky;
    top: 100px;
}
.order-summary h2 {
    font-size: 1.3rem;
    color: #2c3e50;
    margin-bottom: 20px;
    font-weight: 700;
}
.order-summary-items {
    margin-bottom: 20px;
}
.order-summary-item {
    display: flex;
    align-items: center;
    margin-bottom: 16px;
    padding-bottom: 16px;
    border-bottom: 1px solid #f0f0f0;
}
.order-summary-item:last-child {
    border-bottom: none;
}
.order-summary-item-image {
    width: 50px;
    height: 50px;
    margin-right: 12px;
}
.order-summary-item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 6px;
}
.order-summary-item-details {
    flex: 1;
}
.order-summary-item-name {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 4px;
}
.order-summary-item-quantity {
    color: #888;
    font-size: 0.9rem;
}
.order-summary-item-price {
    font-weight: 600;
    color: #4a89dc;
}
.order-summary-totals {
    border-top: 1px solid #f0f0f0;
    padding-top: 20px;
}
.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 1.05rem;
}
.summary-row.total {
    font-size: 1.2rem;
    font-weight: bold;
    color: #4a89dc;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #f0f0f0;
}
.review-items {
    margin-bottom: 24px;
}
.review-item {
    display: flex;
    align-items: center;
    margin-bottom: 16px;
    padding-bottom: 16px;
    border-bottom: 1px solid #f0f0f0;
}
.review-item-image {
    width: 60px;
    height: 60px;
    margin-right: 16px;
}
.review-item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
}
.review-item-details {
    flex: 1;
}
.review-item-name {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 4px;
}
.review-item-price {
    color: #888;
}
.review-item-total {
    font-weight: 600;
    color: #4a89dc;
}
@media (max-width: 900px) {
    .checkout-container {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    .order-summary {
        position: static;
    }
    .form-row {
        flex-direction: column;
        gap: 0;
    }
    .checkout-actions {
        flex-direction: column;
    }
    .btn {
        width: 100%;
        text-align: center;
    }
}
</style>

<div class="container">
    <h1>Checkout</h1>
    
    <div class="checkout-container">
        <div class="checkout-steps">
            <div class="step active">
                <div class="step-number">1</div>
                <div class="step-title">Shipping</div>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-title">Payment</div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-title">Review</div>
            </div>
        </div>
        
        <form method="post" action="checkout.php">
            <!-- Shipping Information -->
            <div class="checkout-section" id="shipping-section">
                <h2>Shipping Information</h2>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="customer_name">Full Name *</label>
                        <input type="text" id="customer_name" name="customer_name" required 
                               value="<?php echo $user['first_name'] . ' ' . $user['last_name']; ?>">
                    </div>
                    <div class="form-group">
                        <label for="customer_email">Email Address *</label>
                        <input type="email" id="customer_email" name="customer_email" required
                               value="<?php echo $user['email']; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="customer_phone">Phone Number</label>
                        <input type="tel" id="customer_phone" name="customer_phone"
                               value="<?php echo $user['phone']; ?>">
                    </div>
                    <div class="form-group">
                        <label for="shipping_country">Country *</label>
                        <select id="shipping_country" name="shipping_country" required>
                            <option value="">Select Country</option>
                            <option value="US" <?php echo ($user['country'] == 'US') ? 'selected' : ''; ?>>United States</option>
                            <option value="CA" <?php echo ($user['country'] == 'CA') ? 'selected' : ''; ?>>Canada</option>
                            <option value="UK" <?php echo ($user['country'] == 'UK') ? 'selected' : ''; ?>>United Kingdom</option>
                            <option value="AU" <?php echo ($user['country'] == 'AU') ? 'selected' : ''; ?>>Australia</option>
                            <!-- Add more countries as needed -->
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="shipping_address">Address *</label>
                    <input type="text" id="shipping_address" name="shipping_address" required
                           value="<?php echo $user['address']; ?>">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="shipping_city">City *</label>
                        <input type="text" id="shipping_city" name="shipping_city" required
                               value="<?php echo $user['city']; ?>">
                    </div>
                    <div class="form-group">
                        <label for="shipping_state">State / Province *</label>
                        <input type="text" id="shipping_state" name="shipping_state" required
                               value="<?php echo $user['state']; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="shipping_postal_code">ZIP / Postal Code *</label>
                        <input type="text" id="shipping_postal_code" name="shipping_postal_code" required
                               value="<?php echo $user['postal_code']; ?>">
                    </div>
                    <div class="form-group">
                        <label for="notes">Order Notes (Optional)</label>
                        <input type="text" id="notes" name="notes" placeholder="Special instructions for delivery">
                    </div>
                </div>
                
                <div class="checkout-actions">
                    <a href="cart.php" class="btn btn-back">Back to Cart</a>
                    <button type="button" class="btn btn-continue" id="continue-to-payment">Continue to Payment</button>
                </div>
            </div>
            
            <!-- Payment Information -->
            <div class="checkout-section hidden" id="payment-section">
                <h2>Payment Method</h2>
                
                <div class="payment-methods">
                    <div class="payment-method" data-method="credit_card">
                        <i class="fas fa-credit-card"></i>
                        <span>Credit Card</span>
                    </div>
                    <div class="payment-method" data-method="paypal">
                        <i class="fab fa-paypal"></i>
                        <span>PayPal</span>
                    </div>
                    <div class="payment-method" data-method="cash_on_delivery">
                        <i class="fas fa-money-bill-wave"></i>
                        <span>Cash on Delivery</span>
                    </div>
                </div>
                
                <!-- Credit Card Form -->
                <div class="payment-form hidden" id="credit-card-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="card_number">Card Number *</label>
                            <input type="text" id="card_number" placeholder="1234 5678 9012 3456">
                        </div>
                        <div class="form-group">
                            <label for="card_name">Name on Card *</label>
                            <input type="text" id="card_name" placeholder="John Doe">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="expiry_date">Expiry Date *</label>
                            <input type="text" id="expiry_date" placeholder="MM/YY">
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV *</label>
                            <input type="text" id="cvv" placeholder="123">
                        </div>
                    </div>
                </div>
                
                <!-- PayPal Form -->
                <div class="payment-form hidden" id="paypal-form">
                    <p>You will be redirected to PayPal to complete your payment.</p>
                </div>
                
                <!-- Cash on Delivery Form -->
                <div class="payment-form hidden" id="cash-on-delivery-form">
                    <p>Pay with cash when your order is delivered.</p>
                </div>
                
                <input type="hidden" id="payment_method" name="payment_method" value="">
                
                <div class="checkout-actions">
                    <button type="button" class="btn btn-back" id="back-to-shipping">Back to Shipping</button>
                    <button type="button" class="btn btn-continue" id="continue-to-review">Review Order</button>
                </div>
            </div>
            
            <!-- Order Review -->
            <div class="checkout-section hidden" id="review-section">
                <h2>Review Your Order</h2>
                
                <div class="review-items">
                    <?php foreach ($cartItems as $item): ?>
                    <div class="review-item">
                        <div class="review-item-image">
                            <img src="../assets/images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                        </div>
                        <div class="review-item-details">
                            <div class="review-item-name"><?php echo $item['name']; ?></div>
                            <div class="review-item-price">$<?php echo number_format($item['price'], 2); ?> × <?php echo $item['quantity']; ?></div>
                        </div>
                        <div class="review-item-total">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="checkout-actions">
                    <button type="button" class="btn btn-back" id="back-to-payment">Back to Payment</button>
                    <button type="submit" name="place_order" class="btn btn-place-order">Place Order</button>
                </div>
            </div>
        </form>
        
        <!-- Order Summary -->
        <div class="order-summary">
            <h2>Order Summary</h2>
            
            <div class="order-summary-items">
                <?php foreach ($cartItems as $item): ?>
                <div class="order-summary-item">
                    <div class="order-summary-item-image">
                        <img src="../assets/images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                    </div>
                    <div class="order-summary-item-details">
                        <div class="order-summary-item-name"><?php echo $item['name']; ?></div>
                        <div class="order-summary-item-quantity">Qty: <?php echo $item['quantity']; ?></div>
                    </div>
                    <div class="order-summary-item-price">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="order-summary-totals">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>$<?php echo number_format($shipping, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax:</span>
                    <span>$<?php echo number_format($tax, 2); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Checkout steps navigation
    const shippingSection = document.getElementById('shipping-section');
    const paymentSection = document.getElementById('payment-section');
    const reviewSection = document.getElementById('review-section');
    
    const continueToPaymentBtn = document.getElementById('continue-to-payment');
    const backToShippingBtn = document.getElementById('back-to-shipping');
    const continueToReviewBtn = document.getElementById('continue-to-review');
    const backToPaymentBtn = document.getElementById('back-to-payment');
    
    const steps = document.querySelectorAll('.step');
    
    // Payment method selection
    const paymentMethods = document.querySelectorAll('.payment-method');
    const paymentMethodInput = document.getElementById('payment_method');
    const paymentForms = {
        'credit_card': document.getElementById('credit-card-form'),
        'paypal': document.getElementById('paypal-form'),
        'cash_on_delivery': document.getElementById('cash-on-delivery-form')
    };
    
    continueToPaymentBtn.addEventListener('click', function() {
        if (validateShippingForm()) {
            shippingSection.classList.add('hidden');
            paymentSection.classList.remove('hidden');
            
            steps[0].classList.remove('active');
            steps[0].classList.add('completed');
            steps[1].classList.add('active');
        }
    });
    
    backToShippingBtn.addEventListener('click', function() {
        paymentSection.classList.add('hidden');
        shippingSection.classList.remove('hidden');
        
        steps[1].classList.remove('active');
        steps[0].classList.add('active');
        steps[0].classList.remove('completed');
    });
    
    continueToReviewBtn.addEventListener('click', function() {
        if (validatePaymentForm()) {
            paymentSection.classList.add('hidden');
            reviewSection.classList.remove('hidden');
            
            steps[1].classList.remove('active');
            steps[1].classList.add('completed');
            steps[2].classList.add('active');
        }
    });
    
    backToPaymentBtn.addEventListener('click', function() {
        reviewSection.classList.add('hidden');
        paymentSection.classList.remove('hidden');
        
        steps[2].classList.remove('active');
        steps[1].classList.add('active');
        steps[1].classList.remove('completed');
    });
    
    // Payment method selection
    paymentMethods.forEach(method => {
        method.addEventListener('click', function() {
            const methodValue = this.getAttribute('data-method');
            
            // Update UI
            paymentMethods.forEach(m => m.classList.remove('selected'));
            this.classList.add('selected');
            
            // Update hidden input
            paymentMethodInput.value = methodValue;
            
            // Show appropriate form
            Object.values(paymentForms).forEach(form => form.classList.add('hidden'));
            if (paymentForms[methodValue]) {
                paymentForms[methodValue].classList.remove('hidden');
            }
        });
    });
    
    // Form validation
    function validateShippingForm() {
        let isValid = true;
        const requiredFields = shippingSection.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('error');
                isValid = false;
            } else {
                field.classList.remove('error');
            }
        });
        
        return isValid;
    }
    
    function validatePaymentForm() {
        if (!paymentMethodInput.value) {
            alert('Please select a payment method');
            return false;
        }
        
        if (paymentMethodInput.value === 'credit_card') {
            const cardFields = document.querySelectorAll('#credit-card-form input');
            for (let field of cardFields) {
                if (!field.value.trim()) {
                    field.classList.add('error');
                    return false;
                } else {
                    field.classList.remove('error');
                }
            }
        }
        
        return true;
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
