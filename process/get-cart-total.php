<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Set the content type header to indicate a JSON response.
header('Content-Type: application/json');

try {
    // Calculate cart totals
    $subtotal = getCartSubtotal();
    $shipping = 5.99; // Fixed shipping cost
    $tax = $subtotal * 0.08; // 8% tax
    $total = $subtotal + $shipping + $tax;

    // Respond with the cart totals.
    echo json_encode([
        'success' => true,
        'subtotal' => number_format($subtotal, 2),
        'tax' => number_format($tax, 2),
        'total' => number_format($total, 2)
    ]);
} catch (Exception $e) {
    // Catch any exception, set a 400 Bad Request status, and return the error message.
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
