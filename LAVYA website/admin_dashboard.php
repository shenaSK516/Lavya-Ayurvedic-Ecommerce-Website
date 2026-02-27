<?php
session_start(); // Start the session

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php'); // Redirect to login if not an admin
    exit();
}

// Include the database connection
include 'db_connect.php';

// Handle Add Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $productName = $_POST['name'];
    $category = $_POST['category'];
    $serialNumber = $_POST['serial_number'];
    $price = $_POST['price'];
    
    // Image Upload Handling
    if (isset($_FILES['image_url']) && $_FILES['image_url']['error'] === 0) {
        $targetDir = "uploads/"; // Ensure this folder exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // Create folder if missing
        }

        $fileName = basename($_FILES["image_url"]["name"]);
        $targetFile = $targetDir . time() . "_" . $fileName; // Prevent duplicate names
        $fileType = mime_content_type($_FILES["image_url"]["tmp_name"]);
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["image_url"]["tmp_name"], $targetFile)) {
                $image = $targetFile;
            } else {
                echo "<script>alert('Error uploading file.');</script>";
                exit();
            }
        } else {
            echo "<script>alert('Invalid file type. Only JPG, PNG, and GIF allowed.');</script>";
            exit();
        } 
    } else {
        echo "<script>alert('Please select an image to upload.');</script>";
        exit();
    }

    // Insert new product into the database
    $stmt = $conn->prepare("INSERT INTO products (name, category, serial_number, price, image_url) VALUES (:name, :category, :serial_number, :price, :image_url)");
    $stmt->bindParam(':name', $productName);
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':serial_number', $serialNumber);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':image_url', $image);

    if ($stmt->execute()) {
        echo "<script>alert('Product added successfully!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error adding product.');</script>";
        print_r($stmt->errorInfo()); // Debugging
    }
}

// Handle Delete Product
if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];

    $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
    $stmt->bindParam(":id", $deleteId, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo "<script>alert('Product deleted successfully!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error deleting product.');</script>";
        print_r($stmt->errorInfo()); // Debugging
    }
}

// Fetch all products from the database
$stmt = $conn->prepare("SELECT * FROM products");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - LAVYA</title>
    <link rel="icon" href="images/logoLAVYA.jpg">
    <link rel="stylesheet" type="text/css" href="css/admin.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</head>
<body>
     <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top bg-white shadow-sm">
  <div class="container-fluid nav-container">

    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img id="logo1" src="images/logoLAVYA.jpg" alt="logo">
        <span class="brand-text">LAVYA</span>
    </a>

    <!-- Toggle (mobile) -->
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- All navbar items -->
    <div class="collapse navbar-collapse" id="navbarNav">

        <!-- Menu links -->
        <ul class="navbar-nav nav-center">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="Skinwellness.php">Skinwellness</a></li>
            <li class="nav-item"><a class="nav-link" href="Hairwellness.php">Hairwellness</a></li>
            <li class="nav-item"><a class="nav-link" href="Fragrances.php">Fragrances</a></li>
            <li class="nav-item"><a class="nav-link" href="admin_dashboard.php"><strong>Admin Dashboard</strong></a></li>
            <li class="nav-item"><a class="nav-link" href="admin_view_orders.php">View Orders</a></li>
        </ul>

        <!-- Right side items -->
        <div class="nav-right d-flex align-items-center">

            <!-- Logout -->
            <a href="logout.php" class="nav-link">Logout</a>

        </div>

    </div>
  </div>
</nav>
<!-- Font Awesome for icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Admin Dashboard Content -->
    <div class="admin-dashboard">
        <h1 style="color:rgba(12, 12, 12, 0.95);">...Admin Dashboard...</h1><br><br>
        <h3 style="color:rgba(246, 210, 30, 0.93);">Welcome admin!</h3>
        <!-- Add Product Form -->
        <div class="add-product-form">
            <h2>Add New Product</h2>
            <form action="admin_dashboard.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="Product Name" required>
                <input type="text" name="category" placeholder="Category" required>
                <input type="text" name="serial_number" placeholder="Serial Number" required>
                <input type="number" name="price" placeholder="Price" required>
                <input type="file" name="image_url" accept="image/*" required>

                <button type="submit" name="add_product" class="add-product-btn">Add Product</button>
            </form>
        </div>

        <!-- Products Table -->
        <div class="orders-table">
            <table>
                <thead>
                    <tr>
                        <th>Product Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Serial Number</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><img src="<?= $product['image_url'] ?>" alt="Product Image" class="product-image"></td>
                            <td><?= $product['name'] ?></td>
                            <td><?= $product['category'] ?></td>
                            <td><?= $product['serial_number'] ?></td>
                            <td>Rs.<?= $product['price'] ?></td>
                            <td>
                                <a href="edit_product.php?id=<?= $product['id'] ?>" class="edit-btn">Edit</a>
                                <a href="admin_dashboard.php?delete_id=<?= $product['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
    <div class="footer-container">
        <!-- About Us Section -->
        <div class="footer-about">
          <h3>About Us</h3>
          <p>Lavya brings you the finest luxury Ayurvedic skincare crafted with the wisdom of nature and the art of indulgence. Experience timeless beauty through our handcrafted products.</p>
        </div>
    
        <!-- Quick Links -->
        <div class="footer-links">
          <h3>Quick Links</h3>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="Skinwellness.php">Skinwellness</a></li>
            <li><a href="Hairwellness.php">Hairwellness</a></li>
            <li><a href="Fragrances.php">Fragrences</a></li>
            <li><a href="#">Contact Us</a></li>
            <li><a href="#">Terms & Conditions</a></li>
            <li><a href="#">Privacy Policy</a></li>
          </ul>
        </div>
    
        <!-- Connect with Us -->
        <div class="footer-connect">
          <h3>Connect with Us</h3>
          <ul class="social-media">
            <li><a href="#">Facebook</a></li>
            <li><a href="#">Instagram</a></li>
            <li><a href="#">Pinterest</a></li>
            <li><a href="#">Twitter</a></li>
            <li><a href="#">LinkedIn</a></li>
          </ul>
        </div>
    
        <!-- Contact Information -->
        <div class="footer-contact">
          <h3>Contact Information</h3>
          <p>Email: support@lavya.com</p>
          <p>Phone: +94-77-123-4567</p>
          <p>Address: Lavya Skincare Pvt. Ltd., Colombo, Sri Lanka</p>
        </div>
    
        <!-- Subscribe -->
        <div class="footer-newsletter">
          <h3>Newsletter</h3>
          <p>Stay updated with the latest offers and skincare tips. Subscribe to our newsletter!</p>
          <form>
            <input type="email" placeholder="Enter your email" required />
            <button type="submit">Subscribe</button>
          </form>
        </div>
    
        <!-- Payment Methods -->
        <div class="footer-payment">
          <h3>We Accept</h3>
          <img src="images/76a9e475-4850-476d-9e45-a93dc29286e8.jpg" alt="Visa">
          <img src="images/mastercard-logo.png" alt="MasterCard">
          <img src="images/c2270085-ed6c-475b-8544-38080e821d76.jpg" alt="PayPal">
        </div>
      </div>
    <div class="copy">
    <p>&copy; 2024 Lavya. Redefining Ayurvedic Luxury.</p></div>
    </footer>
</body>
</html>