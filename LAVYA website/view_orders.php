<?php
session_start();
include 'db_connect.php';

// Ensure the user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user']['email'];

// Fetch user's orders
$stmt = $conn->prepare("SELECT * FROM orders WHERE email = :email ORDER BY order_date DESC");
$stmt->execute([':email' => $user_email]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAVYA Ayurvedic Skincare and Beauty products</title>
    <link rel="icon" href="images/logoLAVYA.jpg">
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/view.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>


    
</head>
<script>
function revealOnScroll() {
    const reveals = document.querySelectorAll(".reveal");

    reveals.forEach((element) => {
        const windowHeight = window.innerHeight;
        const elementTop = element.getBoundingClientRect().top;
        const revealPoint = 100;

        if (elementTop < windowHeight - revealPoint) {
            element.classList.add("active");
        }
    });
}

window.addEventListener("scroll", revealOnScroll);
window.addEventListener("load", revealOnScroll);
</script>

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
            <li class="nav-item"><a class="nav-link" href="About.html">AboutUs</a></li>
            <li class="nav-item"><a class="nav-link" href="Blog.html">Blog</a></li>
        </ul>

        <!-- Right side items -->
        <div class="nav-right d-flex align-items-center">

            <!-- Search -->
            <form class="form-inline search-form">
                <input class="form-control search-input" type="search" placeholder="Search products...">
                <button class="btn btn-outline-dark search-btn">Search</button>
            </form>

            <!-- My Account icon -->
            <a href="view_orders.php" class="nav-link active account-link">
                <i class="fa fa-user"></i>
                <strong>My Orders</strong>
            </a>

            <!-- Logout -->
            <a href="logout.php" class="nav-link">Logout</a>

        </div>

    </div>
  </div>
</nav>
  <div class="view reveal"></div> 
<div class="orders-wrapper container mt-5 pt-5 reveal">

    <div class="orders-header text-center mb-5 reveal">
        <h2>My Orders</h2>
        <p>Track and manage your Lavya purchases effortlessly.</p>
    </div>

    <?php if (empty($orders)) : ?>
        <div class="empty-orders text-center ">
            <h5>No orders yet</h5>
            <p>Start exploring our premium Ayurvedic collection.</p>
            <a href="index.php" class="btn btn-dark">Shop Now</a>
        </div>
    <?php else : ?>

        <?php foreach ($orders as $order) : ?>
            <div class="order-card mb-4">

                <div class="order-top d-flex justify-content-between align-items-center">
                    <div>
                        <h5>Order #<?= $order['id'] ?></h5>
                        <small><?= date("F j, Y", strtotime($order['order_date'])) ?></small>
                    </div>

                    <span class="status-badge 
                        <?= $order['status'] == 'Pending' ? 'pending' : 'completed' ?>">
                        <?= $order['status'] ?>
                    </span>
                </div>

                <div class="order-body mt-3">
                    <p><strong>Payment:</strong> <?= $order['payment_method'] ?></p>
                    <p><strong>Total:</strong> Rs. <?= number_format($order['total_price'], 2) ?></p>

                    <div class="order-items mt-3">
                        <h6>Items</h6>
                        <ul>
                            <?php
                            $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
                            $stmt->execute([$order['id']]);
                            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($items as $item) {
                                echo "<li>{$item['product_name']} × {$item['quantity']} <span>Rs. {$item['price']}</span></li>";
                            }
                            ?>
                        </ul>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>

    <?php endif; ?>

</div>

    <a href="index.php" class="btn btn-warning">Back to Home</a>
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
