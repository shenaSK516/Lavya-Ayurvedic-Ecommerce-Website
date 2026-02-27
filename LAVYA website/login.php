<?php
session_start();
include 'db_connect.php';

// If already logged in → redirect to My Account
if (isset($_SESSION['user'])) {
    header("Location: view_orders.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password']; // Fixed the typo here

    // Fetch user from the database
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
      // Verify the password
      if (password_verify($password, $user['password'])) {
          // Password is correct
          $_SESSION['user'] = [
              'user_id' => $user['user_id'],
              'username' => $user['username'],
              'email' => $user['email'],
              'role' => $user['role']
          ];

          // Redirect based on role
          if ($user['role'] === 'admin') {
              header('Location: admin_dashboard.php');
          } else {
              header('Location: Skinwellness.php');
          }
          exit(); // Ensure no further code is executed after redirection
      } else {
          // Password is incorrect
          echo "<script>alert('nvalid email or password!');</script>";
      }
  } else {
      // User not found
      echo "<script>alert('Invalid email or password!');</script>";
  }
}
?>

<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LAVYA Ayurvedic Skincare and Beauty products</title>
        <link rel="icon" href="images/logoLAVYA.jpg">
        <link rel="stylesheet" type="text/css" href="css/style.css">
        <link rel="stylesheet" type="text/css" href="css/Login.css">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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

    <body >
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
            <a href="login.php" class="nav-link login-link">
                <i class="fa fa-user"></i>
                <strong>Login </strong>
            </a>

            <!-- Logout -->
            <a href="logout.php" class="nav-link">Logout</a>

        </div>

    </div>
  </div>
</nav>

<!-- Font Awesome for icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

 
       <div class="login-wrapper reveal">

    <div class="login-left reveal">
        <h1>Welcome Back to Lavya</h1>
        <p>
            Reconnect with the essence of Ayurvedic luxury.
            Your timeless beauty journey continues here.
        </p>
    </div>

    <div class="login-card reveal">
        <h2>Sign In</h2>

        <form action="login.php" method="post">

            <div class="input-group">
                <input type="email" name="email" required>
                <label>Email Address</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <div class="login-options">
                <label><input type="checkbox"> Remember me</label>
                <a href="#">Forgot Password?</a>
            </div>

            <button type="submit" class="login-btn">Login</button>

            <p class="register-text">
                Don’t have an account?
                <a href="register.php">Create one</a>
            </p>

        </form>
    </div>

</div>
    
   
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
    
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    
    
</body>
</html>