<?php
session_start();
include("conn.php");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $subject && $message) {
        $stmt = $conn->prepare("INSERT INTO feedback (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        if ($stmt->execute()) {
            $_SESSION['msg'] = "✅ Thank you for your message! We'll get back to you soon.";
        } else {
            $_SESSION['msg'] = "❌ Oops! Something went wrong. Please try again.";
        }
        $stmt->close();
    } else {
        $_SESSION['msg'] = "⚠️ All fields are required.";
    }

    header("Location: contact.php");
    exit;
}

// Load user info
$profile_img = "user.png";
$display_name = "";
$cart_count = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($name);
    $stmt->fetch();
    $display_name = $name;
    $stmt->close();

    $imgPath = glob("uploads/" . $user_id . ".*");
    if ($imgPath) {
        $profile_img = $imgPath[0];
    }

    if (isset($_SESSION['cart'])) {
        $cart_count = array_sum(array_column($_SESSION['cart'], 'qty'));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact | Ashion</title>
    <meta name="description" content="Ashion Contact Page">
    <meta name="keywords" content="ashion, contact, fashion">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/elegant-icons.css">
    <link rel="stylesheet" href="css/jquery-ui.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/slicknav.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
include('header.php');
?>

<!-- Session Message -->
<?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-info text-center"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
<?php endif; ?>

<!-- Preloader -->
<div id="preloder"><div class="loader"></div></div>

<!-- Breadcrumb -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="breadcrumb__links">
            <a href="index.php"><i class="fa fa-home"></i> Home</a>
            <span>Contact</span>
        </div>
    </div>
</div>

<!-- Contact Section -->
<section class="contact spad">
    <div class="container">
        <div class="row">
            <!-- Contact Info -->
            <div class="col-lg-6 col-md-6">
                <div class="contact__content">
                    <div class="contact__address">
                        <h5>Contact info</h5>
                        <ul>
                            <li><h6><i class="fa fa-map-marker"></i> Address</h6><p>160 Pennsylvania Ave NW, Washington, PA 16101</p></li>
                            <li><h6><i class="fa fa-phone"></i> Phone</h6><p><span>125-711-811</span> <span>125-668-886</span></p></li>
                            <li><h6><i class="fa fa-headphones"></i> Support</h6><p>Support.photography@gmail.com</p></li>
                        </ul>
                    </div>
                    <div class="contact__form">
                        <h5>SEND MESSAGE</h5>
                        <form method="POST" action="contact.php">
                            <input type="text" name="name" placeholder="Name" required>
                            <input type="email" name="email" placeholder="Email" required>
                            <input type="text" name="subject" placeholder="Subject" required>
                            <textarea name="message" placeholder="Message" required></textarea>
                            <button type="submit" class="site-btn">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="col-lg-6 col-md-6">
                <div class="contact__map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18..." height="780" style="border:0;" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<?php include("footer.php"); ?>

<!-- Search Modal -->
<div class="search-model">
    <div class="h-100 d-flex align-items-center justify-content-center">
        <div class="search-close-switch">+</div>
        <form class="search-model-form">
            <input type="text" id="search-input" placeholder="Search here.....">
        </form>
    </div>
</div>

<!-- JS -->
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
</body>
</html>
