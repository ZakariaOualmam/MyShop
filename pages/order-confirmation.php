<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

// Get order ID from URL
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get order details
$order = getOrderById($orderId);

if (!$order) {
    setMessage('error', 'Order not found');
    redirect('index.php');
}

// Get order items
$orderItems = getOrderItems($orderId);
?>

<div class="container">
    <div class="order-confirmation">
        <div class="confirmation-header">
            <i class="fas fa-check-circle"></i>
            <h1>Order Confirmed</h1>
            <p>Thank you for your purchase! Your order has been received and is being processed.</p>
        </div>
        
        <div class="confirmation-details">
            <div class="order-info">
                <h2>Order Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <span>Order Number:</span>
                        <span>#<?php echo $orderId; ?></span>
                    </div>
                    <div class="info-item">
                        <span>Date:</span>
                        <span><?php echo date('F j, Y', strtotime($order['order_date'])); ?></span>
                    </div>
                    <div class="info-item">
                        <span>Total:</span>
                        <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                    <div class="info-item">
                        <span>Payment Method:</span>
                        <span><?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="customer-info">
                <h2>Customer Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <span>Name:</span>
                        <span><?php echo $order['customer_name']; ?></span>
                    </div>
                    <div class="info-item">
                        <span>Email:</span>
                        <span><?php echo $order['customer_email']; ?></span>
                    </div>
                    <?php if ($order['customer_phone']): ?>
                    <div class="info-item">
                        <span>Phone:</span>
                        <span><?php echo $order['customer_phone']; ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="shipping-info">
                <h2>Shipping Information</h2>
                <p><?php echo $order['customer_name']; ?></p>
                <p><?php echo $order['shipping_address']; ?></p>
                <p><?php echo $order['shipping_city']; ?><?php echo $order['shipping_state'] ? ', ' . $order['shipping_state'] : ''; ?> <?php echo $order['shipping_postal_code']; ?></p>
                <p><?php echo $order['shipping_country']; ?></p>
            </div>
            
            <div class="order-items">
                <h2>Order Items</h2>
                <div class="items-table">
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
        </div>
        
        <div class="confirmation-actions">
            <a href="products.php" class="btn btn-primary">Continue Shopping</a>
            <?php if (isLoggedIn()): ?>
            <a href="orders.php" class="btn btn-secondary">View My Orders</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.order-confirmation {
    max-width: 800px;
    margin: 40px auto;
    background-color: #fff;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.confirmation-header {
    text-align: center;
    margin-bottom: 40px;
}

.confirmation-header i {
    font-size: 48px;
    color: #5cb85c;
    margin-bottom: 15px;
}

.confirmation-header h1 {
    font-size: 32px;
    margin-bottom: 10px;
    color: #2c3e50;
}

.confirmation-details h2 {
    font-size: 20px;
    margin-bottom: 15px;
    color: #2c3e50;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 15px;
    margin-bottom: 30px;
}

.info-item {
    display: flex;
    flex-direction: column;
}

.info-item span:first-child {
    font-weight: 500;
    color: #777;
    margin-bottom: 5px;
}

.shipping-info p {
    margin-bottom: 5px;
}

.items-table {
    margin-bottom: 20px;
}

.items-table table {
    width: 100%;
    border-collapse: collapse;
}

.items-table th, .items-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.items-table th {
    background-color: #f8f9fa;
    font-weight: 600;
}

.product-info {
    display: flex;
    align-items: center;
}

.product-info img {
    width: 50px;
    height: 50px;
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

.confirmation-actions {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
}

@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .items-table {
        overflow-x: auto;
    }
    
    .confirmation-actions {
        flex-direction: column;
    }
    
    .confirmation-actions .btn {
        width: 100%;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
