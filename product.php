<?php
// product.php
session_start();
include("conn.php");
include("header.php");

// Validate product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: categories.php");
    exit;
}

$product_id = intval($_GET['id']);

// Fetch product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header("Location: categories.php");
    exit;
}
$product = $result->fetch_assoc();

// Fetch related products
$related_products = [];
$stmt = $conn->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$stmt->bind_param("si", $product['category'], $product_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $related_products[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Ashion Template">
    <meta name="keywords" content="Ashion, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= htmlspecialchars($product['name']) ?> | Ashion</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>
<body>
<div class="container py-5">
    <!-- Flash Messages -->
    <?php if (isset($_SESSION['cart_updated']) && $_SESSION['cart_updated']): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Item added to cart successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['cart_updated']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent px-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="categories.php">Shop</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Image -->
        <div class="col-md-6">
            <div class="card">
                <img src="<?= $product['image'] ?>" class="card-img-top" alt="<?= $product['name'] ?>">
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-md-6 my-auto">
            <h3><?= htmlspecialchars($product['name']) ?></h3>
            <!-- <p class="text-muted">Brand: <?= htmlspecialchars($product['brand']) ?></p> -->
            <div class="mb-2 text-warning">
                ★★★★☆ <span class="text-muted">(<?= $product['reviews'] ?? 24 ?> reviews)</span>
            </div>
            <h4 class="text-danger">$<?= number_format($product['price'], 2) ?>
                <?php if (!empty($product['old_price'])): ?>
                    <small class="text-muted"><s>$<?= number_format($product['old_price'], 2) ?></s></small>
                <?php endif; ?>
            </h4>

            <form method="POST" action="">
                <input type="hidden" name="product_id" value="<?= $product_id ?>">
                <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name']) ?>">

                <?php if (!empty($product['sizes'])): ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Size</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php 
                            $sizes = explode(',', $product['sizes']);
                            foreach ($sizes as $size): 
                            ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="size" 
                                           id="size_<?= trim($size) ?>" value="<?= trim($size) ?>" required>
                                    <label class="form-check-label" for="size_<?= trim($size) ?>">
                                        <?= trim($size) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($product['colors'])): ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Color</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php 
                            $colors = explode(',', $product['colors']);
                            foreach ($colors as $color): 
                            ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="color" 
                                           id="color_<?= trim($color) ?>" value="<?= trim($color) ?>" >
                                    <label class="form-check-label" for="color_<?= trim($color) ?>">
                                        <?= trim($color) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?= $product['stock'] ?>">
                    </div>
                    <div class="col-md-9 d-flex align-items-end">
                        <span class="text-muted"><?= $product['stock'] ?> available</span>
                    </div>
                </div>
                <style>
                    .cute-btn {
    display: inline-block;
    background: #ffffff;
    color: gray;
    padding: 10px 20px;
    width: 100%;
    font-size: 16px;
    border: 1px solid gray;
    border-radius: 4px;
    text-decoration: none;
    transition: all 0.3s ease-in-out;
}

.cute-btn:hover {
    border: 2px solid pink;
    color: pink;
    font-weight: bold;
}
                </style>
                
                <div class="d-grid gap-2 d-md-flex">
                    <button type="submit" name="add_to_cart" class="btn cute-btn btn-lg flex-grow-1" formaction="add_to_cart.php">
                        <i class="fas fa-cart-plus me-2"></i> Add to Cart
                    </button>
                    <button type="submit" name="buy_now" class="btn  cute-btn btn-lg flex-grow-1" formaction="buynowsingle.php">
                        <i class="fas fa-shopping-cart me-2"></i> Buy Now
                    </button>
                
                </div>
            </form>
            
            <p class="mt-3">
                <strong>Stock:</strong> <?= $product['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?>
            </p>
            <p><strong>Shipping:</strong> Free on orders over $50</p>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mt-5">
        <ul class="nav nav-tabs" id="productTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#desc">Description</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specs">Specifications</a>
            </li>
        </ul>
        <div class="tab-content border p-3">
            <div class="tab-pane fade show active" id="desc">
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </div>
            <div class="tab-pane fade" id="specs">
                <table class="table">
                    <tr><th>Material</th><td>100% Cotton</td></tr>
                    <tr><th>Size Options</th><td><?= htmlspecialchars($product['sizes']) ?></td></tr>
                    <tr><th>Colors</th><td><?= htmlspecialchars($product['colors']) ?></td></tr>
                    <tr><th>Stock</th><td><?= $product['stock'] ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
        <h4 class="mt-5">Related Products</h4>
        <div class="row">
            <?php foreach ($related_products as $rel): ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100">
                        <img src="<?= $rel['image'] ?>" class="card-img-top" alt="<?= $rel['name'] ?>">
                        <div class="card-body">
                            <h6><?= $rel['name'] ?></h6>
                            <p class="text-danger fw-bold">$<?= number_format($rel['price'], 2) ?></p>
                            <a href="product.php?id=<?= $rel['id'] ?>" class="btn btn-sm btn-outline-primary w-100">View</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include("footer.php"); ?>

<!-- JS Files -->
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/jquery-ui.min.js"></script>
<script src="js/mixitup.min.js"></script>
<script src="js/jquery.countdown.min.js"></script>
<script src="js/jquery.slicknav.js"></script>
<script src="js/owl.carousel.min.js"></script>
</body>
</html>