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
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Ensure user is logged in and product selected
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "You must be logged in to place an order.";
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['single_buy']) || empty($_SESSION['single_buy'])) {
    $_SESSION['message'] = "No item selected for checkout.";
    header("Location: categories.php");
    exit();
}

$singleItem = $_SESSION['single_buy'];
$user_id = $_SESSION['user_id'];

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

            // Insert into orders with user_id
            $stmt = $pdo->prepare("
                INSERT INTO orders 
                (user_id, first_name, last_name, email, address, address2, city, state, zip, payment_method, order_total, order_status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'processing')
            ");

            $orderTotal = $singleItem['total_price'] + 5.99; // subtotal + shipping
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

            // Insert order item
            $stmt = $pdo->prepare("
                INSERT INTO order_details
                (order_id, product_id, product_name, quantity, unit_price, size, color)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $orderId,
                $singleItem['product_id'],
                $singleItem['product_name'],
                $singleItem['quantity'],
                $singleItem['unit_price'],
                $singleItem['size'],
                $singleItem['color']
            ]);

            // Update product stock
            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$singleItem['quantity'], $singleItem['product_id']]);

            $pdo->commit();

            unset($_SESSION['single_buy']);
            $_SESSION['order_id'] = $orderId;
            header("Location: order_confirmation.php");
            exit();

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Order processing failed: " . $e->getMessage();
        }
    }
}

// Calculate totals for display
$subtotal = $singleItem['total_price'];
$shipping = 5.99;
$total = $subtotal + $shipping;
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Ashion Template">
    <meta name="keywords" content="Ashion, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ashion | Single Item Checkout</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>
<body>
    <!-- Page Preloader -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <?php include('header.php')?>

    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__links">
                        <a href="./index.php"><i class="fa fa-home"></i> Home</a>
                        <a href="./categories.php">Shop</a>
                        <span>Single Item Checkout</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Checkout Section Begin -->
    <!-- Checkout Section Begin -->
<section class="checkout spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <h6 class="coupon__link"><span class="icon_tag_alt"></span> <a href="#">Have a coupon?</a> Click here to enter your code.</h6>
            </div>
        </div>
        <form action="single_checkout.php" method="POST" class="checkout__form">
            <div class="row">
                <div class="col-lg-8">
                    <h5>Billing Details</h5>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="checkout__form__input">
                                <p>First Name <span>*</span></p>
                                <input type="text" name="first_name" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="checkout__form__input">
                                <p>Last Name <span>*</span></p>
                                <input type="text" name="last_name" required>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="checkout__form__input">
                                <p>Address <span>*</span></p>
                                <input type="text" name="address" placeholder="Street Address" required>
                                <input type="text" name="address2" placeholder="Apartment, suite, unit etc (optional)">
                            </div>
                            <div class="checkout__form__input">
                                <p>Town/City <span>*</span></p>
                                <input type="text" name="city" required>
                            </div>
                            <div class="checkout__form__input">
                                <p>Country/State <span>*</span></p>
                                <input type="text" name="state">
                            </div>
                            <div class="checkout__form__input">
                                <p>Postcode/Zip <span>*</span></p>
                                <input type="text" name="zip" required>
                            </div>
                            <div class="checkout__form__input">
                                <p>Email <span>*</span></p>
                                <input type="email" name="email" required>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="checkout__form__input">
                                <p>Order Notes</p>
                                <input type="text" name="order_notes" placeholder="Note about your order, e.g., special note for delivery">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="checkout__order">
                        <h5>Your Order</h5>
                        <div class="checkout__order__product">
                            <ul>
                                <li><span class="top__text">Product</span> <span class="top__text__right">Total</span></li>
                                <li>
                                    <?php echo htmlspecialchars($singleItem['product_name']); ?>
                                    <?php if (!empty($singleItem['size'])): ?>(Size: <?php echo htmlspecialchars($singleItem['size']); ?>)<?php endif; ?>
                                    <?php if (!empty($singleItem['color'])): ?>(Color: <?php echo htmlspecialchars($singleItem['color']); ?>)<?php endif; ?>
                                    (x<?php echo $singleItem['quantity']; ?>)
                                    <span>$<?php echo number_format($singleItem['quantity'] * $singleItem['unit_price'], 2); ?></span>
                                </li>
                            </ul>
                        </div>
                        <div class="checkout__order__total">
                            <ul>
                                <li>Subtotal <span>$<?php echo number_format($subtotal, 2); ?></span></li>
                                <li>Shipping <span>$<?php echo number_format($shipping, 2); ?></span></li>
                                <li>Total <span>$<?php echo number_format($total, 2); ?></span></li>
                            </ul>
                        </div>
                        <div class="checkout__order__widget">
                            <label for="check-payment">
                                Cheque Payment
                                <input type="radio" name="payment_method" id="check-payment" value="cheque" required>
                                <span class="checkmark"></span>
                            </label>
                            <label for="paypal">
                                PayPal
                                <input type="radio" name="payment_method" id="paypal" value="paypal">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <button type="submit" name="place_order" class="site-btn">Place Order</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

    <!-- Checkout Section End -->

    <!-- Instagram Begin -->
    <div class="instagram">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-2 col-md-4 col-sm-4 p-0">
                    <div class="instagram__item set-bg" data-setbg="img/instagram/insta-1.jpg">
                        <div class="instagram__text">
                            <i class="fa fa-instagram"></i>
                            <a href="#">@ ashion_shop</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 p-0">
                    <div class="instagram__item set-bg" data-setbg="img/instagram/insta-2.jpg">
                        <div class="instagram__text">
                            <i class="fa fa-instagram"></i>
                            <a href="#">@ ashion_shop</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 p-0">
                    <div class="instagram__item set-bg" data-setbg="img/instagram/insta-3.jpg">
                        <div class="instagram__text">
                            <i class="fa fa-instagram"></i>
                            <a href="#">@ ashion_shop</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 p-0">
                    <div class="instagram__item set-bg" data-setbg="img/instagram/insta-4.jpg">
                        <div class="instagram__text">
                            <i class="fa fa-instagram"></i>
                            <a href="#">@ ashion_shop</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 p-0">
                    <div class="instagram__item set-bg" data-setbg="img/instagram/insta-5.jpg">
                        <div class="instagram__text">
                            <i class="fa fa-instagram"></i>
                            <a href="#">@ ashion_shop</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 p-0">
                    <div class="instagram__item set-bg" data-setbg="img/instagram/insta-6.jpg">
                        <div class="instagram__text">
                            <i class="fa fa-instagram"></i>
                            <a href="#">@ ashion_shop</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Instagram End -->

    <!-- Footer Section Begin -->
    <?php include('footer.php')?>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/jquery.countdown.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.nicescroll.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        // Enable/disable password field based on create account checkbox
        document.getElementById('acc').addEventListener('change', function() {
            document.getElementById('account-password').disabled = !this.checked;
        });
    </script>
</body>
</html>