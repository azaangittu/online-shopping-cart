<?php
include "conn.php";

// ✅ Step 1: Handle status update (when admin clicks Confirm button)
if (isset($_GET['id'])) {
    $orderId = intval($_GET['id']);
    $updateQuery = "UPDATE orders SET order_status = 'confirmed' WHERE id = $orderId";
    mysqli_query($conn, $updateQuery);
}

// ✅ Step 2: Fetch all orders with user emails (no username, only email and password assumed)
$query = "SELECT o.*, u.id AS user_id, u.email AS user_email
          FROM orders o
          LEFT JOIN users u ON o.user_id = u.id
          ORDER BY o.created_at DESC";

$result = mysqli_query($conn, $query);

// ✅ Step 3: Store results
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --danger-color: #e74c3c;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --dark-color: #2c3e50;
            --light-color: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        .orders-container {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .orders-table {
            font-family: 'Poppins', sans-serif;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            background: white;
        }

        .orders-table thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            padding: 15px 20px;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.8px;
            border: none;
        }

        .orders-table tbody tr {
            transition: all 0.25s ease;
        }

        .orders-table tbody tr:hover {
            background-color: #f1f8fe;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .orders-table td {
            padding: 15px 20px;
            vertical-align: middle;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            font-size: 0.9rem;
        }

        .user-badge {
            background-color: #f1f8fe;
            color: var(--dark-color);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            transition: all 0.2s ease;
        }

        .user-badge:hover {
            background-color: #e1f0fa;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            min-width: 90px;
            justify-content: center;
        }

        .status-processing {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-confirmed {
            background-color: #d4edda;
            color: #155724;
        }

        .status-shipped {
            background-color: #cce5ff;
            color: #004085;
        }

        .status-delivered {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50% !important;
            transition: all 0.2s ease;
        }

        .action-btn:hover {
            transform: scale(1.1);
        }

        .no-orders {
            padding: 40px;
            background-color: var(--light-color);
            color: #6c757d;
            font-style: italic;
            text-align: center;
            font-size: 1rem;
        }

        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }

        .order-id {
            font-weight: 600;
            color: var(--primary-color);
        }

        .order-total {
            font-weight: 600;
            color: var(--dark-color);
        }

        .email-link {
            color: var(--primary-color);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .email-link:hover {
            color: #2980b9;
            text-decoration: underline;
        }

        .action-links {
            display: flex;
            gap: 10px;
        }

        .view-link {
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            transition: all 0.2s ease;
        }

        .view-link:hover {
            background-color: #2980b9;
            color: white;
            transform: translateY(-1px);
        }
    </style>
</head>

<body>
    <div class="orders-container">
        <div class="table-responsive">
            <table class="table table-hover orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>User</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><span class="order-id">#<?= $order['id'] ?></span></td>
                                <td>
                                    <?php if ($order['user_id']): ?>
                                        <a href="user_profile.php?id=<?= $order['user_id'] ?>" class="user-badge">
                                            <i class="fas fa-user me-1"></i>
                                            <?= htmlspecialchars($order['user_email']) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="user-badge">Guest</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($order['first_name']) ?> <?= htmlspecialchars($order['last_name']) ?>
                                </td>
                                <td>
                                    <a href="mailto:<?= htmlspecialchars($order['email']) ?>" class="email-link">
                                        <?= htmlspecialchars($order['email']) ?>
                                    </a>
                                </td>
                                <td><span class="order-total">$<?= number_format($order['order_total'], 2) ?></span></td>
                                <td>
    <span class="status-badge status-<?= $order['order_status'] ?>">
        <i class="fas fa-<?= 
            $order['order_status'] == 'processing' ? 'clock' : 
            ($order['order_status'] == 'confirmed' ? 'check-circle' : 
            ($order['order_status'] == 'shipped' ? 'truck' : 
            ($order['order_status'] == 'delivered' ? 'check-double' : 'times-circle')))
        ?> me-1"></i>
        <?= $order['order_status'] == 'confirmed' ? 'Confirmed' : ucfirst($order['order_status']) ?>
    </span>
</td>

                                <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <div class="action-links">

                                        <?php if ($order['order_status'] == 'processing'): ?>
                                            <a href="order.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-success" title="Confirm Order">
                                                <i class="fas fa-check-circle me-1"></i> Confirm
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">Confirmed</span>
                                        <?php endif; ?>


                                        <a href="delete_order.php?id=<?= $order['id'] ?>" class="btn btn-danger btn-sm action-btn" title="Delete Order" onclick="return confirm('Are you sure you want to delete this order?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="no-orders">No orders found. <a href="products.php" class="text-primary">View Products</a></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <a href="admin.php?section=dashboard" class="btn btn-primary"> Back</a>
        </div>
    </div>
</body>

</html>