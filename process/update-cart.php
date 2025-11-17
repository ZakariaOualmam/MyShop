<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Set the content type header to indicate a JSON response.
header('Content-Type: application/json');

try {
    // Ensure the request method is POST.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Check if the product ID and quantity were provided.
    if (!isset($_POST['product_id']) || !isset($_POST['quantity'])) {
        throw new Exception('Product ID and quantity are required');
    }

    $productId = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    // Verify the product exists.
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        throw new Exception('Product not found');
    }

    // If quantity is 0, remove the item from cart.
    if ($quantity === 0) {
        $success = removeFromCart($productId);
    } else {
        // Check if requested quantity is available
        if ($product['stock_quantity'] < $quantity) {
            throw new Exception('Only ' . $product['stock_quantity'] . ' items available in stock');
        }
        
        // Update the cart item quantity.
        $success = updateCart($productId, $quantity);
    }

    // Respond with a success message and the new cart count.
    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => 'Cart updated successfully',
            'cart_count' => getCartCount()
        ]);
    } else {
        throw new Exception('Failed to update cart');
    }
} catch (Exception $e) {
    // Catch any exception, set a 400 Bad Request status, and return the error message.
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
