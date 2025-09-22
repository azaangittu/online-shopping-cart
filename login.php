<?php
session_start();
include('conn.php');

if (isset($_POST['loginbtn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $run = mysqli_query($conn, $query);

    if (mysqli_num_rows($run) > 0) {
        $data = mysqli_fetch_assoc($run);
        $_SESSION["user_id"] = $data['id'];
        $_SESSION["user"] = $data['email'];
        $_SESSION["role"] = $data['role'];

        if ($data['role'] === 'admin') {
            header('Location: admin.php');
        } else {
            header('Location: index.php');
        }
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Ashion Login">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ashion | Login</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">

    <!-- Font Awesome (for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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

        .signup-link {
            text-align: center;
            margin-top: 15px;
        }

        .signup-link a {
            color: #111;
            font-weight: 600;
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

<div class="container signup-section mt-5">
    <div class="signup-box">
        <!-- Left Panel -->
        <div class="left-panel">
            <h2>Welcome Back</h2>
            <p>Login to access your account and enjoy exclusive features:</p>
            <div class="feature"><i class="fas fa-check-circle"></i> Access to premium content</div>
            <div class="feature"><i class="fas fa-check-circle"></i> Personalized recommendations</div>
            <div class="feature"><i class="fas fa-check-circle"></i> Save your preferences</div>
            <div class="feature"><i class="fas fa-check-circle"></i> Fast checkout process</div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="form-header">
                <h2>Login</h2>
                <p>Enter your credentials to continue</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" class="form-control" placeholder="Email address" required>
                </div>

                <div class="form-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                    <span class="password-toggle" id="togglePassword"><i class="fas fa-eye"></i></span>
                </div>

                <button type="submit" name="loginbtn" class="btn-signup">Login</button>
            </form>

            <div class="signup-link">
                Don't have an account? <a href="signup.php">Sign up here</a>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>

<!-- JS for password toggle -->
<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.innerHTML = type === 'password'
            ? '<i class="fas fa-eye"></i>'
            : '<i class="fas fa-eye-slash"></i>';
    });
</script>

</body>
</html>
