<?php
session_start();
include('conn.php');

$error = '';
$success = '';

if (isset($_POST['signup'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill all fields.";
    } else {
        $check_query = "SELECT * FROM users WHERE email = '$email'";
        $check_run = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_run) > 0) {
            $error = "Email already exists.";
        } else {
            $query = "INSERT INTO users (email, password, role) VALUES ('$email', '$password', 'customer')";
            $run = mysqli_query($conn, $query);
            if ($run) {
                $success = "Registration successful! Redirecting to login...";
                header("Refresh:2; url=login.php");
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ashion | Signup</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: #fff;
        }

        .signup-section {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 15px;
            min-height: 90vh;
        }

        .signup-box {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-wrap: wrap;
            max-width: 960px;
            width: 100%;
            overflow: hidden;
        }

        .left-panel {
            flex: 1;
            background: #f7f9fc;
            padding: 40px;
        }

        .left-panel h2 {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .left-panel .feature {
            display: flex;
            align-items: center;
            margin: 10px 0;
            color: #333;
        }

        .left-panel .feature i {
            color: #00b894;
            margin-right: 10px;
        }

        .right-panel {
            flex: 1;
            padding: 40px;
            background: #fff;
        }

        .form-header h2 {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #888;
            margin-bottom: 25px;
        }

        .form-group {
            position: relative;
            margin-bottom: 20px;
        }

        .form-group i {
            position: absolute;
            top: 13px;
            left: 14px;
            color: #aaa;
        }

        .form-control {
            padding: 12px 12px 12px 42px;
            border-radius: 8px;
            border: 1px solid #ddd;
            width: 100%;
        }

        .form-control:focus {
            border-color: #111;
        }

        .password-toggle {
            position: absolute;
            top: 13px;
            right: 14px;
            color: #aaa;
            cursor: pointer;
        }

        .btn-signup {
            width: 100%;
            padding: 12px;
            background: #111;
            color: #fff;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-signup:hover {
            background: #333;
        }

        .message {
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .signup-link {
            text-align: center;
            margin-top: 15px;
        }

        .signup-link a {
            color: #111;
            font-weight: 600;
        }

        /* Hide header elements like cart/user/search on auth page */
        .search-bar, .search-btn, .fa-user, .fa-shopping-cart, .cart-count, .dropdown-toggle {
            display: none !important;
        }

        @media(max-width: 768px) {
            .signup-box {
                flex-direction: column;
            }
            .left-panel, .right-panel {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

<?php include('header.php'); ?>

<div class="signup-section mt-5">
    <div class="signup-box">
        <!-- Left Panel -->
        <div class="left-panel">
           <div class="col-6 col-lg-2 d-flex align-items-center">
                <div class="header__logo" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 1.4rem; font-weight: 700; color: #2c3e50; letter-spacing: 0.5px; padding: 5px 0; display: inline-block; white-space: nowrap;">
                    <a href="index.php" style="color: inherit; text-decoration: none;">
                        <span style="color: #3498db;">Online</span> Shopping
                    </a>
                </div>
            </div>
            <p>Get access to:</p>
            <div class="feature"><i class="fa fa-check-circle"></i> Premium content</div>
            <div class="feature"><i class="fa fa-check-circle"></i> Personalized style picks</div>
            <div class="feature"><i class="fa fa-check-circle"></i> Wishlist & Save Items</div>
            <div class="feature"><i class="fa fa-check-circle"></i> Fast & Easy Checkout</div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="form-header">
                <h2>Signup</h2>
                <p>Create your account to start shopping</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <i class="fa fa-envelope"></i>
                    <input type="email" name="email" class="form-control" placeholder="Email address" required>
                </div>

                <div class="form-group">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                    <span class="password-toggle" id="togglePassword"><i class="fa fa-eye  "></i></span>
                </div>

                <button type="submit" name="signup" class="btn-signup">Sign Up</button>
            </form>

            <div class="signup-link">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.innerHTML = type === 'password'
            ? '<i class="fa fa-eye"></i>'
            : '<i class="fa fa-eye-slash"></i>';
    });
</script>

</body>
</html>
