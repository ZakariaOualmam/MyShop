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

    // Check if the product ID was provided.
    if (!isset($_POST['product_id'])) {
        throw new Exception('Product ID is required');
    }

    $productId = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    // Verify the product exists AND is in stock in a single query.
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND stock_quantity > 0");
    $stmt->execute([$productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        throw new Exception('Product not available');
    }

    // Check if requested quantity is available
    if ($product['stock_quantity'] < $quantity) {
        throw new Exception('Only ' . $product['stock_quantity'] . ' items available in stock');
    }

    // Add a unique token to prevent duplicate submissions
    $token = isset($_POST['token']) ? $_POST['token'] : '';
    if (empty($token) || !isset($_SESSION['cart_tokens']) || !in_array($token, $_SESSION['cart_tokens'])) {
        // Generate a new token for this request
        $token = bin2hex(random_bytes(16));
        $_SESSION['cart_tokens'][] = $token;
        
        // Call the function to add the product to the cart.
        $success = addToCart($productId, $quantity);
        
        // Remove the token after processing
        if (($key = array_search($token, $_SESSION['cart_tokens'])) !== false) {
            unset($_SESSION['cart_tokens'][$key]);
        }
        
        // Respond with a success message and the new cart count.
        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Product added to cart successfully',
                'cart_count' => getCartCount()
            ]);
        } else {
            throw new Exception('Failed to add product to cart');
        }
    } else {
        // Duplicate request detected
        echo json_encode([
            'success' => false,
            'message' => 'Duplicate request detected'
        ]);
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
