<?php
session_start();
include 'db_connect.php';



// If cart data is sent via AJAX, store it in session
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart'])) {
    $_SESSION['cart'] = json_decode($_POST['cart'], true);

}


// Check if cart exists in session
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<h2>Your cart is empty!</h2>";
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/checkout.css">
</head>
<body>

<div class="container mt-5">
    <h2>Checkout</h2>
    <form action="confirm_order.php" method="POST">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="<?= $_SESSION['user']['email'] ?>" readonly>
        </div>
        <div class="form-group">
            <label>Address</label>
            <textarea name="address" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Payment Method</label>
            <select name="payment_method" class="form-control">
                <option value="COD">Cash on Delivery</option>
                <option value="Credit Card">Credit Card</option>
                <option value="UPI">UPI</option>
            </select>
        </div>

        <h4>Order Summary</h4>
        <ul class="list-group">
            <?php
            $total = 0;
            if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
            foreach ($_SESSION['cart'] as $item) {
                echo "<li class='list-group-item'>{$item['name']} (x{$item['quantity']}) - Rs.{$item['price']}</li>";
                $total += $item['price'] * $item['quantity'];
            }
        }
            ?>
            <li class="list-group-item font-weight-bold">Total: Rs.<?= $total ?></li>
        </ul>

        <button type="submit" class="btn btn-warning mt-3">Place Order</button>
        <a href="index.php" class="btn btn-secondary mt-3">Cancel</a>
    </form>
</div>

</body>
</html>
