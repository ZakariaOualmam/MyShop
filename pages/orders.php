<?php
require_once '../includes/config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    setMessage('error', 'You must be logged in to view your orders');
    redirect('login.php');
}

require_once '../includes/header.php';

// Get user orders
$orders = getUserOrders($_SESSION['user_id']);
?>

<div class="container">
    <h1>My Orders</h1>
    
    <?php if (empty($orders)): ?>
        <div class="empty-orders">
            <p>You haven't placed any orders yet.</p>
            <a href="products.php" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="orders-container">
            <div class="orders-table">
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <span class="order-status <?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn-small">View</a>
                                <?php if ($order['status'] === 'delivered'): ?>
                                <button class="btn-small reorder-btn" data-id="<?php echo $order['id']; ?>">Reorder</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const reorderBtns = document.querySelectorAll('.reorder-btn');
    
    reorderBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const orderId = this.getAttribute('data-id');
            
            // Fetch order items
            fetch('../process/get-order-items.php?id=' + orderId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const orderItems = data.items;
                    let addedCount = 0;
                    
                    // Add each item to cart
                    orderItems.forEach(item => {
                        fetch('../process/add-to-cart.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: 'product_id=' + item.product_id + '&quantity=' + item.quantity
                        })
                        .then(response => response.json())
                        .then(cartData => {
                            if (cartData.success) {
                                addedCount++;
                                
                                // Update cart count
                                const cartCount = document.querySelector('.cart-count');
                                cartCount.textContent = cartData.cart_count;
                                
                                // Redirect to cart when all items are added
                                if (addedCount === orderItems.length) {
                                    window.location.href = 'cart.php';
                                }
                            } else {
                                console.error('Error adding item to cart:', cartData.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                    });
                } else {
                    console.error('Error fetching order items:', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });
});
</script>

<style>
.orders-container {
    background-color: #fff;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-top: 20px;
}

.orders-table {
    overflow-x: auto;
}

.orders-table table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table th, .orders-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.orders-table th {
    background-color: #f8f9fa;
    font-weight: 600;
}

.order-status {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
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

.btn-small {
    background-color: #4a89dc;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 12px;
    text-decoration: none;
    display: inline-block;
    transition: background-color 0.3s;
    margin-right: 5px;
}

.btn-small:hover {
    background-color: #3a70c4;
}

.empty-orders {
    text-align: center;
    padding: 40px 0;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.empty-orders p {
    margin-bottom: 20px;
    color: #777;
}

@media (max-width: 768px) {
    .orders-table {
        font-size: 14px;
    }
    
    .orders-table th, .orders-table td {
        padding: 8px 10px;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
