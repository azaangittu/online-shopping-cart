<?php
include "conn.php";

if (isset($_POST['submitbtn'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $created_at = date('Y-m-d H:i:s');

    $img_name = $_FILES['image']['name'];
    $img_size = $_FILES['image']['size'];
    $img_type = $_FILES['image']['type'];
    $tmp_name = $_FILES['image']['tmp_name'];

    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
    $folder = "images/" . basename($img_name);

    if (in_array(strtolower($img_type), $allowed_types)) {
        if ($img_size < 2000000) { // max 2MB
            if (move_uploaded_file($tmp_name, $folder)) {
                $query = "INSERT INTO products (name, description, price, stock, image, category, created_at)
                          VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($query);
            $stmt->bind_param("ssdisss", $name, $description, $price, $stock, $folder, $category, $created_at);


                
                if ($stmt->execute()) {
                    echo "<script>
                    alert('Product Uploads Successfuly')
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Product uploaded successfully.',
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                window.location.href='index.php?section=products';
                            });
                          </script>";
                } else {
                    echo "<script>
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Database insert failed.',
                                showConfirmButton: false,
                                timer: 1500
                            });
                          </script>";
                }
            } else {
                echo "<script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Image upload failed.',
                            showConfirmButton: false,
                            timer: 1500
                        });
                      </script>";
            }
        } else {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Image size must be less than 2MB.',
                        showConfirmButton: false,
                        timer: 1500
                    });
                  </script>";
        }
    } else {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Only JPG, JPEG, or PNG files are allowed.',
                    showConfirmButton: false,
                    timer: 1500
                });
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <style>
    :root {
      --primary-color: #4e73df;
      --secondary-color: #f8f9fc;
      --accent-color: #e74a3b;
      --text-color: #5a5c69;
      --light-color: #ffffff;
      --dark-color: #343a40;
      --success-color: #1cc88a;
      --sidebar-width: 250px;
    }
    
    body {
      background-color: var(--secondary-color);
      color: var(--text-color);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .admin-container {
      margin-left: var(--sidebar-width);
      padding: 30px;
      transition: all 0.3s;
    }
    
    .form-container {
      max-width: 700px;
      margin: 0 auto;
      padding: 30px;
      background: var(--light-color);
      border-radius: 10px;
      box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
      animation: fadeIn 0.5s ease-out;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .form-header {
      border-bottom: 1px solid rgba(0, 0, 0, 0.1);
      padding-bottom: 15px;
      margin-bottom: 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .form-header h3 {
      color: var(--primary-color);
      font-weight: 600;
      margin: 0;
    }
    
    .form-control, .form-select {
      border-radius: 0.35rem;
      padding: 0.75rem 1rem;
      border: 1px solid #d1d3e2;
      transition: all 0.3s;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }
    
    .btn-submit {
      background-color: var(--primary-color);
      border: none;
      padding: 12px;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.3s;
    }
    
    .btn-submit:hover {
      background-color: #3a5bc7;
      transform: translateY(-2px);
    }
    
    .preview-image {
      max-width: 150px;
      max-height: 150px;
      border-radius: 8px;
      border: 2px dashed #ddd;
      padding: 5px;
      display: none;
      margin-top: 10px;
      animation: fadeIn 0.5s ease-out;
    }
    
    .form-label {
      font-weight: 600;
      margin-bottom: 8px;
    }
    
    .back-btn {
      color: var(--primary-color);
      transition: all 0.3s;
    }
    
    .back-btn:hover {
      transform: translateX(-3px);
    }
  </style>
</head>
<body>

<!-- Include your admin sidebar/navbar here -->
  
<div class="admin-container">
  <div class="form-container">
    <div class="form-header">
      <h3><i class="fas fa-box me-2"></i>Add New Product</h3>
      <a href="admin.php?section=products" class="back-btn">
        <i class="fas fa-arrow-left me-1"></i>Back to Products
      </a>
    </div>
    
    <form action="" method="POST" enctype="multipart/form-data" id="productForm">
      
      <div class="row mb-4">
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label">Category</label>
            <select name="category" class="form-select" required>
              <option value="" disabled selected>Select category</option>
              <option value="Men">Men</option>
              <option value="Women">Women</option>
              <option value="Sports">Sports</option>
              <option value="Toys/Gifts">Toys/Gifts</option>
              <option value="Home">Home</option>
              <option value="Electronics">Electronics</option>
              <option value="Accessories">Accessories</option>
            </select>
          </div>
        </div>
      </div>
      
      <div class="form-group mb-4">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4" placeholder="Enter detailed product description" required></textarea>
      </div>
      
      <div class="row mb-4">
        <div class="col-md-4">
          <div class="form-group">
            <label class="form-label">Price (PKR)</label>
            <div class="input-group">
              <span class="input-group-text">Rs.</span>
              <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
            </div>
          </div>
        </div>
        
        <div class="col-md-4">
          <div class="form-group">
            <label class="form-label">Stock Quantity</label>
            <input type="number" name="stock" class="form-control" placeholder="0" required>
          </div>
        </div>
        
        <div class="col-md-4">
          <div class="form-group">
            <label class="form-label">Created At</label>
            <input type="text" name="created_at" class="form-control" value="<?= date('Y-m-d H:i:s'); ?>" readonly>
          </div>
        </div>
      </div>
      
      <div class="form-group mb-4">
        <label class="form-label">Product Image</label>
        <input type="file" name="image" id="imageUpload" class="form-control" accept="image/*" required>
        <img id="imagePreview" src="#" alt="Preview" class="preview-image">
      </div>
      
      <button type="submit" class="btn btn-submit btn-primary w-100 py-3" name="submitbtn">
        <i class="fas fa-save me-2"></i>Save Product
      </button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // Image preview functionality
  document.getElementById('imageUpload').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        const preview = document.getElementById('imagePreview');
        preview.src = event.target.result;
        preview.style.display = 'block';
      }
      reader.readAsDataURL(file);
    }
  });

  // Form validation
  document.getElementById('productForm').addEventListener('submit', function(e) {
    const price = document.querySelector('input[name="price"]');
    const stock = document.querySelector('input[name="stock"]');
    
    if (parseFloat(price.value) <= 0) {
      e.preventDefault();
      Swal.fire({
        icon: 'error',
        title: 'Invalid Price',
        text: 'Price must be greater than 0',
        showConfirmButton: false,
        timer: 1500
      });
      price.focus();
    }
    
    if (parseInt(stock.value) < 0) {
      e.preventDefault();
      Swal.fire({
        icon: 'error',
        title: 'Invalid Stock',
        text: 'Stock quantity cannot be negative',
        showConfirmButton: false,
        timer: 1500
      });
      stock.focus();
    }
  });
</script>
</body>
</html>