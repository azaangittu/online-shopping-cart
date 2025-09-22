<?php
session_start();

if (!isset($_SESSION['order_id'])) {
    header("Location: index.php");
    exit();
}

$orderId = $_SESSION['order_id'];
unset($_SESSION['order_id']);

// Database connection
$host = 'localhost';
$dbname = 'shopingcart';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Get order details
$stmt = $pdo->prepare("
    SELECT o.*, 
           (SELECT COUNT(*) FROM order_details WHERE order_id = o.id) as item_count
    FROM orders o
    WHERE o.id = ?
");
$stmt->execute([$orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order not found");
}

// Get order items
$stmt = $pdo->prepare("
    SELECT od.*, p.name AS product_name, p.image_url
    FROM order_details od
    LEFT JOIN products p ON od.product_id = p.id
    WHERE od.order_id = ?
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Your Store</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #4CAF50;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .order-info {
            margin-bottom: 30px;
        }
        .order-items {
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 10px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .total-row {
            font-weight: bold;
            font-size: 1.1em;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            margin-top: 10px;
        }
        .btn {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-message">
            <h1>Thank you for your order!</h1>
            <p>Your order has been placed successfully. We've sent a confirmation email to <?= htmlspecialchars($order['email']) ?>.</p>
        </div>
        
        <div class="order-info">
            <h2>Order #<?= $order['id'] ?></h2>
            <p><strong>Date:</strong> <?= date('F j, Y', strtotime($order['created_at'])) ?></p>
            <p><strong>Status:</strong> <?= ucfirst($order['order_status']) ?></p>
            <p><strong>Items:</strong> <?= $order['item_count'] ?></p>
            <p><strong>Total:</strong> $<?= number_format($order['order_total'], 2) ?></p>
            <p><strong>Payment Method:</strong> <?= ucfirst(str_replace('_', ' ', $order['payment_method'])) ?></p>
        </div>
        
      
        
        <div class="shipping-info">
            <h3>Shipping Information</h3>
            <p>
                <?= htmlspecialchars($order['first_name']) ?> <?= htmlspecialchars($order['last_name']) ?><br>
                <?= htmlspecialchars($order['address']) ?><br>
                <?php if ($order['address2']): ?>
                    <?= htmlspecialchars($order['address2']) ?><br>
                <?php endif; ?>
                <?= htmlspecialchars($order['city']) ?>, 
                <?php if ($order['state']): ?>
                    <?= htmlspecialchars($order['state']) ?>, 
                <?php endif; ?>
                <?= htmlspecialchars($order['zip']) ?>
            </p>
        </div>
        
        <a href="index.php" class="btn">Continue Shopping</a>
    </div>
</body>
</html>
