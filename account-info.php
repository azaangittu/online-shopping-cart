<?php
session_start();
include('conn.php');

// Redirect to login if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Initialize variables
$error = '';
$success = '';
$edit_mode = isset($_GET['edit']) ? true : false;

// Get user details from database
$user_email = $_SESSION['user'];
$user_query = "SELECT email, profile_image FROM users WHERE email = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$user_result = $stmt->get_result();

if ($user_result->num_rows == 0) {
    // User not found in database
    session_destroy();
    header("Location: login.php");
    exit();
}

$user_data = $user_result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $password = trim($_POST['password']);
    
    // Handle profile image upload
    $profile_image = $user_data['profile_image']; // keep existing if not changed
    
    if (!empty($_FILES['profile_image']['name'])) {
        $target_dir = "uploads/profile_images/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $new_filename = "user_" . time() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        // Check if image file is a actual image
        $check = getimagesize($_FILES['profile_image']['tmp_name']);
        if ($check !== false) {
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
                // Delete old image if it exists
                if (!empty($user_data['profile_image']) && file_exists($user_data['profile_image'])) {
                    unlink($user_data['profile_image']);
                }
                $profile_image = $target_file;
            } else {
                $error = "Sorry, there was an error uploading your file.";
            }
        } else {
            $error = "File is not an image.";
        }
    }
    
    // Handle password update if provided
    $password_update = '';
    if (!empty($password)) {
        if (strlen($password) < 8) {
            $error = "Password must be at least 8 characters long";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $password_update = ", password = '$hashed_password'";
        }
    }
    
    if (empty($error)) {
        // Update user in database
        $update_query = "UPDATE users SET profile_image = ? $password_update WHERE email = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ss", $profile_image, $user_email);
        
        if ($stmt->execute()) {
            $success = "Profile updated successfully!";
            // Refresh user data
            $user_result = $conn->query("SELECT * FROM users WHERE email = '$user_email'");
            $user_data = $user_result->fetch_assoc();
            $edit_mode = false;
        } else {
            $error = "Error updating profile: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Information</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        body {
            margin-top: 100px;
            background-color: #f8f9fa;
            padding-top: 80px;
        }
        .account-container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .profile-header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            margin-bottom: 15px;
        }
        .profile-body {
            padding: 30px;
        }
        .info-item {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .info-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
        }
        .info-value {
            font-size: 1.1rem;
        }
        .edit-btn {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .image-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid #eee;
        }
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 10px;
        }
        .file-upload {
            position: relative;
            display: inline-block;
        }
        .file-upload-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>

    <div class="container mb-5">
        <div class="account-container">
            <div class="profile-header">
                <?php if (!$edit_mode): ?>
                    <a href="account-info.php?edit=true" class="btn btn-light edit-btn">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                <?php else: ?>
                    <a href="account-info.php" class="btn btn-light edit-btn">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                <?php endif; ?>
                
                <img src="<?php echo !empty($user_data['profile_image']) ? $user_data['profile_image'] : 'img/user-icon.png'; ?>" 
                     alt="Profile Picture" class="profile-pic">
                <h4><?php echo htmlspecialchars($user_data['email']); ?></h4>
            </div>

            <div class="profile-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if ($edit_mode): ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-4 text-center">
                            <img src="<?php echo !empty($user_data['profile_image']) ? $user_data['profile_image'] : 'img/user-icon.png'; ?>" 
                                 class="image-preview" id="imagePreview">
                            <div class="file-upload btn btn-primary mt-2">
                                <span><i class="fas fa-camera me-2"></i>Change Photo</span>
                                <input type="file" class="file-upload-input" name="profile_image" id="profileImage" accept="image/*">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" 
                                   value="<?php echo htmlspecialchars($user_data['email']); ?>" disabled>
                        </div>
                        
                        <div class="mb-3 position-relative">
                            <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                            <input type="password" class="form-control" id="password" name="password">
                            <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                        
                        <button type="submit" name="update_profile" class="btn btn-primary w-100 mt-3">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </form>
                    
                    <script>
                        // Image preview functionality
                        document.getElementById('profileImage').addEventListener('change', function(event) {
                            const file = event.target.files[0];
                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    document.getElementById('imagePreview').src = e.target.result;
                                }
                                reader.readAsDataURL(file);
                            }
                        });
                        
                        // Password toggle functionality
                        const togglePassword = document.querySelector('#togglePassword');
                        const password = document.querySelector('#password');
                        
                        togglePassword.addEventListener('click', function() {
                            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                            password.setAttribute('type', type);
                            this.classList.toggle('fa-eye');
                            this.classList.toggle('fa-eye-slash');
                        });
                    </script>
                <?php else: ?>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['email']); ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>