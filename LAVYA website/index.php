
<?php
 session_start();
?>
<?php if (isset($_SESSION['user'])): ?>

    <!-- My Account -->
    <a href="view_orders.php" class="nav-link login-link">
        <i class="fa fa-user"></i>
        My Account
    </a>

    <!-- Logout -->
    <a href="logout.php" class="nav-link">Logout</a>

<?php else: ?>

    <!-- Login -->
    <a href="login.php" class="nav-link login-link">
        <i class="fa fa-user"></i>
        Login
    </a>

<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAVYA Ayurvedic Skincare and Beauty products</title>
    <link rel="icon" href="images/logoLAVYA.jpg">
    <link rel="stylesheet" type="text/css" href="css/style.css">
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
            <li class="nav-item"><a class="nav-link" href="index.php"><strong>Home</strong></a></li>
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
            <a href="login.php" class="nav-link account-link">
                <i class="fa fa-user"></i>
                My Account
            </a>

            <!-- Logout -->
            <a href="logout.php" class="nav-link">Logout</a>

        </div>

    </div>
  </div>
</nav>

<!-- Font Awesome for icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

 
    
    <div class="homepage reveal">
      <div class="homecontent">
        <p class="hometext1 animate-slide"><b>Your Journey to <br>Time less  Beauty Begins Here.</b></p><br><br>
        <p class="hometext2 animate-slide delay-1">Discover LAVYA's magic of Ayurveda,where every luxurious product is a of  <br>natural elegance.Experience the harmony of mind,body, and beauty in every drop.</p>
        <br><br>
        <a href="login.php"><button class="loginBtn animate-slide delay-2">SHOP NOW!</button></a>
      </div>
   </div> 
 
<!-- Product Categories Section -->
<section class="categories-section container mt-5 reveal">
    <div class="text-center mb-5">
        <h2 class="section-title">Shop By Category</h2>
        <p class="section-subtitle">Curated wellness collections crafted for every ritual</p>
    </div>

    <div class="row reveal">
        <div class="col-md-4 mb-4">
            <a href="Skinwellness.php" class="category-card">
                <img src="images/skin-category.png" class="img-fluid">
                <div class="category-overlay">
                    <h4>Skin Wellness</h4>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-4">
            <a href="Hairwellness.php" class="category-card">
                <img src="images/haircare-category.jpg" class="img-fluid">
                <div class="category-overlay">
                    <h4>Hair Wellness</h4>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-4">
            <a href="Fragrances.php" class="category-card">
                <img src="images/fragrances-category.jpg" class="img-fluid">
                <div class="category-overlay">
                    <h4>Fragrances</h4>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Best Sellers Section -->
<section class="bestseller-section container mt-5 reveal">
    <div class="text-center mb-5">
        <h2 class="section-title">Best Sellers</h2>
        <p class="section-subtitle">Customer favorites that redefine Ayurvedic luxury</p>
    </div>

    <div class="row reveal">

        <div class="col-md-4 mb-4">
            <div class="product-card">
                <img src="LAVYA Website products pics\Skincare and wellness\skin3.jpg" class="img-fluid">
                <h5>Lotus & Rambutan Vitamin B12</h5>
                <p>Rs.4900.00</p>
                <a href="Skinwellness.php" class="btn btn-dark btn-block">View Product</a>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="product-card">
                <img src="LAVYA Website products pics\Skincare and wellness\skin2.jpg" class="img-fluid">
                <h5>Water Lily Moisturizing Balm</h5>
                <p>Rs.5500.00</p>
                <a href="Skinwellness.php" class="btn btn-dark btn-block">View Product</a>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="product-card">
                <img src="LAVYA Website products pics\hairwellness\hair10.jpg" class="img-fluid">
                <h5>Neem & Tea Tree Thick Hair Gel</h5>
                <p>Rs.1250.00</p>
                <a href="Hairwellness.php" class="btn btn-dark btn-block">View Product</a>
            </div>
        </div>

    </div>
</section>

<!-- About Section -->
<section class="about-home-section mt-5 reveal">
    <div class="container text-center">
        <h2 class="section-title">The Essence of LAVYA</h2>
        <p class="about-text">
            At LAVYA, we merge ancient Ayurvedic wisdom with modern skincare science.
            Every formulation is crafted to restore balance, enhance natural radiance,
            and elevate your self care ritual into a luxury experience.
        </p>
        <a href="About.html" class="btn btn-outline-dark mt-3">Discover Our Story</a>
    </div>
</section>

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

 
