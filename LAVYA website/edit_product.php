<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

include 'db_connect.php';

// Get product ID from URL
if (isset($_GET['id'])) {
    $productId = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->bindParam(':id', $productId, PDO::PARAM_INT);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        echo "<script>alert('Product not found!'); window.location='admin_dashboard.php';</script>";
        exit();
    }
}

// Handle Product Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $productName = $_POST['name'];
    $category = $_POST['category'];
    $serialNumber = $_POST['serial_number'];
    $price = $_POST['price'];
    $image = $product['image_url']; // Keep the old image by default

    // Handle Image Upload (if a new one is uploaded)
    if (isset($_FILES['image_url']) && $_FILES['image_url']['error'] === 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = basename($_FILES["image_url"]["name"]);
        $targetFile = $targetDir . time() . "_" . $fileName;
        $fileType = mime_content_type($_FILES["image_url"]["tmp_name"]);
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["image_url"]["tmp_name"], $targetFile)) {
                // Delete the old image
                if (file_exists($product['image_url'])) {
                    unlink($product['image_url']);
                }
                $image = $targetFile;
            } else {
                echo "<script>alert('Error uploading new image.');</script>";
                exit();
            }
        } else {
            echo "<script>alert('Invalid file type. Only JPG, PNG, and GIF allowed.');</script>";
            exit();
        }
    }

    // Update product in database
    $stmt = $conn->prepare("UPDATE products SET name = :name, category = :category, serial_number = :serial_number, price = :price, image_url = :image_url WHERE id = :id");
    $stmt->bindParam(':name', $productName);
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':serial_number', $serialNumber);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':image_url', $image);
    $productId = $_POST['id'];
    $stmt->bindParam(':id', $productId, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo "<script>alert('Product updated successfully!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error updating product.');</script>";
        print_r($stmt->errorInfo()); // Debugging
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - LAVYA</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Edit Product</h2>
    <form action="edit_product.php?id=<?= $productId ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $productId ?>">
        <input type="text" name="name" value="<?= $product['name'] ?>" required>
        <input type="text" name="category" value="<?= $product['category'] ?>" required>
        <input type="text" name="serial_number" value="<?= $product['serial_number'] ?>" required>
        <input type="number" name="price" value="<?= $product['price'] ?>" required>
        <p>Current Image:</p>
        <img src="<?= $product['image_url'] ?>" alt="Product Image" class="product-image">
        <input type="file" name="image_url" accept="image/*">
        <button type="submit" name="update_product">Update Product</button>
    </form>
    <a href="admin_dashboard.php">Back to Dashboard</a>
<style>

body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f4f9;
    margin: 0;
    padding: 0;
}

/* Header */
h2 {
    text-align: center;
    color: #333;
    margin-top: 30px;
}

/* Form Container */
form {
    max-width: 800px;
    margin: 30px auto;
    background-color: #fff;
    padding: 30px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

/* Input Fields */
input[type="text"], input[type="number"], input[type="file"] {
    width: 100%;
    padding: 10px;
    margin: 10px 0 20px 0;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}

input[type="file"] {
    padding: 0;
}

button[type="submit"] {
    background-color: #8b203e;
    color: white;
    border: none;
    padding: 12px 20px;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
}

button[type="submit"]:hover {
    background-color: #881a2c;
}

/* Image Display */
.product-image {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
    margin-top: 10px;
}

/* Link Styling */
a {
    display: block;
    text-align: center;
    color: #8b203e;
    text-decoration: none;
    margin-top: 20px;
}

a:hover {
    color: #9d2a49;
}

/* Additional Styling */
form p {
    font-size: 16px;
    color: #555;
    text-align: center;
    margin-top: 20px;
}
</style>

</body>
</html>
