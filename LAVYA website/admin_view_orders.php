<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

/* Fetch Orders */
$stmt = $conn->prepare("
SELECT orders.id AS order_id,
       orders.name,
       orders.email,
       order_items.product_name,
       orders.total_price,
       orders.address,
       orders.phone,
       orders.payment_method,
       orders.status,
       orders.order_date
FROM orders
JOIN order_items ON orders.id = order_items.order_id
ORDER BY orders.order_date DESC
");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Confirm Delivered Order */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $orderId = $_POST['order_id'];
    $stmt = $conn->prepare("UPDATE orders SET status = 'confirmed' WHERE id = :id");
    $stmt->execute([':id' => $orderId]);
    header("Location: admin_view_orders.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin | Orders</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
            <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Admin Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="admin_view_orders.php"><strong>View Orders</strong></a></li>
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


<div class="container" style="padding-top:100px;">

    <div class="card shadow-lg border-0">
        <div class="card-body">

            <h4 class="mb-4 font-weight-bold text-center">Customer Orders</h4>

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">

                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= $order['order_id'] ?></td>

                            <td>
                                <strong><?= htmlspecialchars($order['name']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($order['email']) ?></small>
                            </td>

                            <td><?= htmlspecialchars($order['product_name']) ?></td>

                            <td><strong>Rs. <?= number_format($order['total_price'], 2) ?></strong></td>

                            <td><?= htmlspecialchars($order['payment_method']) ?></td>

                            <td>
                                <?php if (strtolower($order['status']) === 'confirmed'): ?>
                                    <span class="badge badge-success px-3 py-2">Confirmed</span>
                                <?php else: ?>
                                    <span class="badge badge-warning px-3 py-2">Pending</span>
                                <?php endif; ?>
                            </td>

                            <td><?= date('d M Y', strtotime($order['order_date'])) ?></td>

                            <td>
                                <?php if (strtolower($order['status']) !== 'confirmed'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                        <button class="btn btn-sm btn-dark px-3">Confirm</button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-outline-secondary" disabled>Done</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<style>
body {
    background-color: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}

.card {
    border-radius: 12px;
}

.table thead th {
    font-size: 14px;
    letter-spacing: 0.5px;
}

.table td {
    font-size: 14px;
}

.badge {
    border-radius: 20px;
    font-size: 13px;
}

.btn-dark {
    border-radius: 20px;
}

.navbar a {
    font-size: 16px;
}



.nav-item {
  position: relative;
  text-decoration: none;
  font-family:Arial, Helvetica, sans-serif;
  margin-right: 75px;
  color: rgb(6, 1, 3);

}



</style>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
