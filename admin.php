<?php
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

// Get counts for dashboard
function getCount($pdo, $table)
{
    $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
    return $stmt->fetchColumn();
}

$totalOrders = getCount($pdo, 'orders');
$totalProducts = getCount($pdo, 'products');
$totalCategories = getCount($pdo, 'categories');
$totalUsers = getCount($pdo, 'users');

// Get revenue
$stmt = $pdo->query("SELECT SUM(order_total) FROM orders");
$revenue = $stmt->fetchColumn();

// Get processing orders count
$stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'processing'");
$processingOrders = $stmt->fetchColumn();

// Get recent orders
$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
$recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all products
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all categories
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all users
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all order items
$stmt = $pdo->query("SELECT * FROM order_items");
$orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all order details
$stmt = $pdo->query("SELECT * FROM order_details");
$orderDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Current section
$section = isset($_GET['section']) ? $_GET['section'] : 'dashboard';
?>
<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header('location:login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Shopping Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #f8f9fc;
            --accent-color: #e74a3b;
            --text-color: #5a5c69;
            --light-color: #ffffff;
            --dark-color: #343a40;
            --success-color: #1cc88a;
            --warning-color: #f6c23e;
            --sidebar-width: 250px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-color: var(--secondary-color);
            color: var(--text-color);
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--dark-color);
            color: var(--light-color);
            height: 100vh;
            position: fixed;
            transition: all 0.3s;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 1.5rem;
            background-color: rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .sidebar-header h3 {
            margin-bottom: 0;
            font-weight: 600;
        }

        .sidebar-menu {
            padding: 0;
            list-style: none;
        }

        .sidebar-menu li {
            position: relative;
        }

        .sidebar-menu a {
            display: block;
            padding: 1rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover {
            color: var(--light-color);
            background-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu a.active {
            color: var(--light-color);
            background-color: var(--primary-color);
        }

        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 20px;
            transition: all 0.3s;
        }

        .top-navbar {
            background-color: var(--light-color);
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 1rem 1.5rem;
            margin-bottom: 20px;
            border-radius: 0.35rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-navbar h1 {
            font-size: 1.5rem;
            margin-bottom: 0;
            color: var(--text-color);
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background-color: var(--light-color);
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1.5rem 0 rgba(58, 59, 69, 0.2);
        }

        .card-header {
            padding: 1rem 1.5rem;
            background-color: transparent;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            font-weight: 600;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-icon {
            font-size: 2rem;
            opacity: 0.3;
            position: absolute;
            right: 1.5rem;
            top: 1.5rem;
        }

        .primary-card {
            border-left: 4px solid var(--primary-color);
        }

        .success-card {
            border-left: 4px solid var(--success-color);
        }

        .warning-card {
            border-left: 4px solid var(--warning-color);
        }

        .danger-card {
            border-left: 4px solid var(--accent-color);
        }

        /* Tables */
        .table-container {
            background-color: var(--light-color);
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            overflow: hidden;
            margin-bottom: 30px;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 1rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        th {
            background-color: var(--secondary-color);
            font-weight: 600;
        }

        tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .status {
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-processing {
            background-color: #f8f5ff;
            color: #8965e0;
        }

        .status-shipped {
            background-color: #e8f7ff;
            color: #1b91ff;
        }

        .status-delivered {
            background-color: #e6fff2;
            color: #1cc88a;
        }

        .status-cancelled {
            background-color: #fff5f5;
            color: #f36363;
        }

        /* Buttons */
        .btn {
            padding: 0.375rem 0.75rem;
            border-radius: 0.35rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: var(--light-color);
        }

        .btn-primary:hover {
            background-color: #3a5bc7;
        }

        .btn-danger {
            background-color: var(--accent-color);
            color: var(--light-color);
        }

        .btn-danger:hover {
            background-color: #d23a2e;
        }

        .btn-success {
            background-color: var(--success-color);
            color: var(--light-color);
        }

        .btn-success:hover {
            background-color: #17a673;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        /* Forms */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: var(--text-color);
            background-color: var(--light-color);
            background-clip: padding-box;
            border: 1px solid #d1d3e2;
            border-radius: 0.35rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        /* Tabs */
        .tabs {
            display: flex;
            border-bottom: 1px solid #d1d3e2;
            margin-bottom: 1.5rem;
        }

        .tab {
            padding: 0.75rem 1.5rem;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }

        .tab:hover {
            color: var(--primary-color);
        }

        .tab.active {
            border-bottom-color: var(--primary-color);
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }

            .sidebar.active {
                width: var(--sidebar-width);
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        .slide-in {
            animation: slideIn 0.5s ease-in-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 0.25em 0.4em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
        }

        .badge-primary {
            color: #fff;
            background-color: var(--primary-color);
        }

        .badge-success {
            color: #fff;
            background-color: var(--success-color);
        }

        .badge-warning {
            color: #212529;
            background-color: var(--warning-color);
        }

        .badge-danger {
            color: #fff;
            background-color: var(--accent-color);
        }

        /* Product image */
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;

        }
    </style>

    <style>
        .top-navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 20px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .user-dropdown {
            position: relative;
            display: inline-block;
        }

        .user-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 4px;
        }

        .user-trigger:hover {
            background: #f5f5f5;
        }

        .user-trigger img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .dropdown-menu {
            position: absolute;
            right: 0;
            top: 100%;
            background: white;
            min-width: 200px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 8px 0;
            z-index: 1000;
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            text-decoration: none;
            color: #333;
        }

        .dropdown-item:hover {
            background: #f8f9fa;
        }

        .dropdown-divider {
            height: 1px;
            background: #eee;
            margin: 8px 0;
        }

        .text-danger {
            color: #dc3545 !important;
        }
    </style>

</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3>Admin Panel</h3>
        </div>
        <ul class="sidebar-menu">
            <li><a href="?section=dashboard" class="<?= $section == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-fw fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="?section=products" class="<?= $section == 'products' ? 'active' : '' ?>"><i class="fas fa-fw fa-box"></i> Products</a></li>

            <li><a href="?section=orders" class="<?= $section == 'orders' ? 'active' : '' ?>"><i class="fas fa-fw fa-shopping-cart"></i> Orders</a></li>
            <li><a href="?section=order_items" class="<?= $section == 'order_items' ? 'active' : '' ?>"><i class="fas fa-fw fa-shopping-basket"></i> Order Items</a></li>
            <li><a href="?section=order_details" class="<?= $section == 'order_details' ? 'active' : '' ?>"><i class="fas fa-fw fa-list-alt"></i> Order Details</a></li>
            <li><a href="?section=users" class="<?= $section == 'users' ? 'active' : '' ?>"><i class="fas fa-fw fa-users"></i> Users</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <button class="btn btn-primary" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <h1 id="pageTitle"><?= ucfirst(str_replace('_', ' ', $section)) ?></h1>

            <div class="user-dropdown">
                <div class="user-trigger" onclick="toggleDropdown()">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=4e73df&color=fff" alt="Admin">
                    <span>Admin</span>
                    <i class="fas fa-caret-down"></i>
                </div>
                <div class="dropdown-menu" id="dropdownMenu">
                   
                    <div class="dropdown-divider"></div>
                    <a href="logout.php" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt"></i> Log Out
                    </a>
                </div>
            </div>
        </div>

        <!-- Font Awesome for icons -->


        <?php if ($section == 'dashboard'): ?>
            <!-- Dashboard Section -->
            <section id="dashboard" class="content-section">
                <div class="dashboard-cards">
                    <div class="card primary-card">
                        <div class="card-body">
                            <h5>Total Orders</h5>
                            <h2><?= $totalOrders ?></h2>
                            <i class="fas fa-shopping-cart card-icon"></i>
                        </div>
                    </div>
                    <div class="card success-card">
                        <div class="card-body">
                            <h5>Total Products</h5>
                            <h2><?= $totalProducts ?></h2>
                            <i class="fas fa-box card-icon"></i>
                        </div>
                    </div>
                    <div class="card warning-card">
                        <div class="card-body">
                            <h5>Revenue</h5>
                            <h2>$<?= number_format($revenue, 2) ?></h2>
                            <i class="fas fa-dollar-sign card-icon"></i>
                        </div>
                    </div>
                    <div class="card danger-card">
                        <div class="card-body">
                            <h5>Processing Orders</h5>
                            <h2><?= $processingOrders ?></h2>
                            <i class="fas fa-clock card-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="table-container fade-in">
                    <div class="card-header d-flex justify-content-between align-items-center  ">
                        Recent Orders
                        <div>

                            <a href="order.php" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a>

                        </div>
                    </div>

                    <div class="card-body">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Email</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td><?= $order['id'] ?></td>
                                        <td><?= $order['first_name'] . ' ' . $order['last_name'] ?></td>
                                        <td><?= $order['email'] ?></td>
                                        <td>$<?= number_format($order['order_total'], 2) ?></td>
                                        <td>
                                            <span class="status status-<?= $order['order_status'] ?>">
                                                <?= ucfirst($order['order_status']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>

                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        <?php elseif ($section == 'products'): ?>
            <!-- Products Section -->
            <section id="products" class="content-section slide-in">
                <div class="table-container">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Products</span>
                        <a href="product1.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Product</a>
                    </div>
                    <div class="card-body">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Category</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><?= $product['id'] ?></td>
                                        <td>
                                            <?php if ($product['image']): ?>
                                                <img src="<?= $product['image'] ?>" class="product-img" alt="<?= $product['name'] ?>">
                                            <?php else: ?>
                                                <div class="product-img bg-secondary d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-box-open text-white"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $product['name'] ?></td>
                                        <td><?= substr($product['description'], 0, 50) . (strlen($product['description']) > 50 ? '...' : '') ?></td>
                                        <td>$<?= number_format($product['price'], 2) ?></td>
                                        <td><?= $product['stock'] ?></td>
                                        <td><?= $product['category'] ?></td>
                                        <td>
                                            <a href="delete.php?id=<?= $product['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?');">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        <?php elseif ($section == 'categories'): ?>
            <!-- Categories Section -->
            <section id="categories" class="content-section slide-in">
                <div class="table-container">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Categories</span>
                        <button class="btn btn-primary"><i class="fas fa-plus"></i> Add Category</button>
                    </div>
                    <div class="card-body">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Parent ID</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td><?= $category['id'] ?></td>
                                        <td><?= $category['name'] ?></td>
                                        <td><?= $category['parent_id'] ? $category['parent_id'] : '-' ?></td>
                                        <td>
                                            <button class="btn btn-success btn-sm"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        <?php elseif ($section == 'orders'): ?>
            <!-- Orders Section -->
            <section id="orders" class="content-section slide-in">
                <div class="table-container">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        Orders
                        <div>
                            <a href="order.php" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Email</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td><?= $order['id'] ?></td>
                                        <td><?= $order['first_name'] . ' ' . $order['last_name'] ?></td>
                                        <td><?= $order['email'] ?></td>
                                        <td>$<?= number_format($order['order_total'], 2) ?></td>
                                        <td>
                                            <span class="status status-<?= $order['order_status'] ?>">
                                                <?= ucfirst($order['order_status']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>

                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        <?php elseif ($section == 'order_items'): ?>
            <!-- Order Items Section -->
            <section id="order_items" class="content-section slide-in">
                <div class="table-container">
                    <div class="card-header">
                        Order Items
                    </div>
                    <div class="card-body">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Product ID</th>
                                    <th>Quantity</th>
                                    <th>Size</th>
                                    <th>Color</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                    <tr>
                                        <td><?= $item['id'] ?></td>
                                        <td><?= $item['product_id'] ?></td>
                                        <td><?= $item['quantity'] ?></td>
                                        <td><?= $item['size'] ? $item['size'] : '-' ?></td>
                                        <td><?= $item['color'] ? $item['color'] : '-' ?></td>
                                        <td><?= date('M j, Y', strtotime($item['created_at'])) ?></td>
                                        <td>
                                            <a href="order.php" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        <?php elseif ($section == 'order_details'): ?>
            <!-- Order Details Section -->
            <section id="order_details" class="content-section slide-in">
                <div class="table-container">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        Orders Details
                        <div>
                            <a href="order.php" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Order ID</th>
                                    <th>Product ID</th>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Size</th>
                                    <th>Color</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderDetails as $detail): ?>
                                    <tr>
                                        <td><?= $detail['id'] ?></td>
                                        <td><?= $detail['order_id'] ?></td>
                                        <td><?= $detail['product_id'] ?></td>
                                        <td><?= $detail['product_name'] ?></td>
                                        <td><?= $detail['quantity'] ?></td>
                                        <td>$<?= number_format($detail['unit_price'], 2) ?></td>
                                        <td><?= $detail['size'] ? $detail['size'] : '-' ?></td>
                                        <td><?= $detail['color'] ? $detail['color'] : '-' ?></td>

                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        <?php elseif ($section == 'users'): ?>
            <!-- Users Section -->
            <section id="users" class="content-section slide-in">
                <div class="table-container">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Users</span>

                    </div>
                    <div class="card-body">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= $user['id'] ?></td>
                                        <td><?= $user['email'] ?></td>
                                        <td>
                                            <span class="badge <?= $user['role'] == 'admin' ? 'badge-primary' : 'badge-success' ?>">
                                                <?= ucfirst($user['role']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="delete3.php?id=<?= $product['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?');">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // Add animation when switching sections
        const links = document.querySelectorAll('.sidebar-menu a');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.getAttribute('href') !== '#') {
                    document.querySelector('.content-section').classList.add('fade-out');
                }
            });
        });

        // Highlight active section in sidebar
        const currentSection = '<?= $section ?>';
        links.forEach(link => {
            if (link.getAttribute('href').includes(currentSection)) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });

        // Update page title
        document.getElementById('pageTitle').textContent =
            '<?= ucfirst(str_replace('_', ' ', $section)) ?>';
    </script>

    <script>
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            menu.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.user-dropdown');
            if (!dropdown.contains(event.target)) {
                document.getElementById('dropdownMenu').classList.remove('show');
            }
        });
    </script>
</body>

</html>