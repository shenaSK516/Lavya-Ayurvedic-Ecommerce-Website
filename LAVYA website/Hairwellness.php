<?php
session_start(); // Start the session
include 'db_connect.php'; // Include the database connection

// Fetch products from the database
$stmt = $conn->prepare("SELECT * FROM products WHERE category = 'Hair wellness'");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);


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
    
    <link rel="stylesheet" type="text/css" href="css/Hairwellness.css">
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
            <li class="nav-item"><a class="nav-link" href="Hairwellness.php"><strong>Hairwellness</strong></a></li>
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

  <div class="product-marquee" aria-label="Promotions">
    <div class="product-marquee-track">
      <span>Free delivery on orders above Rs. 5000</span>
      <span>Buy 2 Skin Wellness products and get 10% off</span>
      <span>100% Ayurvedic ingredients | No harsh chemicals</span>
      <span>Free delivery on orders above Rs. 5000</span>
      <span>Buy 2 Skin Wellness products and get 10% off</span>
      <span>100% Ayurvedic ingredients | No harsh chemicals</span>
    </div>
  </div>

<div class="homepage reveal">
    <div class="sec">
      <div class="products reveal">
        <!--Card start-->
        <?php foreach ($products as $product): ?>
        <div class="card reveal">
          <div class="img"><img src="<?= $product['image_url']?>" alt="<?= $product['name']?>"></div>
          <div class="productname"><?= $product['name'] ?></div><br>
          <div class="box">
            <p class="card-text">Serial NO: <?= $product['serial_number'] ?></p>
            <p class="price"><b>Rs.<?= $product['price'] ?></b></p>
          </div>
          <button class="AddtoCartbtn" onclick='addToCart(<?= json_encode($product["name"]) ?>, <?= json_encode((float)$product["price"]) ?>, <?= json_encode($product["image_url"]) ?>)'>Add to Cart</button>
        </div>
        <?php endforeach; ?>
       
        </div>
    
        
      </div>
     </div>
  </div>
<!-- Cart Sidebar -->
 <form action="checkout.php" method="POST">
<div id="cartSidebar" class="cart">

  <div class="cart-header">
    <h3>Shopping Cart</h3>
    <span class="close-cart" onclick="toggleCart(false)">×</span>
</div>

  <div id="cart-item"></div><br>
  <p id="total-price">Estimated Total: Rs.0</p>
  <button class="checkout-button"onclick="checkout()">Check Out</button>

</div> </form>


<style>
.cart{
     position: fixed;
    top: 0;
    right: -420px;
    width: 380px;
    height: 100vh;
    background: #ffffff;
    box-shadow: -8px 0 25px rgba(0,0,0,0.15);
    padding: 20px;
    overflow-y: auto;
    transition: right 0.4s ease;
    z-index: 2000;
    display: flex;
    flex-direction: column;
}
.cart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.close-cart {
    font-size: 22px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s ease;
}

.close-cart:hover {
    color: red;
}
.cart.show {
    right: 0;
}

.cart h3 {
    font-weight: 600;
    margin-bottom: 20px;
}

.cart-product {
   display: flex;
    flex-direction: row;   /* keep image + info side by side */
    gap: 12px;
    border-bottom: 1px solid #eee;
    padding: 15px 0;
}

.cart-product-img img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
}

.cart-product-info h6 {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
}

.cart-product-info p {
    margin: 5px 0;
    color: #555;
}

.cart-qty {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 5px;
}

.cart-qty button {
    width: 25px;
    height: 25px;
    border: none;
    background: black;
    color: white;
    cursor: pointer;
    border-radius: 4px;
}

.remove-btn {
    background: none;
    border: none;
    color: red;
    font-size: 12px;
    margin-top: 5px;
    cursor: pointer;
}

.checkout-button {
    width: 100%;
    padding: 12px;
    background: black;
    color: white;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    margin-top: 15px;
    transition: 0.3s ease;
}

.checkout-button:hover {
    background: #333;
}

.empty-cart {
    text-align: center;
    padding: 40px 0;
    color: #888;
}
    @media (max-width: 767.98px) {
  .cart {
    width: 100vw;
    right: -100vw;
    padding: 14px;
  }

  #cart-item {
    margin-bottom: 1rem;
  }

  .cart-product {
    align-items: flex-start;
  }

  .cart-product-img img {
    width: 60px;
    height: 60px;
  }

  .checkout-button {
    margin-top: 10px;
  }
}
</style>  
  <!--------------------------------->

  <script>
    let cart = []; 

// cart visibility
function toggleCart(show) {
    const cartSidebar = document.getElementById("cartSidebar");
    if (show) {
        cartSidebar.classList.add("show");
    } else {
        cartSidebar.classList.remove("show");
    }
}



    function addToCart(productName, productPrice, productImage) {

    let existingProduct = cart.find(item => item.name === productName);

    if (existingProduct) {
        existingProduct.quantity += 1;
    } else {
        cart.push({
            name: productName,
            price: productPrice,
            image: productImage,
            quantity: 1
        });
    }

    updateCart();
    toggleCart(true);
}

// update the cart display
function updateCart() {

    const cartItemContainer = document.getElementById('cart-item');
    const totalPriceElement = document.getElementById('total-price');

    cartItemContainer.innerHTML = '';

    let total = 0;

    if (cart.length === 0) {
        cartItemContainer.innerHTML = `
            <div class="empty-cart">
                <p>Your cart is empty</p>
            </div>
        `;
        totalPriceElement.textContent = "Estimated Total: Rs.0.00";
        return;
    }

    cart.forEach((item, index) => {

        total += item.price * item.quantity;

        const cartItemDiv = document.createElement('div');
        cartItemDiv.classList.add('cart-product');

        cartItemDiv.innerHTML = `
            <div class="cart-product-img">
                <img src="${item.image}" alt="${item.name}">
            </div>

            <div class="cart-product-info">
                <h6>${item.name}</h6>
                <p>Rs.${item.price.toFixed(2)}</p>

                <div class="cart-qty">
                    <button onclick="changeQty(${index}, -1)">−</button>
                    <span>${item.quantity}</span>
                    <button onclick="changeQty(${index}, 1)">+</button>
                </div>

                <button class="remove-btn" onclick="removeFromCart(${index})">
                    Remove
                </button>
            </div>
        `;

        cartItemContainer.appendChild(cartItemDiv);
    });

    totalPriceElement.textContent = `Estimated Total: Rs.${total.toFixed(2)}`;
}



function changeQty(index, change) {
    cart[index].quantity += change;

    if (cart[index].quantity <= 0) {
        cart.splice(index, 1);
    }

    updateCart();
}
// Function to remove an item from the cart
function removeFromCart(index) {
    cart.splice(index, 1); // Remove the item at the given index
    updateCart(); // Update the cart display
}

// Hide cart when clicking outside of it
document.addEventListener("click", function(event) {
    const cartSidebar = document.getElementById("cartSidebar");
    const isClickInsideCart = cartSidebar.contains(event.target);
    const isAddToCartButton = event.target.classList.contains("AddtoCartbtn");

    // Hide the cart only if clicking outside of it and not on the "Add to Cart" button
    if (isClickInsideCart && !isAddToCartButton) {
        toggleCart(false);
    }
    
});


    // Handle checkout
    document.querySelector('.checkout-button').addEventListener('click', function () {
            const cartData = JSON.stringify(cart);
            fetch('checkout.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: cartData,
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Order placed successfully!');
                    cart = [];
                    updateCart();
                } else {
                    alert('Failed to place order.');
                }
            });
          });
  //checkout function

  function checkout() {
    if (cart.length === 0) {
        alert("Your cart is empty!");
        return;
    }

    $.ajax({
        url: 'checkout.php',
        type: 'POST',
        data: { cart: JSON.stringify(cart) },
        success: function(response) {
            window.location.href = 'checkout.php';
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", error);
            alert("Something went wrong. Try again.");
        }
    });
}

// Attach event to checkout form (in case of hidden input method)
document.addEventListener("DOMContentLoaded", function () {
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function () {
            document.getElementById('cartDataInput').value = JSON.stringify(cart);
        });
    }
});

  </script>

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
