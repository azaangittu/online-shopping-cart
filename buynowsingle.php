<?php
session_start();
require 'conn.php'; // $conn = new mysqli(...);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "Please login to proceed with checkout.";
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch input with validation
$product_name = isset($_POST['product_name']) ? trim($_POST['product_name']) : '';
$quantity = isset($_POST['quantity']) ? max(1, intval($_POST['quantity'])) : 1;
$size = isset($_POST['size']) ? trim($_POST['size']) : '';
$color = isset($_POST['color']) ? trim($_POST['color']) : '';

// Validate inputs
if (empty($product_name)) {
    $_SESSION['message'] = "Invalid product selection.";
    header("Location: categories.php");
    exit;
}

// Get product details with prepared statement
$stmt = $conn->prepare("SELECT id, price, stock FROM products WHERE name = ?");
$stmt->bind_param("s", $product_name);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    $_SESSION['message'] = "Product not found in our system.";
    header("Location: categories.php");
    exit;
}

// Check stock availability
if ($product['stock'] < $quantity) {
    $_SESSION['message'] = "Insufficient stock for this product.";
    header("Location: product.php?name=" . urlencode($product_name));
    exit;
}

// Calculate total price
$total_price = $quantity * $product['price'];

// Store item in session with user context
$_SESSION['single_buy'] = [
    'user_id' => $user_id,
    'product_id' => $product['id'],
    'product_name' => $product_name,
    'quantity' => $quantity,
    'size' => $size,
    'color' => $color,
    'unit_price' => $product['price'],
    'total_price' => $total_price,
    'timestamp' => time() // For expiration check
];

// Optional: Create temporary order in database
try {
    $stmt = $conn->prepare("INSERT INTO temp_orders 
                           (user_id, product_id, product_name, quantity, size, color, unit_price, total_price) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisisidd", 
        $user_id,
        $product['id'],
        $product_name,
        $quantity,
        $size,
        $color,
        $product['price'],
        $total_price
    );
    $stmt->execute();
    $temp_order_id = $stmt->insert_id;
    $stmt->close();
    
    // Store temp order ID in session for reference
    $_SESSION['single_buy']['temp_order_id'] = $temp_order_id;
} catch (Exception $e) {
    // Log error but don't stop the process
    error_log("Temp order creation failed: " . $e->getMessage());
}

// Redirect to single checkout page
header("Location: single_checkout.php");
exit;
?>