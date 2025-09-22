<?php
session_start();
require 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$quantity   = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
$size       = isset($_POST['size']) ? trim($_POST['size']) : '';
$color      = isset($_POST['color']) ? trim($_POST['color']) : '';

// Basic validation
if ($product_id < 1 || $quantity < 1) {
    header("Location: categories.php");
    exit;
}

// Initialize cart session with user-specific cart if needed
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_key = $product_id . '_' . $size . '_' . $color;

// Add or update cart item
if (isset($_SESSION['cart'][$cart_key])) {
    $_SESSION['cart'][$cart_key]['qty'] += $quantity;
} else {
    $_SESSION['cart'][$cart_key] = [
        'id' => $product_id,
        'qty' => $quantity,
        'size' => $size,
        'color' => $color
    ];
}

// Store in DB with user ID
$stmt = $conn->prepare("INSERT INTO order_items (user_id, product_id, quantity, size, color) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iiiss", $user_id, $product_id, $quantity, $size, $color);
$stmt->execute();
$stmt->close();

// Set flash flag
$_SESSION['cart_updated'] = true;

// Redirect back with ?added=1
$referer = $_SERVER['HTTP_REFERER'] ?? 'categories.php';
$baseURL = strtok($referer, '?');  // Remove query string
$redirect_to = 'categories.php' . '?added=1';

header("Location: $redirect_to");
exit;
?>