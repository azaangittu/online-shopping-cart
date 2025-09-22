<?php
session_start();
include('conn.php');
?>


<?php
// File: categories.php



$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 1000;
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

// Build query
$query = "SELECT * FROM products WHERE stock > 0";
$params = [];

if (!empty($category)) {
    $query .= " AND category = ?";
    $params[] = $category;
}

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " AND price BETWEEN ? AND ?";
$params[] = $min_price;
$params[] = $max_price;

// Sorting
switch ($sort) {
    case 'price_low':
        $query .= " ORDER BY price ASC";
        break;
    case 'price_high':
        $query .= " ORDER BY price DESC";
        break;
    case 'newest':
        $query .= " ORDER BY created_at DESC";
        break;
    case 'popular':
    default:
        $query .= " ORDER BY RAND()";
        break;
}

// Prepare and execute query
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);

// Get categories
$categories_result = mysqli_query($conn, "SELECT DISTINCT category FROM products");
$categories = [];
while ($row = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $row['category'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Ashion - eCommerce Website Template">
<meta name="keywords" content="Ashion, Anon, eCommerce, unica, creative, html">
<title>Ashion | eCommerce Website</title>

<!-- Favicon -->
<link rel="shortcut icon" href="./assets/images/logo/favicon.ico" type="image/x-icon">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cookie&family=Montserrat:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<!-- CSS Styles -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
<link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
<link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
<link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
<link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
<link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
<link rel="stylesheet" href="css/style.css" type="text/css">
<link rel="stylesheet" href="./assets/css/style-prefix.css" type="text/css">\
<style>


.banner-btn {
  background-color: pink;
  color: white;
  padding: 8px 16px;
  border: none;
  border-radius: 5px;
  text-decoration: none;
  font-weight: bold;
  display: inline-block;
  transition: background-color 0.3s ease, color 0.3s ease;
}
a {

  color: gray;
  text-decoration: none;
}

a:hover {

  color: deeppink;
  text-decoration: none;
}

.banner-btn:hover {
  background-color: deeppink;
  color: white;
  text-decoration: none;
}
.search-container {
  display: flex;
  justify-content: center;
  margin: 10px 0;
}

.search-form {
  display: flex;
  align-items: center;
  border: 1px solid #ddd;
  border-radius: 25px;
  overflow: hidden;
  background-color: #fff;
  box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.search-input {
  border: none;
  padding: 8px 12px;
  outline: none;
  width: 200px;
  font-size: 14px;
}

.search-btn {
  background-color: pink;
  border: none;
  padding: 8px 12px;
  color: white;
  cursor: pointer;
  transition: background-color 0.3s ease;
  font-size: 16px;
}

.search-btn:hover {
  background-color: deeppink;
}

/* Sidebar container */
.sidebar {
  background-color: #fff0f5; /* light pink background */
  border-radius: 15px;
  padding: 20px;
  box-shadow: 0 0 12px rgba(255, 105, 180, 0.2);
  font-family: 'Segoe UI', sans-serif;
}

/* Accordion buttons */
.accordion-button {
  background-color: #ffe6f0;
  color: #cc0066;
  border-radius: 10px;
  transition: background-color 0.3s ease;
  font-weight: 500;
}

.accordion-button:not(.collapsed) {
  background-color: #ffccdd;
  color: #b30059;
}

.accordion-body {
  background-color: #fffdfd;
  font-size: 14px;
  color: #444;
}

/* Price range sliders */
.form-range::-webkit-slider-thumb {
  background-color: #ff69b4;
}
.form-range::-moz-range-thumb {
  background-color: #ff69b4;
}

/* Cute pink buttons */
.btn-pink {
  background-color: #ff69b4;
  border-color: #ff69b4;
  color: white;
  font-weight: bold;
  border-radius: 25px;
  padding: 8px 20px;
  transition: 0.3s ease-in-out;
}

.btn-pink:hover {
  background-color: #ff85c1;
  border-color: #ff85c1;
  transform: scale(1.05);
}

/* Sort list group */
.list-group-item-action {
  background-color: #fff0f5;
  color: #cc0066;
  border: none;
  border-radius: 8px;
  margin-bottom: 5px;
  transition: 0.2s ease;
}

.list-group-item-action:hover {
  background-color: #ffe0ec;
  color: #b30059;
  font-weight: 500;
}

.list-group-item-action.active {
  background-color: #ffb6c1 !important;
  color: white !important;
  font-weight: bold;
}

/* Optional: Scrollbar styling */
.sidebar::-webkit-scrollbar {
  width: 8px;
}
.sidebar::-webkit-scrollbar-thumb {
  background-color: #ffb6c1;
  border-radius: 10px;
}

.search-form input::placeholder {
  color: #999;
}
.search-form input:focus {
  background-color: #fefefe;
}


footer{
  background-color: #fff;
}
.cute-btn {
    display: inline-block;
    background: #ffffff;
    color: gray;
    padding: 10px 20px;
    width: 100%;
    font-size: 14px;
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

</head>

<body>





<?php
include('header.php')
?>



  <!--
    - NOTIFICATION TOAST
  -->





  <!--
    - MAIN
  -->

<main >


    <!--
      - BANNER
    -->


<div class="container-fluid   py-5 mt-5 ">
    <div class="row mt-5">


 <div class="col-lg-3 ">
  <div class="sticky-top" style="top: 100px; z-index: 100;">
    <div class="accordion" id="sidebarAccordion">

      <!-- Categories -->
      <div class="accordion-item">
        <h2 class="accordion-header m-1 text-center" id="headingCategories">
        
           
            Categories
       
        </h2>
      
    <div class="accordion-body p-0">
  <ul class="list-group list-group-flush">

    <!-- All Products -->
    <li class="list-group-item py-2 px-3 <?= empty($category) ? 'active' : '' ?>" style="background: <?= empty($category) ? 'pink' : 'transparent' ?>;">
      <a href="categories.php"
         class="text-decoration-none d-block"
         style="color: <?= empty($category) ? '#fff' : 'deeppink' ?>; font-weight: <?= empty($category) ? 'bold' : 'normal' ?>;">
        All Products
      </a>
    </li>

    <!-- Dynamic Categories -->
    <?php foreach ($categories as $cat): ?>
      <li class="list-group-item py-2 px-3 <?= $category === $cat ? 'active' : '' ?>" style="background: <?= $category === $cat ? 'pink' : 'transparent' ?>;">
        <a href="categories.php?category=<?= urlencode($cat) ?>"
           class="text-decoration-none d-block"
           style="color: <?= $category === $cat ? '#fff' : 'deeppink' ?>; font-weight: <?= $category === $cat ? 'bold' : 'normal' ?>;">
          <?= $cat ?>
        </a>
      </li>
    <?php endforeach; ?>

  </ul>
</div>

      </div>

      <!-- Price Range -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingPrice">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapsePrice" aria-expanded="false" aria-controls="collapsePrice">
          
            Price Range
          </button>
        </h2>
        <div id="collapsePrice" class="accordion-collapse collapse" aria-labelledby="headingPrice"
          data-bs-parent="#sidebarAccordion">
          <div class="accordion-body">
            <form method="GET">
              <?php if (!empty($category)): ?>
                <input type="hidden" name="category" value="<?= $category ?>">
              <?php endif; ?>
              <div class="mb-3">
                <label for="min_price" class="form-label">Min Price</label>
                <input type="range" class="form-range" min="0" max="1000" step="10" id="min_price"
                  name="min_price" value="<?= $min_price ?>" oninput="updateMinPrice(this.value)">
                <span id="min_price_value">$<?= $min_price ?></span>
              </div>
              <div class="mb-3">
                <label for="max_price" class="form-label">Max Price</label>
                <input type="range" class="form-range" min="0" max="1000" step="10" id="max_price"
                  name="max_price" value="<?= $max_price ?>" oninput="updateMaxPrice(this.value)">
                <span id="max_price_value">$<?= $max_price ?></span>
              </div>
              <button type="submit" class="btn btn-pink w-100">Apply Filters</button>
            </form>
          </div>
        </div>
      </div>

      <!-- Sort Options -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingSort">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseSort" aria-expanded="false" aria-controls="collapseSort">
            Sort By
          </button>
        </h2>
        <div id="collapseSort" class="accordion-collapse collapse" aria-labelledby="headingSort"
          data-bs-parent="#sidebarAccordion">
          <div class="accordion-body p-0">
            <div class="list-group list-group-flush">
              <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'popular'])) ?>"
                class="list-group-item list-group-item-action <?= $sort === 'popular' || empty($sort) ? 'active' : '' ?>">
                Popularity
              </a>
              <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'newest'])) ?>"
                class="list-group-item list-group-item-action <?= $sort === 'newest' ? 'active' : '' ?>">
                Newest First
              </a>
              <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'price_low'])) ?>"
                class="list-group-item list-group-item-action <?= $sort === 'price_low' ? 'active' : '' ?>">
                Price: Low to High
              </a>
              <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'price_high'])) ?>"
                class="list-group-item list-group-item-action <?= $sort === 'price_high' ? 'active' : '' ?>">
                Price: High to Low
              </a>
            </div>
          </div>
        </div>
      </div>

    </div> <!-- /.accordion -->
  </div> <!-- /.sticky-top -->
</div> <!-- /.col-lg-3 -->

 
        <!-- Products -->
        <div class="col-lg-9">
      
 <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

  <h2 class="display-6 mb-2 mb-md-0">
    <?= !empty($category) ? htmlspecialchars($category) : 'All Products' ?>
  </h2>

  <div class="search-container">
    <form method="GET" class="search-form d-flex align-items-center" 
          style="border: 1px solid #ccc; border-radius: 25px; overflow: hidden; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
      
      <input type="text" name="search" placeholder="Search products..." 
             value="<?= htmlspecialchars($search) ?>" 
             style="border: none; padding: 8px 12px; outline: none; width: 200px; font-size: 14px; background: transparent;">
      
      <?php if (!empty($category)): ?>
        <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
      <?php endif; ?>
      
      <button type="submit"
              style="background-color: #ff69b4; border: none; padding: 8px 12px; color: white; cursor: pointer; font-size: 16px; border-radius: 0px 50px 50px 0px 0px; display: flex; align-items: center; justify-content: center;">
     <li><span class="icon_search search-switch"></span></li>
      </button>
      
    </form>
  </div>

</div>

<?php if (count($products) > 0): ?>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <div class="showcase">
                <div class="showcase-banner">
                    <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-img default "   style="height: 300px; width: auto; object-fit: cover; display: block;" >
                    <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-img hover  "  style="height: 300px; width: auto; object-fit: cover; display: block;" >

                    <?php if (isset($product['discount']) && $product['discount'] > 0): ?>
                        <p class="showcase-badge"><?= $product['discount'] ?>%</p>
                    <?php endif; ?>

                    <div class="showcase-actions">
                        <!-- Add to Wishlist -->
                        <form method="POST" action="add_to_cart.php" class="d-inline">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <button type="submit" name="add_to_cart" class="btn-action" title="Add to cart">
                                <ion-icon name="heart-outline"></ion-icon>
                            </button>
                        </form>

                        <!-- View Product -->
                        <a href="product.php?id=<?= $product['id'] ?>" class="btn-action" title="View Details">
                            <ion-icon name="eye-outline"></ion-icon>
                        </a>

                        <!-- Repeat/Compare Placeholder -->
                        <button class="btn-action" title="Compare or Repeat">
                            <ion-icon name="repeat-outline"></ion-icon>
                        </button>

                        <!-- Add to Cart -->
                        <form method="POST" action="add_to_cart.php" class="d-inline">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <button type="submit" name="add_to_cart" class="btn-action" title="Add to Cart">
                                <ion-icon name="bag-add-outline"></ion-icon>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="showcase-content">
                    <a href="categories.php?category=<?= urlencode($product['category']) ?>" class="showcase-category"><?= $product['category'] ?></a>
                    <a href="product.php?id=<?= $product['id'] ?>">
                        <h3 class="showcase-title"><?= $product['name'] ?></h3>
                    </a>

                 <div class="add-to-cart-btn text-center mt-2">
    <a href="product.php?id=<?= $product['id'] ?>" class="cute-btn">
        <i class="fa fa-shopping-cart me-2"></i> Add to Cart
    </a>
</div>


                    <!-- Pricing -->
                    <div class="price-box">
                        <p class="price">$<?= number_format($product['price'], 2) ?></p>
                        <?php if (isset($product['original_price']) && $product['original_price'] > $product['price']): ?>
                            <del>$<?= number_format($product['original_price'], 2) ?></del>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="no-products text-center">
        <img src="./assets/images/empty-cart.png" alt="No products found" width="200">
        <h3>No products found</h3>
        <p>Try adjusting your search or filter criteria</p>
        <a href="categories.php" class="btn btn-pink mt-3">Browse All Products</a>
    </div>
<?php endif; ?>
</div>
 
    <div class="banner">

      <div class="container">

        <div class="slider-container has-scrollbar">

          <div class="slider-item">

            <img src="./assets/images/banner-1.jpg" alt="women's latest fashion sale" class="banner-img">

            <div class="banner-content">

              <p class="banner-subtitle">Trending item</p>

              <h2 class="banner-title">Women's latest fashion sale</h2>

              <p class="banner-text">
                starting at &dollar; <b>20</b>.00
              </p>

              <a href="http://localhost/shoping/categories.php?category=Women" class="banner-btn">Shop now</a>

            </div>

          </div>

          <div class="slider-item">

            <img src="./assets/images/banner-2.jpg" alt="modern sunglasses" class="banner-img">

            <div class="banner-content">

              <p class="banner-subtitle">Trending accessories</p>

              <h2 class="banner-title">Modern sunglasses</h2>

              <p class="banner-text">
                starting at &dollar; <b>15</b>.00
              </p>

              <a href="#" class="banner-btn">Shop now</a>

            </div>

          </div>

          <div class="slider-item">

            <img src="./assets/images/banner-3.jpg" alt="new fashion summer sale" class="banner-img">

            <div class="banner-content">

              <p class="banner-subtitle">Sale Offer</p>

              <h2 class="banner-title">New fashion summer sale</h2>

              <p class="banner-text">
                starting at &dollar; <b>29</b>.99
              </p>

              <a href="#" class="banner-btn">Shop now</a>

            </div>

          </div>

        </div>

      </div>

    </div>



    <div>

      <div class="container">

        <div class="testimonials-box">

          <!--
            - TESTIMONIALS
          -->

          <div class="testimonial">

            <h2 class="title">testimonial</h2>

            <div class="testimonial-card">

              <img src="./assets/images/testimonial-1.jpg" alt="alan doe" class="testimonial-banner" width="80" height="80">

              <p class="testimonial-name">Alan Doe</p>

              <p class="testimonial-title">CEO & Founder Invision</p>

              <img src="./assets/images/icons/quotes.svg" alt="quotation" class="quotation-img" width="26">

              <p class="testimonial-desc">
                Lorem ipsum dolor sit amet consectetur Lorem ipsum
                dolor dolor sit amet.
              </p>

            </div>

          </div>



          <!--
            - CTA
          -->

          <div class="cta-container">

            <img src="./assets/images/cta-banner.jpg" alt="summer collection" class="cta-banner">

            <a href="#" class="cta-content">

              <p class="discount">25% Discount</p>

              <h2 class="cta-title">Summer collection</h2>

              <p class="cta-text">Starting @ $10</p>

              <button class="cta-btn">Shop now</button>

            </a>

          </div>



          <!--
            - SERVICE
          -->

          <div class="service">

            <h2 class="title">Our Services</h2>

            <div class="service-container">

              <a href="#" class="service-item">

                <div class="service-icon">
                  <ion-icon name="boat-outline"></ion-icon>
                </div>

                <div class="service-content">

                  <h3 class="service-title">Worldwide Delivery</h3>
                  <p class="service-desc">For Order Over $100</p>

                </div>

              </a>

              <a href="#" class="service-item">
              
                <div class="service-icon">
                  <ion-icon name="rocket-outline"></ion-icon>
                </div>
              
                <div class="service-content">
              
                  <h3 class="service-title">Next Day delivery</h3>
                  <p class="service-desc">UK Orders Only</p>
              
                </div>
              
              </a>

              <a href="#" class="service-item">
              
                <div class="service-icon">
                  <ion-icon name="call-outline"></ion-icon>
                </div>
              
                <div class="service-content">
              
                  <h3 class="service-title">Best Online Support</h3>
                  <p class="service-desc">Hours: 8AM - 11PM</p>
              
                </div>
              
              </a>

              <a href="#" class="service-item">
              
                <div class="service-icon">
                  <ion-icon name="arrow-undo-outline"></ion-icon>
                </div>
              
                <div class="service-content">
              
                  <h3 class="service-title">Return Policy</h3>
                  <p class="service-desc">Easy & Free Return</p>
              
                </div>
              
              </a>

              <a href="#" class="service-item">
              
                <div class="service-icon">
                  <ion-icon name="ticket-outline"></ion-icon>
                </div>
              
                <div class="service-content">
              
                  <h3 class="service-title">30% money back</h3>
                  <p class="service-desc">For Order Over $100</p>
              
                </div>
              
              </a>

            </div>

          </div>

        </div>

      </div>

    </div>





    <!--
      - BLOG
    -->

    <div class="blog">

      <div class="container">

        <div class="blog-container has-scrollbar">

          <div class="blog-card">

            <a href="#">
              <img src="./assets/images/blog-1.jpg" alt="Clothes Retail KPIs 2021 Guide for Clothes Executives" width="300" class="blog-banner">
            </a>

            <div class="blog-content">

              <a href="#" class="blog-category">Fashion</a>

              <a href="#">
                <h3 class="blog-title">Clothes Retail KPIs 2021 Guide for Clothes Executives.</h3>
              </a>

              <p class="blog-meta">
                By <cite>Mr Admin</cite> / <time datetime="2022-04-06">Apr 06, 2022</time>
              </p>

            </div>

          </div>

          <div class="blog-card">
          
            <a href="#">
              <img src="./assets/images/blog-2.jpg" alt="Curbside fashion Trends: How to Win the Pickup Battle."
                class="blog-banner" width="300">
            </a>
          
            <div class="blog-content">
          
              <a href="#" class="blog-category">Clothes</a>
          
              <h3>
                <a href="#" class="blog-title">Curbside fashion Trends: How to Win the Pickup Battle.</a>
              </h3>
          
              <p class="blog-meta">
                By <cite>Mr Robin</cite> / <time datetime="2022-01-18">Jan 18, 2022</time>
              </p>
          
            </div>
          
          </div>

          <div class="blog-card">
          
            <a href="#">
              <img src="./assets/images/blog-3.jpg" alt="EBT vendors: Claim Your Share of SNAP Online Revenue."
                class="blog-banner" width="300">
            </a>
          
            <div class="blog-content">
          
              <a href="#" class="blog-category">Shoes</a>
          
              <h3>
                <a href="#" class="blog-title">EBT vendors: Claim Your Share of SNAP Online Revenue.</a>
              </h3>
          
              <p class="blog-meta">
                By <cite>Mr Selsa</cite> / <time datetime="2022-02-10">Feb 10, 2022</time>
              </p>
          
            </div>
          
          </div>

          <div class="blog-card">
          
            <a href="#">
              <img src="./assets/images/blog-4.jpg" alt="Curbside fashion Trends: How to Win the Pickup Battle."
                class="blog-banner" width="300">
            </a>
          
            <div class="blog-content">
          
              <a href="#" class="blog-category">Electronics</a>
          
              <h3>
                <a href="#" class="blog-title">Curbside fashion Trends: How to Win the Pickup Battle.</a>
              </h3>
          
              <p class="blog-meta">
                By <cite>Mr Pawar</cite> / <time datetime="2022-03-15">Mar 15, 2022</time>
              </p>
          
            </div>
          
          </div>

        </div>

      </div>

    </div>

  </main>
<?php include("footer.php"); ?>



       <script>
// Update price display values
function updateMinPrice(value) {
    document.getElementById('min_price_value').textContent = value;
}

function updateMaxPrice(value) {
    document.getElementById('max_price_value').textContent = value;
}

// Accordion functionality
document.addEventListener('DOMContentLoaded', function() {
    const accordionBtns = document.querySelectorAll('[data-accordion-btn]');
    
    accordionBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const accordionContent = btn.parentElement.querySelector('[data-accordion]');
            const isOpen = accordionContent.getAttribute('data-accordion') === 'open';
            
            if (isOpen) {
                accordionContent.style.maxHeight = '0';
                accordionContent.setAttribute('data-accordion', 'closed');
                btn.querySelector('.add-icon').style.display = 'block';
                btn.querySelector('.remove-icon').style.display = 'none';
            } else {
                accordionContent.style.maxHeight = accordionContent.scrollHeight + 'px';
                accordionContent.setAttribute('data-accordion', 'open');
                btn.querySelector('.add-icon').style.display = 'none';
                btn.querySelector('.remove-icon').style.display = 'block';
            }
        });
    });
    
    // Initialize accordions
    const accordions = document.querySelectorAll('[data-accordion]');
    accordions.forEach(acc => {
        if (acc.getAttribute('data-accordion') === 'open') {
            acc.style.maxHeight = acc.scrollHeight + 'px';
        } else {
            acc.style.maxHeight = '0';
        }
    });
});
</script>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!--
    - custom js link
  -->
  <script src="./assets/js/script.js"></script>

  <!--
    - ionicon link
  -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
  
<!-- In footer section or before closing body tag -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>