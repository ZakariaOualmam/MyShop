<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

// Check if user is logged in
if (!isLoggedIn()) {
    setMessage('error', 'You must be logged in to view order details');
    redirect('login.php');
}

// Get order ID from URL
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get order details
$order = getOrderById($orderId);

// Check if order exists and belongs to current user
if (!$order || ($order['user_id'] != $_SESSION['user_id'])) {
    setMessage('error', 'Order not found');
    redirect('orders.php');
}

// Get order items
$orderItems = getOrderItems($orderId);
?>

<div class="container">
    <div class="order-detail-container">
        <div class="order-header">
            <h1>Order #<?php echo $orderId; ?></h1>
            <span class="order-status <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
        </div>
        
        <div class="order-info-grid">
            <div class="order-info-card">
                <h3>Order Information</h3>
                <div class="info-row">
                    <span>Order Date:</span>
                    <span><?php echo date('M d, Y h:i A', strtotime($order['order_date'])); ?></span>
                </div>
                <div class="info-row">
                    <span>Payment Method:</span>
                    <span><?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></span>
                </div>
                <div class="info-row">
                    <span>Payment Status:</span>
                    <span><?php echo ucfirst($order['payment_status'] ?? 'pending'); ?></span>
                </div>
            </div>
            
            <div class="order-info-card">
                <h3>Customer Information</h3>
                <div class="info-row">
                    <span>Name:</span>
                    <span><?php echo $order['customer_name']; ?></span>
                </div>
                <div class="info-row">
                    <span>Email:</span>
                    <span><?php echo $order['customer_email']; ?></span>
                </div>
                <?php if ($order['customer_phone']): ?>
                <div class="info-row">
                    <span>Phone:</span>
                    <span><?php echo $order['customer_phone']; ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="order-info-card">
                <h3>Shipping Address</h3>
                <div class="info-row">
                    <span>Address:</span>
                    <span><?php echo $order['shipping_address']; ?></span>
                </div>
                <div class="info-row">
                    <span>City:</span>
                    <span><?php echo $order['shipping_city']; ?></span>
                </div>
                <?php if ($order['shipping_state']): ?>
                <div class="info-row">
                    <span>State:</span>
                    <span><?php echo $order['shipping_state']; ?></span>
                </div>
                <?php endif; ?>
                <div class="info-row">
                    <span>Postal Code:</span>
                    <span><?php echo $order['shipping_postal_code']; ?></span>
                </div>
                <div class="info-row">
                    <span>Country:</span>
                    <span><?php echo $order['shipping_country']; ?></span>
                </div>
            </div>
        </div>
        
        <div class="order-items">
            <h3>Order Items</h3>
            <div class="order-items-table">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderItems as $item): ?>
                        <tr>
                            <td class="product-info">
                                <img src="../assets/images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                                <span><?php echo $item['name']; ?></span>
                            </td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="order-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($order['total_amount'] - $order['shipping_cost'] - $order['tax'], 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>$<?php echo number_format($order['shipping_cost'], 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax:</span>
                    <span>$<?php echo number_format($order['tax'], 2); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                </div>
            </div>
        </div>
        
        <?php if ($order['notes']): ?>
        <div class="order-notes">
            <h3>Order Notes</h3>
            <p><?php echo nl2br($order['notes']); ?></p>
        </div>
        <?php endif; ?>
        
        <div class="order-actions">
            <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
            <?php if ($order['status'] === 'delivered'): ?>
            <button class="btn btn-primary" id="reorder-btn">Reorder</button>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const reorderBtn = document.getElementById('reorder-btn');
    
    if (reorderBtn) {
        reorderBtn.addEventListener('click', function() {
            const orderItems = [
                <?php foreach ($orderItems as $item): ?>
                {
                    id: <?php echo $item['product_id']; ?>,
                    quantity: <?php echo $item['quantity']; ?>
                },
                <?php endforeach; ?>
            ];
            
            let addedCount = 0;
            
            // Add each item to cart
            orderItems.forEach(item => {
                fetch('../process/add-to-cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'product_id=' + item.id + '&quantity=' + item.quantity
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        addedCount++;
                        
                        // Update cart count
                        const cartCount = document.querySelector('.cart-count');
                        cartCount.textContent = data.cart_count;
                        
                        // Redirect to cart when all items are added
                        if (addedCount === orderItems.length) {
                            window.location.href = 'cart.php';
                        }
                    } else {
                        console.error('Error adding item to cart:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            });
        });
    }
});
</script>

<style>
.order-detail-container {
    max-width: 900px;
    margin: 40px auto;
    background-color: #fff;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.order-header h1 {
    margin: 0;
    color: #2c3e50;
}

.order-status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
}

.order-status.pending {
    background-color: #fff3cd;
    color: #856404;
}

.order-status.processing {
    background-color: #d1ecf1;
    color: #0c5460;
}

.order-status.shipped {
    background-color: #d4edda;
    color: #155724;
}

.order-status.delivered {
    background-color: #d4edda;
    color: #155724;
}

.order-status.cancelled {
    background-color: #f8d7da;
    color: #721c24;
}

.order-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.order-info-card {
    background-color: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
}

.order-info-card h3 {
    margin-bottom: 15px;
    color: #2c3e50;
    font-size: 18px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
}

.info-row span:first-child {
    font-weight: 500;
    color: #777;
}

.order-items {
    margin-bottom: 30px;
}

.order-items h3 {
    margin-bottom: 15px;
    color: #2c3e50;
}

.order-items-table {
    overflow-x: auto;
    margin-bottom: 20px;
}

.order-items-table table {
    width: 100%;
    border-collapse: collapse;
}

.order-items-table th, .order-items-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.order-items-table th {
    background-color: #f8f9fa;
    font-weight: 600;
}

.product-info {
    display: flex;
    align-items: center;
}

.product-info img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 4px;
    margin-right: 15px;
}

.order-summary {
    max-width: 300px;
    margin-left: auto;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
}

.summary-row.total {
    font-weight: bold;
    font-size: 18px;
    border-top: 1px solid #eee;
    padding-top: 10px;
    margin-top: 10px;
}

.order-notes {
    margin-bottom: 30px;
}

.order-notes h3 {
    margin-bottom: 15px;
    color: #2c3e50;
}

.order-actions {
    display: flex;
    justify-content: space-between;
}

@media (max-width: 768px) {
    .order-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .order-status {
        margin-top: 10px;
    }
    
    .order-info-grid {
        grid-template-columns: 1fr;
    }
    
    .order-actions {
        flex-direction: column;
    }
    
    .order-actions .btn {
        width: 100%;
        margin-bottom: 10px;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
