<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$id = (int) $_GET['id'];

if (isset($_POST['update'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $price = (float) $_POST['price'];
    $quantity = (int) $_POST['quantity'];

    $conn->query("UPDATE products SET name = '$name', price = '$price', quantity = '$quantity' WHERE id = $id");

    $_SESSION['product_added'] = 'Product updated successfully!';
    header("Location: products.php");
    exit();
}

$result = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $result->fetch_assoc();

if (!$product) {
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
    <title>Edit Product</title>
</head>
<body>
    <div class="container">
        <div class="form-box">
            <form action="edit_product.php?id=<?= $id ?>" method="post">
                <h2>Edit Product</h2>
                <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                <input type="number" name="price" value="<?= $product['price'] ?>" step="0.01" min="0" required>
                <input type="number" name="quantity" value="<?= $product['quantity'] ?>" min="0" required>
                <button type="submit" name="update">Save</button>
                <p><a href="products.php">Back to Products</a></p>
            </form>
        </div>
    </div>
</body>
</html>