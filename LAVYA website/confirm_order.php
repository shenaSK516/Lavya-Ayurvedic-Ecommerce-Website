<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        echo "<script>alert('Your cart is empty!'); window.location='index.php';</script>";
        exit();
    }

    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $payment_method = $_POST['payment_method'];
    $status = "Pending";
    $order_date = date("Y-m-d H:i:s");

    $total_price = 0;

    // Calculate total price
    foreach ($_SESSION['cart'] as $item) {
        $total_price += $item['price'] * $item['quantity'];
    }
  
    try {
        // Insert order into database
        $stmt = $conn->prepare("INSERT INTO orders (name, email, address, phone, payment_method, total_price,status,  order_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $address, $phone, $payment_method, $total_price, $status, $order_date]);

        $order_id = $conn->lastInsertId(); // Get last inserted order ID

        // Insert order items
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $item) {
            $stmt->execute([$order_id, $item['name'], $item['quantity'], $item['price']]);
        }

        // Clear the cart after order placement
        unset($_SESSION['cart']);

        // Redirect to order confirmation
        echo "<script>alert('Order Placed Successfully!'); window.location='view_orders.php';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.location='checkout.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request!'); window.location='index.php';</script>";
}

// Check if order_id is set
if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Update order status to "Confirmed"
    $stmt = $conn->prepare("UPDATE orders SET status = 'Confirmed' WHERE id = ?");
    if ($stmt->execute([$order_id])) {
        echo "<script>alert('Order Confirmed!'); window.location='admin_view_orders.php';</script>";
    } else {
        echo "<script>alert('Failed to confirm order!'); window.location='admin_view_orders.php';</script>";
    }
}

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container text-center mt-5">
    <h1 class="text-success">🎉 Order Placed Successfully! 🎉</h1>
    <p>Thank you for shopping with us. Your order has been received.</p>
    <a href="index.php" class="btn btn-primary">Continue Shopping</a>
</div>

</body>
</html>
