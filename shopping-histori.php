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

// Check if user is logged in
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch only the current user's orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Summary calculation
$totalOrders = count($orders);
$pendingOrders = 0;
$completedOrders = 0;
$totalSales = 0;

foreach ($orders as $order) {
    $totalSales += $order['order_total'];
    if (strtolower($order['order_status']) === 'processing') {
        $pendingOrders++;
    } elseif (strtolower($order['order_status']) === 'completed') {
        $completedOrders++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Ashion | My Order History</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Security Headers -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' https://cdnjs.cloudflare.com; style-src 'self' https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data:;">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-Frame-Options" content="DENY">
    <link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap"
    rel="stylesheet">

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

.image{
    display: hide ;
}

    .hover-effect {
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.1);
    }
    .hover-effect:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .item-thumb {
        background-color: #f8f9fa;
        background-repeat: no-repeat;
    }
    .payment-method-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(0,0,0,0.05);
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        color: #6c757d;
    }
    .badge-processing {
        background-color: #fff3cd !important;
        color: #664d03 !important;
    }
    .badge-completed {
        background-color: #d1e7dd !important;
        color: #0a3622 !important;
    }
    .badge-cancelled {
        background-color: #f8d7da !important;
        color: #58151c !important;
    }
    .border-warning {
        border-color: #ffc107 !important;
    }
    .border-success {
        border-color: #198754 !important;
    }
    .border-info {
        border-color: #0dcaf0 !important;
    }
    .border-primary {
        border-color: #0d6efd !important;
    }
</style>
</head>

<body>

   
  <section class="shop-cart spad mt-5">
    <div class="container m-3">
        <div class="row">
            <a href="index.php" class="btn btn-primary">Back To Home</a>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <h3 class="text-center mb-5 fw-bold text-dark">📦 My Order History</h3>

                <!-- Summary Cards -->
                <div class="row mb-5 g-4 mx-auto">
                    <div class="col-md-3">
                        <div class="p-4 rounded-3 bg-white shadow-sm text-center border-start border-5 border-primary">
                            <h6 class="text-muted mb-2">Total Orders</h6>
                            <h3 class="text-primary fw-bold mb-0"><?= $totalOrders ?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-4 rounded-3 bg-white shadow-sm text-center border-start border-5 border-warning">
                            <h6 class="text-muted mb-2">Pending</h6>
                            <h3 class="text-warning fw-bold mb-0"><?= $pendingOrders ?></h3>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="p-4 rounded-3 bg-white shadow-sm text-center border-start border-5 border-info">
                            <h6 class="text-muted mb-2">Total Spent</h6>
                            <h3 class="text-info fw-bold mb-0">$<?= number_format($totalSales, 2) ?></h3>
                        </div>
                    </div>
                </div>

                <?php if (count($orders) > 0): ?>
                    <div class="row g-4">
                        <?php foreach ($orders as $order): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden hover-effect">
                                    <div class="card-header bg-white border-bottom-0 pb-0 position-relative">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="mb-0 fw-semibold text-dark">Order #<?= $order['id'] ?></h5>
                                            <span class="badge rounded-pill px-3 py-2 
                                                <?= $order['order_status'] === 'processing' ? 'bg-warning text-dark' : 
                                                   ($order['order_status'] === 'completed' ? 'bg-success' : 'bg-secondary') ?>">
                                                <?= ucfirst($order['order_status']) ?>
                                            </span>
                                        </div>
                                        <small class="text-muted d-block mb-2">
                                            <i class="far fa-calendar-alt me-1"></i> 
                                            <?= date("M d, Y h:i A", strtotime($order['created_at'])) ?>
                                        </small>
                                        <div class="payment-method-badge">
                                            <?= ucfirst(str_replace('_', ' ', $order['payment_method'])) ?>
                                        </div>
                                    </div>

                                    <div class="card-body py-3">
                                        <?php
                                        $stmt = $pdo->prepare("SELECT * FROM order_details WHERE order_id = ?");
                                        $stmt->execute([$order['id']]);
                                        $items = $stmt->fetchAll();
                                        ?>

                                        <div class="order-items mb-3">
                                            <?php foreach ($items as $item): ?>
                                                <?php
                                                $bgImage = !empty($item['product_image']) ? $item['product_image'] : 'images/default-product.jpg';
                                                ?>
                                                <div class="d-flex mb-3 rounded-2 overflow-hidden border" style="min-height: 80px;">
                                                    <div class="item-thumb" 
                                                        style="width: 80px; min-height: 80px; background-image: url('<?= htmlspecialchars($bgImage) ?>'); 
                                                        background-size: cover; background-position: center;">
                                                    </div>
                                                    <div class="p-3 flex-grow-1">
                                                        <h6 class="mb-1 text-dark fw-semibold"><?= htmlspecialchars($item['product_name']) ?></h6>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <small class="text-muted bg-light rounded px-2 py-1">
                                                                Qty: <?= $item['quantity'] ?>
                                                            </small>
                                                            <small class="text-muted bg-light rounded px-2 py-1">
                                                                $<?= number_format($item['unit_price'], 2) ?>
                                                            </small>
                                                            <?php if (!empty($item['size'])): ?>
                                                                <small class="text-muted bg-light rounded px-2 py-1">
                                                                    Size: <?= $item['size'] ?>
                                                                </small>
                                                            <?php endif; ?>
                                                            <?php if (!empty($item['color'])): ?>
                                                                <small class="text-muted bg-light rounded px-2 py-1">
                                                                    Color: <?= $item['color'] ?>
                                                                </small>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark">Order Total</h6>
                                                <small class="text-muted"><?= count($items) ?> item<?= count($items) > 1 ? 's' : '' ?></small>
                                            </div>
                                            <h5 class="mb-0 text-primary fw-bold">$<?= number_format($order['order_total'], 2) ?></h5>
                                        </div>
                                    </div>

                                    <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                                        
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 my-5">
                        <img src="img/empty-order.svg" alt="No orders" style="max-width: 300px;" class="mb-4 img-fluid">
                        <h4 class="mb-3 text-dark">You haven't placed any orders yet</h4>
                        <a href="categories.php" class="btn btn-primary px-4 py-2 rounded-pill">
                            <i class="fas fa-shopping-bag me-2"></i> Start Shopping
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>



    <?php include('footer.php'); ?>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- In footer section or before closing body tag -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add animation to table rows
        document.querySelectorAll('.order-row').forEach((row, index) => {
            row.style.animationDelay = `${index * 0.05}s`;
            row.classList.add('animate__animated', 'animate__fadeInUp');
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('.set-bg').forEach(function(el) {
                const bg = el.getAttribute('data-setbg');
                if (bg) {
                    el.style.backgroundImage = `url('${bg}')`;
                }
            });
        });
    </script>

</body>

</html>