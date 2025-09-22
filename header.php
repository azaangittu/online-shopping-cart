<?php

include('conn.php');

// Check if user is logged in
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$user_email = isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : null;
$profile_image = 'img/user-icon.png'; // Default image

if ($user_id) {
    // Fetch user's profile data from database using user_id
    $sql = "SELECT profile_image, email FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);

    // Make sure $user_id is an integer
    $user_id = (int)$user_id;

    // Bind parameters correctly - 'i' for integer
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (!empty($row['profile_image'])) {
            $profile_image = $row['profile_image'];
        }
        $username = !empty($row['username']) ? htmlspecialchars($row['username']) : $user_email;
    } else {
        // User ID exists in session but not in DB - clear session
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
    $stmt->close();
}

// Count items in cart for logged in user
$cart_count = 0;
if ($user_id) {
    $sql = "SELECT SUM(quantity) AS total_items FROM order_items WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $cart_count = $row['total_items'] ?? 0;
    }
    $stmt->close();
}

// Detect cart animation trigger
$animate_cart = false;
if (isset($_SESSION['cart_updated'])) {
    $animate_cart = true;
    unset($_SESSION['cart_updated']);
}

$current_page = basename($_SERVER['PHP_SELF']);
function isActive($page)
{
    global $current_page;
    return $current_page === $page ? 'active' : '';
}
?>
<!-- Header Section Begin -->
<header class="header" style="position: fixed; height: auto; top: 0; width: 100%; z-index: 1030; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div class="container-fluid">
        <div class="row align-items-center justify-content-between py-2">

            <!-- Logo -->
            <div class="col-6 col-lg-2 d-flex align-items-center">
                <div class="header__logo" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 1.4rem; font-weight: 700; color: #2c3e50; letter-spacing: 0.5px; padding: 5px 0; display: inline-block; white-space: nowrap;">
                    <a href="index.php" style="color: inherit; text-decoration: none;">
                        <span style="color: #3498db;">Online</span> Shopping
                    </a>
                </div>
            </div>

            <!-- Mobile Toggle -->
            <div class="col-6 d-lg-none text-end">
                <button class="btn btn-outline-dark" id="mobileMenuToggle"><i class="fa fa-bars"></i></button>
            </div>

            <!-- Main Menu - Centered Navigation -->
            <div class="col-lg-7 d-none d-lg-block">
                <nav class="header__menu h-100 d-flex align-items-center justify-content-center">
                    <ul class="d-flex gap-4 mb-0 ps-0">
                        <li class="<?= isActive('index.php') ?>"><a href="index.php">Home</a></li>

                        <?php if ($user_id): ?>
                            <li class="<?= isActive('categories.php') && isset($_GET['category']) && $_GET['category'] === 'Women' ? 'active' : '' ?>">
                                <a href="categories.php?category=Women">Women's</a>
                            </li>
                            <li class="<?= isActive('categories.php') && isset($_GET['category']) && $_GET['category'] === 'Men' ? 'active' : '' ?>">
                                <a href="categories.php?category=Men">Men's</a>
                            </li>
                            <li class="<?= isActive('categories.php') && !isset($_GET['category']) ? 'active' : '' ?>">
                                <a href="categories.php">Products</a>
                            </li>
                        <?php endif; ?>

                        <li class="<?= isActive('contact.php') ?>"><a href="contact.php">Contact</a></li>
                    </ul>
                </nav>
            </div>

            <!-- Auth & Cart -->
            <div class="col-lg-3 d-none d-lg-flex justify-content-end align-items-center gap-3">
                <div class="header__right__auth">
                    <?php if (!$user_id): ?>
                        <a href="login.php" class="btn btn-outline-dark btn-sm ">Login</a>
                        <a href="signup.php" class="btn btn-dark btn-sm text-white">Register</a>
                    <?php else: ?>
                        <div class="dropdown">
                            <button class="btn p-0 border-0 bg-transparent dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="<?= $profile_image ?>" alt="User" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; margin-right: 8px;">
                                <span class="d-none d-lg-inline"><?= $username ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="shopping-histori.php"><i class="fa fa-history me-2"></i>Order History</a></li>
                                <li><a class="dropdown-item" href="account-info.php"><i class="fa fa-user me-2"></i>Account Info</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa fa-sign-out me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($user_id): ?>
                    <ul class="header__right__widget d-flex align-items-center gap-3 mb-0">
                        <li>
                            <a href="buynow.php" class="position-relative d-inline-block">
                                <span class="icon_heart_alt <?= $animate_cart ? 'cart-pulse' : '' ?>"></span>
                                <?php if ($cart_count > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        <?= $cart_count ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div class="row d-lg-none">
            <div class="col-12">
                <div id="mobileMenu" class="bg-light p-3 d-none" style="box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <ul class="nav flex-column gap-2">
                        <li class="nav-item"><a class="nav-link <?= isActive('index.php') ?>" href="index.php">Home</a></li>

                        <?php if ($user_id): ?>
                            <li class="nav-item"><a class="nav-link" href="categories.php?category=Women">Women's</a></li>
                            <li class="nav-item"><a class="nav-link" href="categories.php?category=Men">Men's</a></li>
                            <li class="nav-item"><a class="nav-link" href="categories.php">Products</a></li>
                        <?php endif; ?>

                        <li class="nav-item"><a class="nav-link <?= isActive('contact.php') ?>" href="contact.php">Contact</a></li>

                        <?php if (!$user_id): ?>
                            <li class="nav-item"><a class="nav-link btn btn-outline-dark text-start" href="login.php">Login</a></li>
                            <li class="nav-item"><a class="nav-link btn btn-dark text-start" href="signup.php">Register</a></li>
                        <?php else: ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="mobileUserDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="<?= $profile_image ?>" alt="User" style="image width: 24px; height: 24px; border-radius: 50%; object-fit: cover; margin-right: 8px;">
                                    <?= $username ?>
                                </a>
                                <ul class="dropdown-menu w-100" aria-labelledby="mobileUserDropdown">
                                    <li><a class="dropdown-item" href="shopping-histori.php"><i class="fa fa-history me-2"></i>Order History</a></li>
                                    <li><a class="dropdown-item" href="account-info.php"><i class="fa fa-user me-2"></i>Account Info</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa fa-sign-out me-2"></i>Logout</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center justify-content-between" href="cart.php">
                                    <span>My Cart</span>
                                    <?php if ($cart_count > 0): ?>
                                        <span class="badge bg-danger rounded-pill"><?= $cart_count ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mobile menu toggle
    document.getElementById('mobileMenuToggle').addEventListener('click', function() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('d-none');

        // Toggle aria-expanded attribute
        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', !isExpanded);
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        const mobileMenu = document.getElementById('mobileMenu');
        const toggleBtn = document.getElementById('mobileMenuToggle');

        if (!mobileMenu.contains(event.target) && event.target !== toggleBtn) {
            mobileMenu.classList.add('d-none');
            toggleBtn.setAttribute('aria-expanded', 'false');
        }
    });
</script>

<style>
    @keyframes pulseCart {
        0% { transform: scale(1); }
        20% { transform: scale(1.3); }
        50% { transform: scale(0.95); }
        80% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }

    .cart-pulse {
        animation: pulseCart 1s ease;
        color: #dc3545;
    }

    .dropdown-toggle::after {
        display: none;
    }

    .dropdown-menu {
        min-width: 200px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        border: none;
        padding: 0.5rem 0;
    }

    .dropdown-item {
        padding: 0.5rem 1.5rem;
        font-size: 0.9rem;
        transition: all 0.2s;
    }

    .dropdown-item:hover {
        background-color: #f8f9fa;
        padding-left: 1.75rem;
    }

    .dropdown-divider {
        margin: 0.3rem 0;
    }

    .nav-link.active {
        font-weight: 600;
        color: #0d6efd !important;
    }

    #mobileMenu {
        transition: all 0.3s ease;
    }

    .badge {
        font-size: 0.7rem;
    }

    .header__logo {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        padding: 10px 0;
        border-bottom: 3px solid #3498db;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .header__logo:hover {
        color: #3498db;
        transform: scale(1.02);
    }

    /* Responsive Adjustments */
    @media (max-width: 991.98px) {
        .header {
            padding: 0.5rem 1rem;
        }

        .header__menu ul {
            flex-direction: column;
            align-items: flex-start;
        }

        .header__right__auth,
        .header__right__widget {
            display: none !important;
        }

        .dropdown-menu {
            width: 100%;
        }

        #mobileMenuToggle {
            font-size: 1.2rem;
            padding: 0.4rem 0.6rem;
        }

        .nav-link {
            font-size: 1rem;
        }

        #mobileMenu {
            padding: 1rem;
        }

        .header__logo {
            font-size: 1.2rem;
            padding: 6px 0;
            border-bottom-width: 2px;
        }

        .dropdown-toggle img {
            width: 28px;
            height: 28px;
        }
    }

    @media (max-width: 575.98px) {
        .badge {
            font-size: 0.6rem;
        }

        .dropdown-item {
            font-size: 0.85rem;
        }

        .header__logo {
            font-size: 1rem;
        }
    }
</style>
