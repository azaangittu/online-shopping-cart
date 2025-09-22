<?php
session_start();

// Database connection
$host = 'localhost';
$dbname = 'shopingcart';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Check if user is logged in and has a valid session
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Generate CSRF token for the form
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['message'] = "Invalid request!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    if (isset($_POST['create'])) {
        $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $size = filter_input(INPUT_POST, 'size', FILTER_SANITIZE_STRING);
        $color = filter_input(INPUT_POST, 'color', FILTER_SANITIZE_STRING);

        if ($product_id && $quantity) {
            try {
                $pdo->beginTransaction();
                
                // Check product exists and get price
                $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
                $stmt->execute([$product_id]);
                $product = $stmt->fetch();
                
                if ($product) {
                    // Insert into order_items
                    $stmt = $pdo->prepare("INSERT INTO order_items (user_id, product_id, quantity, size, color, unit_price) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$user_id, $product_id, $quantity, $size, $color, $product['price']]);
                    $_SESSION['message'] = "Item added to cart!";
                    $_SESSION['cart_updated'] = true;
                    $pdo->commit();
                } else {
                    $_SESSION['message'] = "Product not found!";
                    $pdo->rollBack();
                }
            } catch (PDOException $e) {
                $pdo->rollBack();
                $_SESSION['message'] = "Error: " . $e->getMessage();
            }
        } else {
            $_SESSION['message'] = "Invalid input data!";
        }
    } 
    elseif (isset($_POST['update'])) {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $size = filter_input(INPUT_POST, 'size', FILTER_SANITIZE_STRING);
        $color = filter_input(INPUT_POST, 'color', FILTER_SANITIZE_STRING);

        if ($id && $quantity) {
            $stmt = $pdo->prepare("UPDATE order_items SET quantity = ?, size = ?, color = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$quantity, $size, $color, $id, $user_id]);
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['message'] = "Cart updated!";
                $_SESSION['cart_updated'] = true;
            } else {
                $_SESSION['message'] = "Item not found or doesn't belong to you!";
            }
        } else {
            $_SESSION['message'] = "Invalid input data!";
        }
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle item deletion
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete'])) {
    $delete_id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);
    
    if ($delete_id) {
        $stmt = $pdo->prepare("DELETE FROM order_items WHERE id = ? AND user_id = ?");
        $stmt->execute([$delete_id, $user_id]);
        
        if ($stmt->rowCount() > 0) {
            $_SESSION['message'] = "Item removed from cart!";
            $_SESSION['cart_updated'] = true;
        } else {
            $_SESSION['message'] = "Item not found or doesn't belong to you!";
        }
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch cart items for current user
$orderItems = $pdo->prepare("SELECT oi.*, p.name AS product_name, p.price AS unit_price, p.image AS product_image 
                           FROM order_items oi 
                           JOIN products p ON oi.product_id = p.id 
                           WHERE oi.user_id = ?
                           ORDER BY oi.created_at DESC");
$orderItems->execute([$user_id]);
$orderItems = $orderItems->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals
$totalItems = 0;
$totalPrice = 0;
foreach ($orderItems as $item) {
    $totalItems += $item['quantity'];
    $totalPrice += $item['quantity'] * $item['unit_price'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap"
    
    rel="stylesheet">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    <style>
        .cart-item-image {
            width: 80px;
            height: auto;
            border-radius: 5px;
        }
        .edit-form {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .summary-card {
            position: sticky;
            top: 20px;
            margin-top: 100px;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    
    <div class="container py-5">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-info"><?= htmlspecialchars($_SESSION['message']) ?></div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8">
                <h2>Your Shopping Cart</h2>
                
                <?php if (empty($orderItems)): ?>
                    <div class="alert alert-warning">Your cart is empty. <a href="categories.php">Continue shopping</a></div>
                <?php else: ?>
                    <div class="table-responsive mt-5">
                        <table class="table mt-5">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                <tr>
                                    <td>
                                        <img src="<?= htmlspecialchars($item['product_image'] ?? 'img/default-product.jpg') ?>" 
                                             class="cart-item-image me-2" 
                                             alt="<?= htmlspecialchars($item['product_name']) ?>">
                                        <?= htmlspecialchars($item['product_name']) ?>
                                        <?php if (!empty($item['size']) || !empty($item['color'])): ?>
                                            <div class="text-muted small mt-1">
                                                <?php if (!empty($item['size'])): ?>
                                                    Size: <?= htmlspecialchars($item['size']) ?> 
                                                <?php endif; ?>
                                                <?php if (!empty($item['color'])): ?>
                                                    Color: <?= htmlspecialchars($item['color']) ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>$<?= number_format($item['unit_price'], 2) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td>$<?= number_format($item['quantity'] * $item['unit_price'], 2) ?></td>
                                    <td>
                                        <button onclick="toggleEdit(<?= $item['id'] ?>)" class="btn btn-sm btn-primary">Edit</button>
                                        <a href="?delete=<?= $item['id'] ?>" class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to remove this item?')">Remove</a>
                                    </td>
                                </tr>
                                <tr id="edit-<?= $item['id'] ?>" style="display:none;">
                                    <td colspan="5">
                                        <form method="POST" class="edit-form">
                                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                            
                                            <div class="row g-3 align-items-center">
                                                <div class="col-md-3">
                                                    <label class="form-label">Quantity</label>
                                                    <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" class="form-control">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Size</label>
                                                    <select name="size" class="form-select">
                                                        <option value="">Select Size</option>
                                                        <option value="S" <?= $item['size'] == 'S' ? 'selected' : '' ?>>S</option>
                                                        <option value="M" <?= $item['size'] == 'M' ? 'selected' : '' ?>>M</option>
                                                        <option value="L" <?= $item['size'] == 'L' ? 'selected' : '' ?>>L</option>
                                                        <option value="XL" <?= $item['size'] == 'XL' ? 'selected' : '' ?>>XL</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Color</label>
                                                    <input type="text" name="color" value="<?= htmlspecialchars($item['color']) ?>" class="form-control">
                                                </div>
                                                <div class="col-md-3 d-flex align-items-end gap-2">
                                                    <button type="submit" name="update" class="btn btn-success">Save</button>
                                                    <button type="button" onclick="toggleEdit(<?= $item['id'] ?>)" class="btn btn-outline-secondary">Cancel</button>
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="col-md-4">
                <div class="card summary-card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Cart Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Items:</span>
                            <span><?= $totalItems ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal:</span>
                            <span>$<?= number_format($totalPrice, 2) ?></span>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="categories.php" class="btn btn-outline-primary">Continue Shopping</a>
                            <?php if (!empty($orderItems)): ?>
                                <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- In footer section or before closing body tag -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleEdit(itemId) {
            const row = document.getElementById('edit-' + itemId);
            row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
            
            // Scroll to the edit form if opening it
            if (row.style.display === 'table-row') {
                row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }
    </script>
</body>
</html>