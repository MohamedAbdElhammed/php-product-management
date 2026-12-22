<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $conn->query("INSERT INTO products (name, price, quantity) VALUES ('$name', '$price', '$quantity')");
    $_SESSION['product_added'] = 'Product added successfully!';
    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Add Product</title>
</head>
<body>
    <div class="container">
        <div class="form-box">
            <form action="add_product.php" method="post">
                <h2>Add Product</h2>
                <input type="text" name="name" placeholder="Product Name" required>
                <input type="number" name="price" placeholder="Price" step="0.01" min="0" required>
                <input type="number" name="quantity" placeholder="Quantity" min="0" required>
                <button type="submit" name="add">Add Product</button>
                <p><a href="products.php">View Products</a></p>
            </form>
        </div>
    </div>
</body>
</html>