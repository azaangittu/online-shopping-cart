<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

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

// Process checkout if form submitted
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // Validate form data
    if (empty($_POST['first_name'])) $errors[] = "First name is required";
    if (empty($_POST['last_name'])) $errors[] = "Last name is required";
    if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    if (empty($_POST['address'])) $errors[] = "Address is required";
    if (empty($_POST['city'])) $errors[] = "City is required";
    if (empty($_POST['zip'])) $errors[] = "ZIP code is required";
    if (empty($_POST['payment_method'])) $errors[] = "Payment method is required";
    
    // If no errors, process the order
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Calculate order total for this user
            $stmt = $pdo->prepare("
                SELECT SUM(oi.quantity * p.price) as total 
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.user_id = ?
            ");
            $stmt->execute([$user_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $orderTotal = $result['total'] ?? 0;
            
            // 1. Create order record with user_id
            $stmt = $pdo->prepare("
                INSERT INTO orders 
                (user_id, first_name, last_name, email, address, address2, city, state, zip, payment_method, order_total)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $user_id,
                $_POST['first_name'],
                $_POST['last_name'],
                $_POST['email'],
                $_POST['address'],
                $_POST['address2'] ?? '',
                $_POST['city'],
                $_POST['state'],
                $_POST['zip'],
                $_POST['payment_method'],
                $orderTotal
            ]);
            
            $orderId = $pdo->lastInsertId();
            
            // 2. Move cart items to order details (only for this user)
            $cartItems = $pdo->prepare("
                SELECT oi.*, p.name as product_name, p.price as unit_price 
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.user_id = ?
            ");
            $cartItems->execute([$user_id]);
            $cartItems = $cartItems->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($cartItems as $item) {
                $stmt = $pdo->prepare("
                    INSERT INTO order_details
                    (order_id, product_id, product_name, quantity, unit_price, size, color)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['product_name'],
                    $item['quantity'],
                    $item['unit_price'],
                    $item['size'],
                    $item['color']
                ]);
                
                // Update product stock
                $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")
                    ->execute([$item['quantity'], $item['product_id']]);
            }
            
            // 3. Clear the cart (only for this user)
            $pdo->prepare("DELETE FROM order_items WHERE user_id = ?")->execute([$user_id]);
            
            $pdo->commit();
            
            $_SESSION['order_id'] = $orderId;
            header("Location: order_confirmation.php");
            exit();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Order processing failed: " . $e->getMessage();
        }
    }
}

// Get cart items for display (only for this user)
$cartItems = $pdo->prepare("
    SELECT oi.*, p.name as product_name, p.price as unit_price 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.user_id = ?
");
$cartItems->execute([$user_id]);
$cartItems = $cartItems->fetchAll(PDO::FETCH_ASSOC);

// Calculate cart totals
$totalItems = 0;
$subtotal = 0;
foreach ($cartItems as $item) {
    $totalItems += $item['quantity'];
    $subtotal += $item['quantity'] * $item['unit_price'];
}
$shipping = 5.99;
$total = $subtotal + $shipping;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .checkout-form {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .order-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
        }
        .error-message {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <h2>Checkout</h2>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="checkout-form">
                    <h4>Billing Details</h4>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>First Name*</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Last Name*</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Email*</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Address*</label>
                        <input type="text" name="address" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Address 2 (Optional)</label>
                        <input type="text" name="address2" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>City*</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>State*</label>
                            <input type="text" name="state" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>ZIP Code*</label>
                        <input type="text" name="zip" class="form-control" required>
                    </div>
                    
                    <h4 class="mt-4">Payment Method</h4>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="credit-card" value="credit_card" required>
                        <label class="form-check-label" for="credit-card">Credit Card</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                        <label class="form-check-label" for="paypal">PayPal</label>
                    </div>
                    
                    <button type="submit" name="place_order" class="btn btn-primary btn-lg btn-block mt-4">Place Order</button>
                </form>
            </div>
            
            <div class="col-md-4">
                <div class="order-summary">
                    <h4>Your Order</h4>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['product_name']) ?> × <?= $item['quantity'] ?></td>
                                    <td>$<?= number_format($item['quantity'] * $item['unit_price'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Subtotal</th>
                                <td>$<?= number_format($subtotal, 2) ?></td>
                            </tr>
                            <tr>
                                <th>Shipping</th>
                                <td>$<?= number_format($shipping, 2) ?></td>
                            </tr>
                            <tr>
                                <th>Total</th>
                                <td>$<?= number_format($total, 2) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include('footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>